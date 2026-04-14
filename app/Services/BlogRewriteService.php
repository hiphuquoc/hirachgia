<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\BlogRewriteWorkflow;
use App\Models\BlogRewriteExecution;
use App\Models\SocialMediaAccount;
use App\Models\SocialMediaPost;
use App\Services\BlogWorkflowService;
use App\Services\SocialMedia\SocialMediaService;
use App\Http\Controllers\Admin\ChatGptController;
use App\Services\ImageGenerationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogRewriteService
{
    protected $blogWorkflowService;
    protected $socialMediaService;
    protected $imageGenerationService;

    public function __construct(
        BlogWorkflowService $blogWorkflowService,
        SocialMediaService $socialMediaService,
        ImageGenerationService $imageGenerationService
    ) {
        $this->blogWorkflowService = $blogWorkflowService;
        $this->socialMediaService = $socialMediaService;
        $this->imageGenerationService = $imageGenerationService;
    }

    /**
     * Chạy workflow rewrite blog
     */
    public function runWorkflow(BlogRewriteWorkflow $workflow): BlogRewriteExecution
    {
        $execution = BlogRewriteExecution::createExecution($workflow->id);
        $execution->updateStatus('running');
        $execution->addLog("Bắt đầu chạy workflow: {$workflow->name}");

        try {
            // 1. Lấy danh sách blogs
            $blogs = $this->getBlogsForWorkflow($workflow);
            $execution->addLog("Tìm thấy " . count($blogs) . " blog cần xử lý");

            if ($blogs->isEmpty()) {
                $execution->updateStatus('completed');
                $execution->addLog("Không có blog nào cần xử lý");
                return $execution;
            }

            $blogsProcessed = 0;
            $blogsRewritten = 0;
            $imagesGenerated = 0;
            $postsCreated = 0;
            $postsPublished = 0;
            $postsFailed = 0;

            foreach ($blogs as $blog) {
                if ($blogsProcessed >= $workflow->max_blogs_per_run) {
                    $execution->addLog("Đã đạt giới hạn số blog tối đa: {$workflow->max_blogs_per_run}");
                    break;
                }

                $blogsProcessed++;
                $execution->addLog("Đang xử lý blog ID: {$blog->id} - {$blog->seo->title}");

                try {
                    // 2. Viết lại content (nếu cần)
                    $rewrittenContent = null;
                    if ($workflow->rewrite_content) {
                        $rewrittenContent = $this->rewriteContent($blog, $workflow);
                        if ($rewrittenContent) {
                            $blogsRewritten++;
                            $execution->addLog("Đã viết lại content cho blog ID: {$blog->id}");
                        }
                    } else {
                        $rewrittenContent = $this->getBlogContent($blog);
                    }

                    // 3. Tạo ảnh (nếu cần)
                    $imageUrl = null;
                    if ($workflow->generate_image && $rewrittenContent) {
                        $imageUrl = $this->generateImage($blog, $workflow);
                        if ($imageUrl) {
                            $imagesGenerated++;
                            $execution->addLog("Đã tạo ảnh cho blog ID: {$blog->id}");
                        }
                    }

                    // 4. Đăng lên social media (nếu cần)
                    if ($workflow->post_to_social && $rewrittenContent) {
                        $accounts = $workflow->socialMediaAccounts()
                            ->wherePivot('is_active', true)
                            ->get();
                        
                        foreach ($accounts as $account) {
                            try {
                                // Parse custom_settings từ pivot
                                $customSettings = [];
                                if ($account->pivot && $account->pivot->custom_settings) {
                                    $customSettings = is_array($account->pivot->custom_settings) 
                                        ? $account->pivot->custom_settings 
                                        : (json_decode($account->pivot->custom_settings, true) ?? []);
                                }
                                
                                $postResult = $this->postToSocialMedia(
                                    $blog,
                                    $account,
                                    $rewrittenContent,
                                    $imageUrl,
                                    $workflow,
                                    $customSettings
                                );

                                if ($postResult) {
                                    $postsCreated++;
                                    if ($postResult['status'] === 'published') {
                                        $postsPublished++;
                                    } else {
                                        $postsFailed++;
                                    }
                                    $execution->addLog("Đã tạo post cho blog ID: {$blog->id} trên {$account->platform}");
                                }
                            } catch (\Exception $e) {
                                $postsFailed++;
                                $execution->addLog("Lỗi đăng bài lên {$account->platform}: " . $e->getMessage(), 'error');
                                Log::error("BlogRewriteService: Lỗi đăng bài", [
                                    'blog_id' => $blog->id,
                                    'account_id' => $account->id,
                                    'error' => $e->getMessage()
                                ]);
                            }
                        }
                    }

                } catch (\Exception $e) {
                    $execution->addLog("Lỗi xử lý blog ID {$blog->id}: " . $e->getMessage(), 'error');
                    Log::error("BlogRewriteService: Lỗi xử lý blog", [
                        'blog_id' => $blog->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Cập nhật kết quả
            $execution->blogs_processed = $blogsProcessed;
            $execution->blogs_rewritten = $blogsRewritten;
            $execution->images_generated = $imagesGenerated;
            $execution->posts_created = $postsCreated;
            $execution->posts_published = $postsPublished;
            $execution->posts_failed = $postsFailed;
            $execution->updateStatus('completed');
            $execution->addLog("Hoàn thành workflow. Đã xử lý: {$blogsProcessed}, Viết lại: {$blogsRewritten}, Tạo ảnh: {$imagesGenerated}, Đăng bài: {$postsCreated}");

        } catch (\Exception $e) {
            $execution->updateStatus('failed', $e->getMessage());
            $execution->addLog("Lỗi nghiêm trọng: " . $e->getMessage(), 'error');
            Log::error("BlogRewriteService: Lỗi nghiêm trọng", [
                'workflow_id' => $workflow->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return $execution;
    }

    /**
     * Lấy danh sách blogs cho workflow
     */
    protected function getBlogsForWorkflow(BlogRewriteWorkflow $workflow)
    {
        $query = Blog::with('seo', 'seos.infoSeo', 'categories')
            ->whereHas('seo', function($q) {
                $q->where('language', 'vi');
            })
            ->where('status', 1) // Published
            ->where('created_at', '>=', now()->subDays($workflow->days_old_limit))
            ->orderBy('created_at', 'DESC');

        // Lọc theo category nếu có
        if ($workflow->blog_category_id) {
            $query->whereHas('categories', function($q) use ($workflow) {
                $q->where('category_blog_id', $workflow->blog_category_id);
            });
        }

        // Loại bỏ blogs đã được xử lý bởi workflow này (chỉ loại bỏ nếu đã đăng thành công)
        $processedBlogIds = SocialMediaPost::where('blog_rewrite_workflow_id', $workflow->id)
            ->where('status', 'published')
            ->pluck('blog_id')
            ->unique()
            ->toArray();

        if (!empty($processedBlogIds)) {
            $query->whereNotIn('id', $processedBlogIds);
        }

        return $query->limit($workflow->max_blogs_per_run)->get();
    }

    /**
     * Viết lại content từ blog
     */
    protected function rewriteContent(Blog $blog, BlogRewriteWorkflow $workflow): ?string
    {
        try {
            $originalContent = $this->getBlogContent($blog);
            $title = $blog->seo->title ?? '';
            $description = $blog->seo->description ?? '';

            // Build prompt
            $prompt = $this->buildPrompt($title, $description, $originalContent, $workflow);

            // Gọi AI
            $settings = $workflow->settings ?? [];
            $model = $settings['ai_model'] ?? 'gpt-4o';
            $temperature = $settings['temperature'] ?? 0.7;
            $maxTokens = $settings['max_tokens'] ?? 4000;

            $promptObj = (object) [
                'version' => $model,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
            ];

            $response = ChatGptController::callApi($prompt, $promptObj);

            if (!empty($response['choices'][0]['message']['content'])) {
                return $response['choices'][0]['message']['content'];
            }

            return null;
        } catch (\Exception $e) {
            Log::error("BlogRewriteService: Lỗi viết lại content", [
                'blog_id' => $blog->id,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Tạo ảnh từ blog
     */
    protected function generateImage(Blog $blog, BlogRewriteWorkflow $workflow): ?string
    {
        try {
            $title = $blog->seo->title ?? '';
            $description = $blog->seo->description ?? '';

            // Build image prompt
            $imagePrompt = $this->buildImagePrompt($title, $description, $workflow);

            // Generate image - tạo workflow object giả lập
            $workflowObj = (object) [
                'settings' => $workflow->settings ?? [],
            ];
            $imageUrl = $this->imageGenerationService->generateImage($imagePrompt, $workflowObj);

            return $imageUrl;
        } catch (\Exception $e) {
            Log::error("BlogRewriteService: Lỗi tạo ảnh", [
                'blog_id' => $blog->id,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Đăng bài lên social media
     */
    protected function postToSocialMedia(
        Blog $blog,
        SocialMediaAccount $account,
        string $content,
        ?string $imageUrl,
        BlogRewriteWorkflow $workflow,
        array $customSettings = []
    ): ?array {
        try {
            // Format content cho platform
            $formattedContent = $this->formatContentForPlatform($content, $account->platform, $customSettings);

            // Đăng bài
            $result = $this->socialMediaService->post($account, $formattedContent, $imageUrl, $customSettings);

            // Lưu vào database
            $post = SocialMediaPost::insertItem([
                'blog_id' => $blog->id,
                'social_media_account_id' => $account->id,
                'blog_rewrite_workflow_id' => $workflow->id,
                'platform' => $account->platform,
                'original_content' => $this->getBlogContent($blog),
                'rewritten_content' => $content,
                'post_content' => $formattedContent,
                'image_url' => $imageUrl,
                'post_id_on_platform' => $result['post_id'] ?? null,
                'post_url' => $result['post_url'] ?? null,
                'status' => 'published',
                'published_at' => now(),
                'metadata' => $result['metadata'] ?? null,
            ]);

            return [
                'post_id' => $post,
                'status' => 'published',
            ];

        } catch (\Exception $e) {
            Log::error("BlogRewriteService: Lỗi đăng bài lên social", [
                'blog_id' => $blog->id,
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Lấy content từ blog
     */
    protected function getBlogContent(Blog $blog): string
    {
        $seo = $blog->seo;
        $content = '';

        // Lấy content từ seo_content
        if ($seo) {
            $seo->load('contents');
            if ($seo->contents && $seo->contents->isNotEmpty()) {
                foreach ($seo->contents as $seoContent) {
                    $content .= $seoContent->content . "\n\n";
                }
            }
        }

        // Fallback: dùng description
        if (empty($content) && $seo) {
            $content = $seo->description ?? '';
        }

        return trim($content);
    }

    /**
     * Build prompt từ template
     */
    protected function buildPrompt(string $title, string $description, string $content, BlogRewriteWorkflow $workflow): string
    {
        $prompt = $workflow->prompt_template;
        $prompt = str_replace('@{{title}}', $title, $prompt);
        $prompt = str_replace('@{{description}}', $description, $prompt);
        $prompt = str_replace('@{{content}}', $content, $prompt);
        return $prompt;
    }

    /**
     * Build image prompt từ template
     */
    protected function buildImagePrompt(string $title, string $description, BlogRewriteWorkflow $workflow): string
    {
        $prompt = $workflow->image_prompt_template ?? '';
        $prompt = str_replace('@{{title}}', $title, $prompt);
        $prompt = str_replace('@{{description}}', $description, $prompt);
        return $prompt;
    }

    /**
     * Format content cho platform
     */
    protected function formatContentForPlatform(string $content, string $platform, array $settings = []): string
    {
        // Loại bỏ HTML tags
        $text = strip_tags($content);
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        // Format theo platform
        switch ($platform) {
            case 'twitter':
                // Twitter: 280 characters
                $text = mb_substr($text, 0, 280);
                break;
            case 'instagram':
                // Instagram: 2200 characters
                $text = mb_substr($text, 0, 2200);
                break;
            case 'facebook':
                // Facebook: 63206 characters
                $text = mb_substr($text, 0, 63206);
                break;
        }

        // Thêm hashtags nếu có
        if (!empty($settings['hashtags'])) {
            $hashtags = is_array($settings['hashtags']) 
                ? implode(' ', array_map(fn($tag) => '#' . ltrim($tag, '#'), $settings['hashtags']))
                : $settings['hashtags'];
            $text .= "\n\n" . $hashtags;
        }

        return $text;
    }
}

