<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Place extends Model {
    use HasFactory, Searchable;
    protected $table        = 'place_info';
    protected $fillable     = [
        'seo_id', 
        'logo',
        'address',
        'phone',
        'website',
        'map',
        'working_time',
        'price',
        'outstanding',
        'status',
        'viewed',
        'shared',
        'notes',
        'flag_show',
    ];
    public $timestamps      = true;

    /* index dữ liệu SearchData */
    public function toSearchableArray() {
        $this->loadMissing(['seo', 'seos.infoSeo', 'categories.infoCategory']);

        return [
            'id'                => $this->id,
            'title'             => $this->seo->title ?? '',
            'seos'              => $this->seos->pluck('infoSeo.title')->filter()->values()->toArray() ?? [],
            'categories'        => $this->categories->pluck('infoCategory.seos.infoSeo.title')->filter()->values()->toArray() ?? [],
        ];
    }

    public static function getList($params = null){
        if (!empty($params['search_name'])) {
            $searchName = $params['search_name'];
    
            // Lấy danh sách ID từ Meilisearch (tìm trong seo.title)
            $ids = self::search($searchName)->get()->pluck('id')->toArray();
    
            // Truy vấn tiếp tục trong database với điều kiện khác
            $result = self::whereIn('id', $ids)
                        ->when(!empty($params['search_category']), function($query) use($params){
                            $query->whereHas('categories.infoCategory', function($q) use ($params){
                                $q->where('id', $params['search_category']);
                            });
                        })
                        ->with('seo')
                        ->orderBy('id', 'DESC')
                        ->paginate($params['paginate']);
    
            return $result;
        }

        // Truy vấn mặc định khi không tìm kiếm
        $result     = self::select('*')
                        ->when(!empty($params['search_category']), function($query) use($params){
                            $query->whereHas('categories.infoCategory', function($q) use ($params){
                                $q->where('id', $params['search_category']);
                            });
                        })
                        ->with('seo')
                        ->orderBy('id', 'DESC')
                        ->paginate($params['paginate']);
        return $result;
    }

    public static function insertItem($params){
        $id             = 0;
        if(!empty($params)){
            // Lưu trước, không sync với meilisearch
            $model = self::withoutSyncingToSearch(function () use ($params) {
                $model = new self();
                foreach($params as $key => $value) $model->{$key}  = $value;
                $model->save();
                return $model;
            });
            $id = $model->id;
            
            // Sau đó sync với meilisearch một cách an toàn
            try {
                $model->searchable();
            } catch (\Exception $e) {
                \Log::warning('Meilisearch indexing failed for place insert', [
                    'place_id' => $id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        return $id;
    }

    public static function updateItem($id, $params){
        $flag           = false;
        if(!empty($id)&&!empty($params)){
            // Lưu trước, không sync với meilisearch
            $model = self::withoutSyncingToSearch(function () use ($id, $params) {
                $model = self::find($id);
                if ($model) {
                    foreach($params as $key => $value) $model->{$key}  = $value;
                    $model->update();
                }
                return $model;
            });
            $flag = $model !== null;
            
            // Sau đó sync với meilisearch một cách an toàn
            if ($flag) {
                try {
                    $model->searchable();
                } catch (\Exception $e) {
                    \Log::warning('Meilisearch indexing failed for place update', [
                        'place_id' => $id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
        return $flag;
    }

    // quan trọng dùng để tối ưu vòng lặp khi duyệt tìm ngôn ngữ
    public function scopeWithDefaultSeoForLanguage($query, $language) {
        return $query->whereHas('seos', function ($q) use ($language) {
            $q->join('seo', 'seo.id', '=', 'relation_seo_place_info.seo_id')
            ->where('seo.language', $language);
        })
        ->with(['seos' => function ($q) use ($language) {
            $q->join('seo', 'seo.id', '=', 'relation_seo_place_info.seo_id')
            ->where('seo.language', $language);
        }]);
    }

    public function seo() {
        return $this->hasOne(\App\Models\Seo::class, 'id', 'seo_id');
    }

    public function seos() {
        return $this->hasMany(\App\Models\RelationSeoPlaceInfo::class, 'place_info_id', 'id');
    }

    public function categories(){
        return $this->hasMany(\App\Models\RelationCategoryPlacePlaceInfo::class, 'place_info_id', 'id');
    }

    public function files(){
        return $this->hasMany(\App\Models\SystemFile::class, 'attachment_id', 'id')->where('relation_table', 'place_info');
    }
}
