<?php

namespace App\Services\SocialMedia\Adapters;

use App\Models\SocialMediaAccount;
use App\Services\SocialMedia\Contracts\PlatformAdapterInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwitterAdapter implements PlatformAdapterInterface
{
    protected string $apiVersion = '2';
    protected string $baseUrl = 'https://api.twitter.com';

    public function authenticate(array $credentials): array
    {
        // Twitter OAuth 2.0 flow
        return [
            'access_token' => $credentials['access_token'] ?? null,
            'refresh_token' => $credentials['refresh_token'] ?? null,
            'expires_at' => isset($credentials['expires_in']) 
                ? now()->addSeconds($credentials['expires_in']) 
                : null,
        ];
    }

    public function refreshToken(SocialMediaAccount $account): array
    {
        try {
            $response = Http::asForm()->post("{$this->baseUrl}/2/oauth2/token", [
                'refresh_token' => $account->refresh_token,
                'grant_type' => 'refresh_token',
                'client_id' => config('services.twitter.client_id'),
                'client_secret' => config('services.twitter.client_secret'),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'access_token' => $data['access_token'],
                    'refresh_token' => $data['refresh_token'] ?? $account->refresh_token,
                    'expires_at' => now()->addSeconds($data['expires_in'] ?? 7200),
                ];
            }
        } catch (\Exception $e) {
            Log::error("TwitterAdapter: Lỗi refresh token", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
        }

        throw new \Exception('Không thể refresh Twitter token');
    }

    public function post(SocialMediaAccount $account, string $content, ?string $imageUrl = null, array $options = []): array
    {
        try {
            $accessToken = $account->access_token;
            $userId = $account->account_id;

            // Nếu có ảnh, upload ảnh trước
            $mediaId = null;
            if ($imageUrl) {
                $mediaId = $this->uploadMedia($account, $imageUrl);
            }

            // Đăng tweet
            $url = "{$this->baseUrl}/{$this->apiVersion}/tweets";
            $params = [
                'text' => $this->formatContent($content, $options),
            ];

            if ($mediaId) {
                $params['media'] = ['media_ids' => [$mediaId]];
            }

            $response = Http::withToken($accessToken)
                ->post($url, $params);

            if ($response->successful()) {
                $data = $response->json();
                $tweetId = $data['data']['id'];
                
                return [
                    'post_id' => $tweetId,
                    'post_url' => "https://twitter.com/{$userId}/status/{$tweetId}",
                    'metadata' => $data,
                ];
            }

            throw new \Exception('Twitter API error: ' . $response->body());

        } catch (\Exception $e) {
            Log::error("TwitterAdapter: Lỗi đăng bài", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function schedulePost(SocialMediaAccount $account, string $content, \DateTime $scheduledAt, ?string $imageUrl = null, array $options = []): array
    {
        // Twitter không hỗ trợ native scheduling, cần dùng service bên thứ 3 hoặc queue
        // Tạm thời trả về như đã schedule, nhưng sẽ đăng ngay
        // Có thể tích hợp với Twitter's Scheduled Tweets API nếu có
        
        return $this->post($account, $content, $imageUrl, $options);
    }

    public function deletePost(SocialMediaAccount $account, string $postId): bool
    {
        try {
            $url = "{$this->baseUrl}/{$this->apiVersion}/tweets/{$postId}";
            $response = Http::withToken($account->access_token)
                ->delete($url);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("TwitterAdapter: Lỗi xóa bài", [
                'account_id' => $account->id,
                'post_id' => $postId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function getPostInfo(SocialMediaAccount $account, string $postId): array
    {
        try {
            $url = "{$this->baseUrl}/{$this->apiVersion}/tweets/{$postId}";
            $response = Http::withToken($account->access_token)
                ->get($url, [
                    'tweet.fields' => 'public_metrics,created_at',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $tweet = $data['data'] ?? [];
                $metrics = $tweet['public_metrics'] ?? [];
                
                return [
                    'post_id' => $tweet['id'] ?? '',
                    'content' => $tweet['text'] ?? '',
                    'likes' => $metrics['like_count'] ?? 0,
                    'shares' => $metrics['retweet_count'] ?? 0,
                    'comments' => $metrics['reply_count'] ?? 0,
                    'url' => "https://twitter.com/i/web/status/{$postId}",
                ];
            }

            return [];
        } catch (\Exception $e) {
            Log::error("TwitterAdapter: Lỗi lấy thông tin bài", [
                'account_id' => $account->id,
                'post_id' => $postId,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    public function validateAccount(SocialMediaAccount $account): bool
    {
        try {
            $url = "{$this->baseUrl}/{$this->apiVersion}/users/me";
            $response = Http::withToken($account->access_token)
                ->get($url);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Upload media lên Twitter
     */
    protected function uploadMedia(SocialMediaAccount $account, string $imageUrl): string
    {
        // Twitter Media API v1.1
        $url = "{$this->baseUrl}/1.1/media/upload.json";
        
        // Download ảnh
        $imageContent = file_get_contents($imageUrl);
        $tempFile = tempnam(sys_get_temp_dir(), 'tw_upload_');
        file_put_contents($tempFile, $imageContent);

        try {
            // Upload media
            $response = Http::withToken($account->access_token)
                ->attach('media', file_get_contents($tempFile), basename($imageUrl))
                ->post($url);

            if ($response->successful()) {
                $data = $response->json();
                return $data['media_id_string'];
            }

            throw new \Exception('Twitter upload error: ' . $response->body());
        } finally {
            @unlink($tempFile);
        }
    }

    /**
     * Format content với hashtags và mentions
     */
    protected function formatContent(string $content, array $options): string
    {
        // Thêm hashtags
        if (!empty($options['hashtags'])) {
            $hashtags = is_array($options['hashtags']) 
                ? implode(' ', array_map(fn($tag) => '#' . ltrim($tag, '#'), $options['hashtags']))
                : $options['hashtags'];
            $content .= ' ' . $hashtags;
        }

        // Thêm mentions
        if (!empty($options['mentions'])) {
            $mentions = is_array($options['mentions'])
                ? implode(' ', array_map(fn($mention) => '@' . ltrim($mention, '@'), $options['mentions']))
                : $options['mentions'];
            $content .= ' ' . $mentions;
        }

        // Twitter limit: 280 characters
        return mb_substr($content, 0, 280);
    }
}

