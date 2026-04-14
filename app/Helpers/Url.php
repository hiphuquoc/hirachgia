<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\SettingController;
use App\Models\Seo;
use App\Models\EnSeo;

class Url {

    public static function checkUrlExists($slug){
        $infoPage           = new \Illuminate\Database\Eloquent\Collection;
        /* check ngôn ngữ */
        $infoPage           = Seo::select('*')
                                ->where('slug_full', $slug)
                                ->first();
        return $infoPage;
    }

    public static function buildBreadcrumb($slugFull, $currentSeo = null){
        $tmp            = explode('/', $slugFull);
        $result         = new \Illuminate\Database\Eloquent\Collection;
        $tmpCount       = count($tmp);
        
        foreach($tmp as $index => $item){
            // Tìm bằng slug trước
            $infoItem = Seo::select('*')
                            ->where('slug', $item)
                            ->first();
            
            // Nếu không tìm thấy bằng slug và là phần cuối cùng
            if(empty($infoItem) && $index === ($tmpCount - 1) && !empty($currentSeo)) {
                // Kiểm tra xem có phải là trang hiện tại không (slug_full khớp)
                if(!empty($currentSeo->slug_full) && $currentSeo->slug_full === $slugFull) {
                    $infoItem = $currentSeo;
                }
            }
            
            // Nếu vẫn không tìm thấy
            if(empty($infoItem)) {
                // Nếu là phần cuối và có currentSeo, sử dụng nó (fallback)
                if($index === ($tmpCount - 1) && !empty($currentSeo)) {
                    $infoItem = $currentSeo;
                } else {
                    // Nếu không phải phần cuối hoặc không có currentSeo, trả về null
                    return null;
                }
            }
            
            $result[] = $infoItem;
        }
        return $result;
    }

    public static function removeUrlParamsAndHash($url) {
        // Phân tích URL thành các thành phần
        $parsedUrl  = parse_url($url);

        // Lấy các phần cần thiết: scheme, host, path
        $scheme     = isset($parsedUrl['scheme']) ? $parsedUrl['scheme'] . '://' : '';
        $host       = $parsedUrl['host'] ?? '';
        $path       = $parsedUrl['path'] ?? '';

        // Ghép lại thành URL sạch (không query và fragment)
        return $scheme . $host . $path;
    }
}