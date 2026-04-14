<?php

namespace App\Models;

use App\Http\Controllers\Admin\HelperController;
use App\Http\Controllers\Admin\RedirectController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;

class Seo extends Model {
    use HasFactory;
    protected $table        = 'seo';
    protected $fillable     = [
        'title', 
        'description', 
        'image',
        'image_small',
        'level', 
        'parent', 
        'ordering',
        'topic', 
        'seo_title',
        'seo_description',
        'slug',
        'slug_full',
        'link_canonical',
        'type',
        'rating_author_name', 
        'rating_author_star',
        'rating_aggregate_count', 
        'rating_aggregate_star',
        'created_at',
        'updated_at',
        'language',
    ];

    public static function insertItem(array $params, int $idSeoVI = 0): int
    {
        // Tạo mới bản ghi
        $model = new Seo();

        // Gán các tham số vào model
        foreach ($params as $key => $value) {
            $model->{$key} = $value;
        }

        // Lưu vào cơ sở dữ liệu
        $model->save();

        // Trả về ID của bản ghi vừa được tạo
        return $model->id ?: 0;
    }

    public static function insertQuick(array $params): int
    {
        try {
            $seo = new Seo();
            foreach ($params as $key => $value) {
                $seo->{$key} = $value;
            }
            $seo->save();

            return $seo->id; // Trả về ID vừa insert
        } catch (\Exception $e) {
            Log::error('Lỗi insertQuick Seo', [
                'params' => $params,
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return 0;
        }
    }

    public static function updateItem($id, $params){
        // Đặt thời gian chờ không giới hạn
        set_time_limit(0);
        $flag               = false;
        if(!empty($id)&&!empty($params)){
            // Tối ưu: chỉ select các field cần thiết thay vì find() load tất cả
            // Load tất cả fillable fields để so sánh
            $model          = self::select('id', 'slug', 'slug_full', 'parent', 'title', 'description', 'image', 'level', 'ordering', 'topic', 'seo_title', 'seo_description', 'link_canonical', 'type', 'rating_author_name', 'rating_author_star', 'rating_aggregate_count', 'rating_aggregate_star', 'language')
                                ->where('id', $id)
                                ->first();
            if (!$model) {
                return false;
            }
            
            // Tối ưu: Kiểm tra xem có thay đổi thực sự không trước khi update
            $hasChanges = false;
            $changedFields = [];
            
            foreach($params as $key => $value) {
                // So sánh giá trị hiện tại với giá trị mới
                $currentValue = $model->{$key} ?? null;
                // Chuẩn hóa để so sánh (trim, null handling)
                $newValue = is_string($value) ? trim($value) : $value;
                $currentValue = is_string($currentValue) ? trim($currentValue) : $currentValue;
                
                if ($currentValue != $newValue) {
                    $hasChanges = true;
                    $changedFields[] = $key;
                    $model->{$key} = $newValue;
                }
            }
            
            // Chỉ xử lý slug_full nếu có thay đổi slug hoặc parent
            $needUpdateSlugFull = false;
            $slugFullOld = $model->slug_full;
            $slugFullNew = null;
            
            if (in_array('slug', $changedFields) || in_array('parent', $changedFields)) {
                $newSlug = $params['slug'] ?? $model->slug;
                $newParent = $params['parent'] ?? $model->parent;
                $slugFullNew = self::buildFullUrl($newSlug, $newParent);
                $needUpdateSlugFull = ($slugFullOld != $slugFullNew);
                
                if ($needUpdateSlugFull) {
                    $model->slug_full = $slugFullNew;
                    $hasChanges = true;
                }
            }
            
            // Chỉ update nếu có thay đổi thực sự
            if ($hasChanges) {
                $flag = $model->update();
                
                // Chỉ xử lý redirect và update children nếu slug_full thay đổi
                if($flag && $needUpdateSlugFull && $slugFullOld != $slugFullNew) {
                    // Tạo bản redirect 301 (async hoặc queue nếu có thể)
                    try {
                        $urlOldWithPrefix = RedirectController::filterUrl($slugFullOld);
                        $urlNewWithPrefix = RedirectController::filterUrl($slugFullNew);
                        RedirectController::createRedirectAndFix($urlOldWithPrefix, $urlNewWithPrefix);
                    } catch (\Exception $e) {
                        Log::warning('Redirect creation failed', ['error' => $e->getMessage()]);
                    }
                    
                    // Thay thế internal link trong content (chỉ khi cần thiết)
                    try {
                        self::replaceInternalLinksInSeoContents($slugFullOld, $slugFullNew);
                    } catch (\Exception $e) {
                        Log::warning('Replace internal links failed', ['error' => $e->getMessage()]);
                    }
                    
                    // Cập nhật lại slug_full của phần tử con (chỉ khi cần thiết)
                    try {
                        self::updateSlugChilds($model->id);
                    } catch (\Exception $e) {
                        Log::warning('Update slug children failed', ['error' => $e->getMessage()]);
                    }
                }
            } else {
                // Không có thay đổi, return true nhưng không update
                $flag = true;
            }
        }
        return $flag;
    }

    public static function replaceInternalLinksInSeoContents($slugOld, $slugNew){
        $baseUrl = config('app.url');
        $normalizedSlugOld = HelperController::normalizeUnicode($slugOld);
        
        // Tối ưu: Sử dụng LIKE thay vì REGEXP cho performance tốt hơn trên bảng lớn
        // REGEXP rất chậm trên bảng lớn, LIKE nhanh hơn nhiều
        $pattern1 = $baseUrl . '/' . $normalizedSlugOld;
        $pattern2 = '../../' . $normalizedSlugOld;
        
        // Chỉ select id và content để giảm memory
        $contentsMatch = SeoContent::select('id', 'content')
            ->where('content', 'LIKE', '%' . $pattern1 . '%')
            ->orWhere('content', 'LIKE', '%' . $pattern2 . '%')
            ->get();

        // Batch update để tối ưu
        if ($contentsMatch->isNotEmpty()) {
            DB::transaction(function () use ($contentsMatch, $slugOld, $slugNew) {
                foreach ($contentsMatch as $content) {
                    $newContent = self::replaceInternalLinks($slugOld, $slugNew, $content->content);
                    // Chỉ update nếu có thay đổi
                    if ($newContent !== $content->content) {
                        SeoContent::where('id', $content->id)
                            ->update(['content' => $newContent]);
                    }
                }
            });
        }
    }

    public static function replaceInternalLinks($slugOld, $slugNew, $content) {
        // Lấy giá trị URL từ biến môi trường
        $baseUrl = config('app.url');
        // Sử dụng regex để tìm và thay thế các liên kết nội bộ trong thuộc tính href
        $patterns = [
            // Định dạng URL đầy đủ
            '/href=["\']' . preg_quote($baseUrl, '/') . '\/' . preg_quote($slugOld, '/') . '(\?.*?)?["\']/u',
            // Định dạng URL tương đối
            '/href=["\']\.\.\/\.\.\/' . preg_quote($slugOld, '/') . '(\?.*?)?["\']/u'
        ];
        $replacements = [
            'href="' . $baseUrl . '/' . $slugNew . '$1"',
            'href="../../' . $slugNew . '$1"'
        ];
        // Thay thế các liên kết trong content
        $updatedContent = preg_replace($patterns, $replacements, $content);
        return $updatedContent;
    }

    public static function updateSlugChilds($idParent){
        // Tối ưu: Chỉ select các field cần thiết, sử dụng index trên parent
        $childs = self::select('id', 'level', 'parent', 'slug', 'slug_full')
                    ->where('parent', $idParent)
                    ->get();
        
        if ($childs->isEmpty()) {
            return;
        }
        
        // Batch update để tối ưu performance
        $updates = [];
        foreach($childs as $child){
            $slugFullNew = self::buildFullUrl($child->slug, $child->parent);
            $slugFullOld = $child->slug_full;
            
            if($slugFullNew != $slugFullOld){
                // Chuẩn bị data để batch update
                $updates[] = [
                    'id' => $child->id,
                    'slug_full' => $slugFullNew,
                    'slug_full_old' => $slugFullOld
                ];
            }
        }
        
        // Batch update slug_full
        if (!empty($updates)) {
            DB::transaction(function () use ($updates) {
                foreach ($updates as $update) {
                    // Chỉ update slug_full, không gọi updateItem để tránh recursive và các xử lý không cần thiết
                    self::where('id', $update['id'])
                        ->update(['slug_full' => $update['slug_full']]);
                    
                    // Tạo redirect và replace links (có thể queue sau nếu cần)
                    try {
                        $urlOldWithPrefix = RedirectController::filterUrl($update['slug_full_old']);
                        $urlNewWithPrefix = RedirectController::filterUrl($update['slug_full']);
                        RedirectController::createRedirectAndFix($urlOldWithPrefix, $urlNewWithPrefix);
                        self::replaceInternalLinksInSeoContents($update['slug_full_old'], $update['slug_full']);
                    } catch (\Exception $e) {
                        Log::warning('Update child slug failed', ['id' => $update['id'], 'error' => $e->getMessage()]);
                    }
                }
            });
            
            // Recursive update children (chỉ khi cần)
            foreach($updates as $update) {
                $hasChildren = self::where('parent', $update['id'])->exists();
                if($hasChildren) {
                    self::updateSlugChilds($update['id']);
                }
            }
        }
    }

    public static function getItemBySlug($slug = null){
        $result = null;
        if(!empty($slug)){
            $result = self::select('*')
                        ->where('slug', $slug)
                        ->first();
        }
        return $result;
    }

    public static function buildFullUrl($slug, $parent = 0){
        $url    = $slug;
        if(!empty($parent)){
            // Tối ưu: chỉ select slug_full, sử dụng index trên id
            $infoSeo    = self::select('slug_full')
                            ->where('id', $parent)
                            ->limit(1) // Thêm limit để tối ưu
                            ->first();
            if(!empty($infoSeo) && !empty($infoSeo->slug_full)){
                $url    =  $infoSeo->slug_full.'/'.$slug;
            }
        }
        return $url;
    }


    public function user(){
        return $this->hasOne(\App\Models\User::class, 'id', 'rating_author_name');
    }

    public function contents(){
        return $this->hasMany(\App\Models\SeoContent::class, 'seo_id', 'id')->orderBy('ordering')->orderBy('id');
    }

    // post_info dùng cấu trúc content riêng
    public function postContents(){
        return $this->hasMany(\App\Models\PostContent::class, 'seo_id', 'id')->orderBy('ordering')->orderBy('id');
    }

    public function source(){
        return $this->hasOne(\App\Models\Seo::class, 'id', 'link_canonical');
    }

    public function jobAutoTranslate(){
        return $this->hasMany(\App\Models\JobAutoTranslate::class, 'seo_id', 'id')->whereColumn('language', 'language');
    }

    public function jobAutoTranslateLinks() {
        return $this->hasMany(\App\Models\JobAutoTranslateLinks::class, 'seo_id', 'id');
    }

    public function attachments() {
        return $this->hasMany(\App\Models\PostAttachment::class, 'seo_id', 'id');
    }

    public function faqs() {
        return $this->hasMany(\App\Models\FAQ::class, 'seo_id', 'id');
    }
}
