<?php

namespace App\Services;

use App\Models\Workflow;
use App\Models\WorkflowSource;
use App\Models\WorkflowExecution;
use App\Helpers\CrawlHelper;
use App\Services\BlogWorkflowService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class WorkflowService
{
    protected $blogWorkflowService;

    public function __construct(BlogWorkflowService $blogWorkflowService)
    {
        $this->blogWorkflowService = $blogWorkflowService;
    }

    /**
     * Chạy workflow
     */
    public function runWorkflow(Workflow $workflow): WorkflowExecution
    {
        $execution = WorkflowExecution::createExecution($workflow->id);
        $execution->updateStatus('running');
        $execution->addLog("Bắt đầu chạy workflow: {$workflow->name}");

        try {
            // Lấy các sources đang active
            $sources = $workflow->sources()->where('is_active', true)->orderBy('priority', 'desc')->get();
            
            if ($sources->isEmpty()) {
                throw new \Exception('Không có nguồn nào được kích hoạt');
            }

            $articlesProcessed = 0;
            $articlesCreated = 0;
            $articlesFailed = 0;

            foreach ($sources as $source) {
                if ($articlesProcessed >= $workflow->max_articles_per_run) {
                    $execution->addLog("Đã đạt giới hạn số bài tối đa: {$workflow->max_articles_per_run}");
                    break;
                }

                try {
                    $execution->addLog("Đang xử lý nguồn: {$source->name} ({$source->url})");
                    
                    // Crawl articles từ source
                    $articles = $this->crawlSource($source);
                    
                    if (empty($articles)) {
                        $execution->addLog("Không tìm thấy bài viết mới từ nguồn: {$source->name}");
                        continue;
                    }

                    // Xử lý từng bài viết
                    foreach ($articles as $article) {
                        if ($articlesProcessed >= $workflow->max_articles_per_run) {
                            break;
                        }

                        $articlesProcessed++;
                        $execution->addLog("Đang xử lý bài viết: {$article['title']}");

                        try {
                            // Tạo blog từ article
                            $blogId = $this->blogWorkflowService->createBlogFromArticle(
                                $article,
                                $workflow,
                                $source
                            );

                            if ($blogId) {
                                $articlesCreated++;
                                $execution->addLog("Đã tạo blog thành công: ID {$blogId}");
                            } else {
                                $articlesFailed++;
                                $execution->addLog("Không thể tạo blog cho: {$article['title']}", 'warning');
                            }
                        } catch (\Exception $e) {
                            $articlesFailed++;
                            $execution->addLog("Lỗi khi tạo blog: " . $e->getMessage(), 'error');
                            Log::error("WorkflowService: Lỗi tạo blog", [
                                'workflow_id' => $workflow->id,
                                'article' => $article,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }

                    // Cập nhật last_crawled_at
                    $source->last_crawled_at = now();
                    $source->save();

                } catch (\Exception $e) {
                    $execution->addLog("Lỗi khi xử lý nguồn {$source->name}: " . $e->getMessage(), 'error');
                    Log::error("WorkflowService: Lỗi xử lý source", [
                        'workflow_id' => $workflow->id,
                        'source_id' => $source->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Cập nhật kết quả
            $execution->articles_processed = $articlesProcessed;
            $execution->articles_created = $articlesCreated;
            $execution->articles_failed = $articlesFailed;
            $execution->updateStatus('completed');
            $execution->addLog("Hoàn thành workflow. Đã xử lý: {$articlesProcessed}, Thành công: {$articlesCreated}, Thất bại: {$articlesFailed}");

        } catch (\Exception $e) {
            $execution->updateStatus('failed', $e->getMessage());
            $execution->addLog("Lỗi nghiêm trọng: " . $e->getMessage(), 'error');
            Log::error("WorkflowService: Lỗi nghiêm trọng", [
                'workflow_id' => $workflow->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return $execution;
    }

    /**
     * Crawl articles từ source
     */
    protected function crawlSource(WorkflowSource $source): array
    {
        $articles = [];

        try {
            if ($source->type === 'rss') {
                $articles = $this->crawlRss($source);
            } elseif ($source->type === 'website') {
                $articles = $this->crawlWebsite($source);
            } elseif ($source->type === 'api') {
                $articles = $this->crawlApi($source);
            }
        } catch (\Exception $e) {
            Log::error("WorkflowService: Lỗi crawl source", [
                'source_id' => $source->id,
                'error' => $e->getMessage()
            ]);
        }

        // Lọc các URL đã crawl trước đó
        $crawledUrls = $source->last_crawled_urls ?? [];
        $newArticles = [];
        
        foreach ($articles as $article) {
            if (!in_array($article['url'], $crawledUrls)) {
                $newArticles[] = $article;
                $crawledUrls[] = $article['url'];
            }
        }

        // Cập nhật last_crawled_urls (giữ tối đa 1000 URLs)
        if (count($crawledUrls) > 1000) {
            $crawledUrls = array_slice($crawledUrls, -1000);
        }
        $source->last_crawled_urls = $crawledUrls;
        $source->save();

        return $newArticles;
    }

    /**
     * Crawl RSS feed
     */
    protected function crawlRss(WorkflowSource $source): array
    {
        $articles = [];
        
        try {
            $html = CrawlHelper::getHtml($source->url);
            if (empty($html)) {
                return $articles;
            }

            // Parse RSS XML
            $xml = simplexml_load_string($html);
            if (!$xml) {
                return $articles;
            }

            foreach ($xml->channel->item as $item) {
                $articles[] = [
                    'title' => (string) $item->title,
                    'description' => (string) ($item->description ?? ''),
                    'content' => (string) ($item->{'content:encoded'} ?? $item->description ?? ''),
                    'url' => (string) $item->link,
                    'published_at' => isset($item->pubDate) ? date('Y-m-d H:i:s', strtotime((string) $item->pubDate)) : now(),
                ];
            }
        } catch (\Exception $e) {
            Log::error("WorkflowService: Lỗi parse RSS", [
                'source_id' => $source->id,
                'url' => $source->url,
                'error' => $e->getMessage()
            ]);
        }

        return $articles;
    }

    /**
     * Crawl website với selector
     */
    protected function crawlWebsite(WorkflowSource $source): array
    {
        $articles = [];
        
        try {
            $html = CrawlHelper::getHtml($source->url);
            if (empty($html)) {
                return $articles;
            }

            // Sử dụng DOMDocument để parse HTML
            $dom = new \DOMDocument();
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
            $xpath = new \DOMXPath($dom);

            // Parse theo selector (cần implement logic phù hợp)
            // Tạm thời trả về empty, cần implement chi tiết hơn
            // Có thể sử dụng thư viện như Goutte hoặc Symfony DomCrawler
            
        } catch (\Exception $e) {
            Log::error("WorkflowService: Lỗi crawl website", [
                'source_id' => $source->id,
                'url' => $source->url,
                'error' => $e->getMessage()
            ]);
        }

        return $articles;
    }

    /**
     * Crawl từ API
     */
    protected function crawlApi(WorkflowSource $source): array
    {
        $articles = [];
        
        try {
            $response = \Illuminate\Support\Facades\Http::get($source->url);
            if ($response->successful()) {
                $data = $response->json();
                // Parse data theo format API (cần customize)
                // Tạm thời trả về empty
            }
        } catch (\Exception $e) {
            Log::error("WorkflowService: Lỗi crawl API", [
                'source_id' => $source->id,
                'url' => $source->url,
                'error' => $e->getMessage()
            ]);
        }

        return $articles;
    }
}

