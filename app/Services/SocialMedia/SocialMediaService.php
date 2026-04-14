<?php

namespace App\Services\SocialMedia;

use App\Models\SocialMediaAccount;
use App\Models\SocialMediaPost;
use App\Services\SocialMedia\Contracts\PlatformAdapterInterface;
use App\Services\SocialMedia\Adapters\FacebookAdapter;
use App\Services\SocialMedia\Adapters\TwitterAdapter;
use App\Services\SocialMedia\Adapters\InstagramAdapter;
use Illuminate\Support\Facades\Log;

class SocialMediaService
{
    protected array $adapters = [];

    public function __construct()
    {
        // Đăng ký adapters
        $this->adapters = [
            'facebook' => new FacebookAdapter(),
            'twitter' => new TwitterAdapter(),
            'instagram' => new InstagramAdapter(),
        ];
    }

    /**
     * Lấy adapter cho platform
     */
    public function getAdapter(string $platform): PlatformAdapterInterface
    {
        if (!isset($this->adapters[$platform])) {
            throw new \Exception("Platform adapter không tồn tại: {$platform}");
        }

        return $this->adapters[$platform];
    }

    /**
     * Đăng bài lên social media
     */
    public function post(SocialMediaAccount $account, string $content, ?string $imageUrl = null, array $options = []): array
    {
        try {
            // Kiểm tra token
            if ($account->isTokenExpired()) {
                $this->refreshAccountToken($account);
            }

            $adapter = $this->getAdapter($account->platform);
            
            // Validate account
            if (!$adapter->validateAccount($account)) {
                throw new \Exception("Account không hợp lệ: {$account->name}");
            }

            // Đăng bài
            $result = $adapter->post($account, $content, $imageUrl, $options);

            return $result;

        } catch (\Exception $e) {
            Log::error("SocialMediaService: Lỗi đăng bài", [
                'account_id' => $account->id,
                'platform' => $account->platform,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Lên lịch đăng bài
     */
    public function schedulePost(SocialMediaAccount $account, string $content, \DateTime $scheduledAt, ?string $imageUrl = null, array $options = []): array
    {
        try {
            if ($account->isTokenExpired()) {
                $this->refreshAccountToken($account);
            }

            $adapter = $this->getAdapter($account->platform);
            $result = $adapter->schedulePost($account, $content, $scheduledAt, $imageUrl, $options);

            return $result;

        } catch (\Exception $e) {
            Log::error("SocialMediaService: Lỗi lên lịch bài", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Refresh token cho account
     */
    public function refreshAccountToken(SocialMediaAccount $account): void
    {
        try {
            $adapter = $this->getAdapter($account->platform);
            $result = $adapter->refreshToken($account);

            SocialMediaAccount::updateItem($account->id, [
                'access_token' => $result['access_token'],
                'refresh_token' => $result['refresh_token'] ?? $account->refresh_token,
                'token_expires_at' => $result['expires_at'] ?? null,
            ]);

        } catch (\Exception $e) {
            Log::error("SocialMediaService: Lỗi refresh token", [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Lấy thông tin bài viết
     */
    public function getPostInfo(SocialMediaAccount $account, string $postId): array
    {
        try {
            $adapter = $this->getAdapter($account->platform);
            return $adapter->getPostInfo($account, $postId);
        } catch (\Exception $e) {
            Log::error("SocialMediaService: Lỗi lấy thông tin bài", [
                'account_id' => $account->id,
                'post_id' => $postId,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Xóa bài viết
     */
    public function deletePost(SocialMediaAccount $account, string $postId): bool
    {
        try {
            $adapter = $this->getAdapter($account->platform);
            return $adapter->deletePost($account, $postId);
        } catch (\Exception $e) {
            Log::error("SocialMediaService: Lỗi xóa bài", [
                'account_id' => $account->id,
                'post_id' => $postId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Validate account
     */
    public function validateAccount(SocialMediaAccount $account): bool
    {
        try {
            $adapter = $this->getAdapter($account->platform);
            return $adapter->validateAccount($account);
        } catch (\Exception $e) {
            return false;
        }
    }
}

