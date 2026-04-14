<?php

namespace App\Services;

use App\Models\HeaderTop;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;

class HeaderTopService
{
    protected $htmlCacheService;

    public function __construct(HtmlCacheService $htmlCacheService)
    {
        $this->htmlCacheService = $htmlCacheService;
    }

    /**
     * Lấy HTML của headerTop từ cache hoặc render mới
     * Cache key bao gồm language và route để tránh cache sai
     */
    public function getHeaderTopHtml($language = 'vi', $route = null)
    {
        $route = $route ?? request()->path();
        $cacheKey = 'html_header_top_' . $language . '_' . md5($route);
        
        return $this->htmlCacheService->getOrRender($cacheKey, function () use ($language, $route) {
            $headerTops = HeaderTop::getActiveForRoute($language, $route);
            
            if (empty($headerTops)) {
                return '';
            }
            
            // Nếu là collection (nhiều items), truyền collection
            // Nếu là single item, truyền array với 1 item
            if ($headerTops instanceof \Illuminate\Database\Eloquent\Collection) {
                $items = $headerTops;
            } else {
                $items = collect([$headerTops]);
            }
            
            return View::make('main.snippets.headerTop', [
                'headerTops' => $items,
                'language' => $language
            ])->render();
        });
    }

    /**
     * Xóa cache của headerTop
     */
    public function clearCache($language = null, $route = null)
    {
        if ($language && $route) {
            $cacheKey = 'html_header_top_' . $language . '_' . md5($route);
            $this->htmlCacheService->clear($cacheKey);
        } else {
            // Clear all headerTop cache (cần implement nếu cần)
            // Có thể dùng pattern matching hoặc lưu danh sách cache keys
        }
    }
}

