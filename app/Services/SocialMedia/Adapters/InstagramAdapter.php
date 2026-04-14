<?php

namespace App\Services\SocialMedia\Adapters;

use App\Models\SocialMediaAccount;
use App\Services\SocialMedia\Contracts\PlatformAdapterInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InstagramAdapter implements PlatformAdapterInterface
{
    protected string $apiVersion = 'v18.0';
    protected string $baseUrl = 'https://graph.facebook.com';

    public function authenticate(array $credentials): array
    {
        // Instagram sử dụng Facebook Graph API
        return [
            'access_token' => $credentials['access_token'] ?? null,
            'refresh_token' => null,
            'expires_at' => isset($credentials['expires_in']) 
                ? now()->addSeconds($credentials['expires_in']) 
                : null,
        ];
    }

    public function refreshToken(SocialMediaAccount $account): array
    {
        // Instagram dùng Facebook token, refresh như Facebook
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
                    'expires_at' => now()->addSeconds($data['expires_in'] ?? 5184000),
                ];
            }
        } catch (\Exception $e) {
            Log::error("InstagramAdapter: Lỗi refresh token", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
        }

        throw new \Exception('Không thể refresh Instagram token');
    }

    public function post(SocialMediaAccount $account, string $content, ?string $imageUrl = null, array $options = []): array
    {
        try {
            $instagramAccountId = $account->account_id;
            $accessToken = $account->access_token;

            if (!$imageUrl) {
                throw new \Exception('Instagram yêu cầu phải có ảnh');
            }

            // Step 1: Tạo container
            $containerId = $this->createMediaContainer($account, $imageUrl, $content);

            // Step 2: Publish container
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$instagramAccountId}/media_publish";
            $response = Http::post($url, [
                'creation_id' => $containerId,
                'access_token' => $accessToken,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $mediaId = $data['id'];
                
                return [
                    'post_id' => $mediaId,
                    'post_url' => "https://www.instagram.com/p/{$mediaId}/",
                    'metadata' => $data,
                ];
            }

            throw new \Exception('Instagram API error: ' . $response->body());

        } catch (\Exception $e) {
            Log::error("InstagramAdapter: Lỗi đăng bài", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function schedulePost(SocialMediaAccount $account, string $content, \DateTime $scheduledAt, ?string $imageUrl = null, array $options = []): array
    {
        // Instagram không hỗ trợ native scheduling
        // Có thể dùng Facebook Creator Studio API hoặc queue
        return $this->post($account, $content, $imageUrl, $options);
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
            Log::error("InstagramAdapter: Lỗi xóa bài", [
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
                'fields' => 'id,caption,like_count,comments_count,timestamp,permalink',
                'access_token' => $account->access_token,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'post_id' => $data['id'],
                    'content' => $data['caption'] ?? '',
                    'likes' => $data['like_count'] ?? 0,
                    'shares' => 0, // Instagram không có share count
                    'comments' => $data['comments_count'] ?? 0,
                    'url' => $data['permalink'] ?? '',
                ];
            }

            return [];
        } catch (\Exception $e) {
            Log::error("InstagramAdapter: Lỗi lấy thông tin bài", [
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
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$account->account_id}";
            $response = Http::get($url, [
                'fields' => 'id,username',
                'access_token' => $account->access_token,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Tạo media container (bước 1 của Instagram posting)
     */
    protected function createMediaContainer(SocialMediaAccount $account, string $imageUrl, string $caption): string
    {
        $instagramAccountId = $account->account_id;
        $accessToken = $account->access_token;

        $url = "{$this->baseUrl}/{$this->apiVersion}/{$instagramAccountId}/media";
        
        $response = Http::post($url, [
            'image_url' => $imageUrl,
            'caption' => $caption,
            'access_token' => $accessToken,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['id'];
        }

        throw new \Exception('Instagram container error: ' . $response->body());
    }
}

