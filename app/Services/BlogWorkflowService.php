<?php

namespace App\Services;

use App\Models\Workflow;
use App\Models\WorkflowSource;
use App\Models\Blog;
use App\Models\Seo;
use App\Models\CategoryBlog;
use App\Models\RelationCategoryBlogBlogInfo;
use App\Models\RelationSeoBlogInfo;
use App\Http\Controllers\Admin\ChatGptController;
use App\Http\Controllers\Admin\CategoryController;
use App\Services\ImageGenerationService;
use App\Helpers\Upload;
use App\Helpers\Charactor;
use App\Services\BuildInsertUpdateModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogWorkflowService
{
    protected $imageGenerationService;

    public function __construct(ImageGenerationService $imageGenerationService)
    {
        $this->imageGenerationService = $imageGenerationService;
    }

    /**
     * Tạo blog từ article đã crawl
     */
    public function createBlogFromArticle(array $article, Workflow $workflow, WorkflowSource $source): ?int
    {
        try {
            DB::beginTransaction();

            // 1. Tạo prompt từ template
            $prompt = $this->buildPrompt($article, $workflow);
            
            // 2. Gọi AI viết lại content
            $aiContent = $this->generateContent($prompt, $workflow);
            if (empty($aiContent)) {
                throw new \Exception('Không thể tạo content từ AI');
            }

            // 3. Tạo ảnh từ AI
            $imagePath = null;
            if (!empty($workflow->image_prompt_template)) {
                $imagePrompt = $this->buildImagePrompt($article, $workflow);
                $imageUrl = $this->imageGenerationService->generateImage($imagePrompt, $workflow);
                
                if ($imageUrl) {
                    // Download và upload ảnh lên GCS
                    $imagePath = $this->uploadImageFromUrl($imageUrl, $article['title']);
                }
            }

            // 4. Tạo slug từ title
            $slug = Charactor::convertStrToUrl($article['title']);
            $slug = $this->ensureUniqueSlug($slug);

            // 5. Tạo SEO data
            $seoData = [
                'title' => $article['title'],
                'description' => $this->extractDescription($aiContent),
                'image' => $imagePath,
                'seo_title' => $article['title'],
                'seo_description' => $this->extractDescription($aiContent, 160),
                'slug' => $slug,
                'type' => 'blog_info',
                'rating_aggregate_count' => 0,
                'rating_aggregate_star' => null,
                'language' => 'vi',
                'created_by' => 1,
            ];

            // 6. Tạo SEO
            $idSeo = Seo::insertItem($seoData, 0);

            // 7. Tạo blog
            $idBlog = Blog::insertItem([
                'seo_id' => $idSeo,
                'status' => 1, // Published
                'outstanding' => 0,
            ]);

            // 8. Insert content
            CategoryController::insertAndUpdateContents($idSeo, $aiContent);

            // 9. Gán category nếu có
            if ($workflow->category_blog_id) {
                RelationCategoryBlogBlogInfo::insertItem([
                    'category_blog_id' => $workflow->category_blog_id,
                    'blog_info_id' => $idBlog,
                ]);
            }

            // 10. Tạo relation
            RelationSeoBlogInfo::insertItem([
                'seo_id' => $idSeo,
                'blog_info_id' => $idBlog,
            ]);

            DB::commit();

            Log::info("BlogWorkflowService: Đã tạo blog thành công", [
                'blog_id' => $idBlog,
                'title' => $article['title'],
            ]);

            return $idBlog;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("BlogWorkflowService: Lỗi tạo blog", [
                'article' => $article,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Build prompt từ template
     */
    protected function buildPrompt(array $article, Workflow $workflow): string
    {
        $prompt = $workflow->prompt_template;
        
        // Replace placeholders
        $prompt = str_replace('{{title}}', $article['title'] ?? '', $prompt);
        $prompt = str_replace('{{description}}', $article['description'] ?? '', $prompt);
        $prompt = str_replace('{{content}}', $article['content'] ?? '', $prompt);
        $prompt = str_replace('{{url}}', $article['url'] ?? '', $prompt);
        
        return $prompt;
    }

    /**
     * Build image prompt từ template
     */
    protected function buildImagePrompt(array $article, Workflow $workflow): string
    {
        $prompt = $workflow->image_prompt_template ?? '';
        
        // Replace placeholders
        $prompt = str_replace('{{title}}', $article['title'] ?? '', $prompt);
        $prompt = str_replace('{{description}}', $article['description'] ?? '', $prompt);
        
        return $prompt;
    }

    /**
     * Generate content từ AI
     */
    protected function generateContent(string $prompt, Workflow $workflow): ?string
    {
        try {
            // Lấy settings từ workflow
            $settings = $workflow->settings ?? [];
            $model = $settings['ai_model'] ?? 'gpt-4o';
            $temperature = $settings['temperature'] ?? 0.7;
            $maxTokens = $settings['max_tokens'] ?? 4000;

            // Tạo prompt object giả lập
            $promptObj = (object) [
                'version' => $model,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
            ];

            // Gọi ChatGptController
            $response = ChatGptController::callApi($prompt, $promptObj);

            if (!empty($response['choices'][0]['message']['content'])) {
                return $response['choices'][0]['message']['content'];
            }

            return null;
        } catch (\Exception $e) {
            Log::error("BlogWorkflowService: Lỗi generate content", [
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Upload ảnh từ URL
     */
    protected function uploadImageFromUrl(string $imageUrl, string $title): ?string
    {
        try {
            $slug = Charactor::convertStrToUrl($title);
            $fileName = $slug . '-' . time() . '.' . config('image.extension');
            $folderUpload = config('main_' . config('app.name') . '.google_cloud_storage.images');
            
            return Upload::uploadWallpaperByUrl($imageUrl, pathinfo($fileName, PATHINFO_FILENAME), $folderUpload);
        } catch (\Exception $e) {
            Log::error("BlogWorkflowService: Lỗi upload ảnh", [
                'image_url' => $imageUrl,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Đảm bảo slug unique
     */
    protected function ensureUniqueSlug(string $slug): string
    {
        $originalSlug = $slug;
        $counter = 1;
        
        while (Seo::where('slug', $slug)->where('type', 'blog_info')->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    /**
     * Extract description từ content
     */
    protected function extractDescription(string $content, int $length = 300): string
    {
        // Loại bỏ HTML tags
        $text = strip_tags($content);
        // Loại bỏ khoảng trắng thừa
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);
        
        // Cắt theo độ dài
        if (mb_strlen($text) > $length) {
            $text = mb_substr($text, 0, $length);
            $text = mb_substr($text, 0, mb_strrpos($text, ' ')) . '...';
        }
        
        return $text;
    }
}

