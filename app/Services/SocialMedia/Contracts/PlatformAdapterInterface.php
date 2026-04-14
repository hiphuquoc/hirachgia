<?php

namespace App\Services\SocialMedia\Contracts;

use App\Models\SocialMediaAccount;

interface PlatformAdapterInterface
{
    /**
     * Xác thực và lấy access token
     * 
     * @param array $credentials
     * @return array ['access_token', 'refresh_token', 'expires_at']
     */
    public function authenticate(array $credentials): array;

    /**
     * Refresh access token
     * 
     * @param SocialMediaAccount $account
     * @return array ['access_token', 'refresh_token', 'expires_at']
     */
    public function refreshToken(SocialMediaAccount $account): array;

    /**
     * Đăng bài viết
     * 
     * @param SocialMediaAccount $account
     * @param string $content Nội dung bài viết
     * @param string|null $imageUrl URL ảnh (nếu có)
     * @param array $options Tùy chọn thêm (hashtags, mentions, etc.)
     * @return array ['post_id', 'post_url', 'metadata']
     */
    public function post(SocialMediaAccount $account, string $content, ?string $imageUrl = null, array $options = []): array;

    /**
     * Lên lịch đăng bài
     * 
     * @param SocialMediaAccount $account
     * @param string $content
     * @param \DateTime $scheduledAt
     * @param string|null $imageUrl
     * @param array $options
     * @return array ['scheduled_post_id', 'scheduled_at']
     */
    public function schedulePost(SocialMediaAccount $account, string $content, \DateTime $scheduledAt, ?string $imageUrl = null, array $options = []): array;

    /**
     * Xóa bài viết
     * 
     * @param SocialMediaAccount $account
     * @param string $postId
     * @return bool
     */
    public function deletePost(SocialMediaAccount $account, string $postId): bool;

    /**
     * Lấy thông tin bài viết
     * 
     * @param SocialMediaAccount $account
     * @param string $postId
     * @return array ['post_id', 'content', 'likes', 'shares', 'comments', 'url']
     */
    public function getPostInfo(SocialMediaAccount $account, string $postId): array;

    /**
     * Kiểm tra account có hợp lệ không
     * 
     * @param SocialMediaAccount $account
     * @return bool
     */
    public function validateAccount(SocialMediaAccount $account): bool;
}

