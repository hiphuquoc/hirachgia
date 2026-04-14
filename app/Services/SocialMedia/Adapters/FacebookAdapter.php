<?php

namespace App\Services\SocialMedia\Adapters;

use App\Models\SocialMediaAccount;
use App\Services\SocialMedia\Contracts\PlatformAdapterInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FacebookAdapter implements PlatformAdapterInterface
{
    protected string $apiVersion = 'v18.0';
    protected string $baseUrl = 'https://graph.facebook.com';

    public function authenticate(array $credentials): array
    {
        // Facebook OAuth flow
        // Trả về access token sau khi user authorize
        // Implementation sẽ phụ thuộc vào OAuth flow của Facebook
        
        return [
            'access_token' => $credentials['access_token'] ?? null,
            'refresh_token' => null, // Facebook không có refresh token, dùng long-lived token
            'expires_at' => isset($credentials['expires_in']) 
                ? now()->addSeconds($credentials['expires_in']) 
                : null,
        ];
    }

    public function refreshToken(SocialMediaAccount $account): array
    {
        // Facebook: Exchange short-lived token for long-lived token
        try {
            $response = Http::get("{$this->baseUrl}/oauth/access_token", [
                'grant_type' => 'fb_exchange_token',
                'client_id' => config('services.facebook.client_id'),
                'client_secret' => config('services.facebook.client_secret'),
                'fb_exchange_token' => $account->access_token,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'access_token' => $data['access_token'],
                    'expires_at' => now()->addSeconds($data['expires_in'] ?? 5184000), // 60 days default
                ];
            }
        } catch (\Exception $e) {
            Log::error("FacebookAdapter: Lỗi refresh token", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
        }

        throw new \Exception('Không thể refresh Facebook token');
    }

    public function post(SocialMediaAccount $account, string $content, ?string $imageUrl = null, array $options = []): array
    {
        try {
            $pageId = $account->account_id;
            $accessToken = $account->access_token;

            // Nếu có ảnh, upload ảnh trước
            $photoId = null;
            if ($imageUrl) {
                $photoId = $this->uploadPhoto($account, $imageUrl, $content);
            }

            // Đăng bài viết
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$pageId}/feed";
            $params = [
                'message' => $content,
                'access_token' => $accessToken,
            ];

            if ($photoId) {
                $params['attached_media'] = json_encode([['media_fbid' => $photoId]]);
            }

            $response = Http::post($url, $params);

            if ($response->successful()) {
                $data = $response->json();
                $postId = $data['id'];
                
                return [
                    'post_id' => $postId,
                    'post_url' => "https://www.facebook.com/{$postId}",
                    'metadata' => $data,
                ];
            }

            throw new \Exception('Facebook API error: ' . $response->body());

        } catch (\Exception $e) {
            Log::error("FacebookAdapter: Lỗi đăng bài", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function schedulePost(SocialMediaAccount $account, string $content, \DateTime $scheduledAt, ?string $imageUrl = null, array $options = []): array
    {
        try {
            $pageId = $account->account_id;
            $accessToken = $account->access_token;

            $url = "{$this->baseUrl}/{$this->apiVersion}/{$pageId}/feed";
            $params = [
                'message' => $content,
                'published' => false,
                'scheduled_publish_time' => $scheduledAt->getTimestamp(),
                'access_token' => $accessToken,
            ];

            if ($imageUrl) {
                $photoId = $this->uploadPhoto($account, $imageUrl, $content);
                $params['attached_media'] = json_encode([['media_fbid' => $photoId]]);
            }

            $response = Http::post($url, $params);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'scheduled_post_id' => $data['id'],
                    'scheduled_at' => $scheduledAt->format('Y-m-d H:i:s'),
                ];
            }

            throw new \Exception('Facebook API error: ' . $response->body());

        } catch (\Exception $e) {
            Log::error("FacebookAdapter: Lỗi lên lịch bài", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function deletePost(SocialMediaAccount $account, string $postId): bool
    {
        try {
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$postId}";
            $response = Http::delete($url, [
                'access_token' => $account->access_token,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("FacebookAdapter: Lỗi xóa bài", [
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
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$postId}";
            $response = Http::get($url, [
                'fields' => 'id,message,created_time,likes.summary(true),shares,comments.summary(true),permalink_url',
                'access_token' => $account->access_token,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'post_id' => $data['id'],
                    'content' => $data['message'] ?? '',
                    'likes' => $data['likes']['summary']['total_count'] ?? 0,
                    'shares' => $data['shares']['count'] ?? 0,
                    'comments' => $data['comments']['summary']['total_count'] ?? 0,
                    'url' => $data['permalink_url'] ?? '',
                ];
            }

            return [];
        } catch (\Exception $e) {
            Log::error("FacebookAdapter: Lỗi lấy thông tin bài", [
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
            $url = "{$this->baseUrl}/{$this->apiVersion}/me";
            $response = Http::get($url, [
                'access_token' => $account->access_token,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Upload ảnh lên Facebook
     */
    protected function uploadPhoto(SocialMediaAccount $account, string $imageUrl, string $caption = ''): string
    {
        $pageId = $account->account_id;
        $accessToken = $account->access_token;

        // Download ảnh
        $imageContent = file_get_contents($imageUrl);
        $tempFile = tempnam(sys_get_temp_dir(), 'fb_upload_');
        file_put_contents($tempFile, $imageContent);

        try {
            // Upload ảnh
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$pageId}/photos";
            $response = Http::attach('source', file_get_contents($tempFile), basename($imageUrl))
                ->post($url, [
                    'message' => $caption,
                    'access_token' => $accessToken,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['id'];
            }

            throw new \Exception('Facebook upload error: ' . $response->body());
        } finally {
            @unlink($tempFile);
        }
    }
}

