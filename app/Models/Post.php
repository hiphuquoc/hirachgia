<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Post extends Model {
    use HasFactory, Searchable;
    protected $table        = 'post_info';
    protected $fillable     = [
        'seo_id',
        'user_id',
        'post_package_id',
        'duration_days',
        'logo',
        'outstanding',
        'post_status',
        'published_at',
        'expired_at',
        'pushed_at',
        'is_paid',
        'paid_amount',
        'wallet_transaction_id',
        'viewed',
        'notes',
    ];
    public $timestamps      = true;

    protected $casts = [
        'published_at' => 'datetime',
        'expired_at' => 'datetime',
        'pushed_at' => 'datetime',
        'is_paid' => 'boolean',
        'paid_amount' => 'decimal:2',
    ];

    /* index dữ liệu SearchData */
    public function toSearchableArray()
    {
        $this->loadMissing(['seo', 'seos.infoSeo', 'exchangeTags.infoExchangeTag.seos.infoSeo']);

        return [
            'id'     => $this->id,
            'title'  => optional($this->seo)->title ?? '',

            'seos'   => $this->seos?->pluck('infoSeo.title')->filter()->values()->toArray() ?? [],

            'exchangeTagsTitles' => $this->exchangeTags?->flatMap(function ($relation) {
                return optional($relation->infoExchangeTag)->seos
                    ?->pluck('infoSeo.title')
                    ->filter()
                    ?? collect();
            })->unique()->filter()->values()->toArray() ?? [],
        ];
    }

    public static function getList($params = null){
        if (!empty($params['search_name'])) {
            $searchName = $params['search_name'];
    
            // Lấy danh sách ID từ Meilisearch (tìm trong seo.title)
            $ids = self::search($searchName)->get()->pluck('id')->toArray();
    
            // Truy vấn tiếp tục trong database với điều kiện khác
            $result = self::whereIn('id', $ids)
                        ->when(!empty($params['search_exchange_info']), function($query) use($params){
                            $query->whereHas('exchangeInfos.infoExchangeInfo', function($q) use ($params){
                                $q->where('id', $params['search_exchange_info']);
                            });
                        })
                        ->when(!empty($params['search_exchange_tag']), function($query) use($params){
                            $query->whereHas('exchangeTags.infoExchangeTag', function($q) use ($params){
                                $q->where('id', $params['search_exchange_tag']);
                            });
                        })
                        ->with('seo')
                        ->orderBy('id', 'DESC')
                        ->paginate($params['paginate']);
    
            return $result;
        }

        // Truy vấn mặc định khi không tìm kiếm
        $result     = self::select('*')
                        ->when(!empty($params['search_exchange_info']), function($query) use($params){
                            $query->whereHas('exchangeInfos.infoExchangeInfo', function($q) use ($params){
                                $q->where('id', $params['search_exchange_info']);
                            });
                        })
                        ->when(!empty($params['search_exchange_tag']), function($query) use($params){
                            $query->whereHas('exchangeTags.infoExchangeTag', function($q) use ($params){
                                $q->where('id', $params['search_exchange_tag']);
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
            $model = Post::withoutSyncingToSearch(function () use ($params) {
                $model = new Post();
                foreach($params as $key => $value) $model->{$key}  = $value;
                $model->save();
                return $model;
            });
            $id = $model->id;
            
            // Sau đó sync với meilisearch một cách an toàn
            try {
                $model->searchable();
            } catch (\Exception $e) {
                \Log::warning('Meilisearch indexing failed for post insert', [
                    'post_id' => $id,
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
            $model = Post::withoutSyncingToSearch(function () use ($id, $params) {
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
                    \Log::warning('Meilisearch indexing failed for post update', [
                        'post_id' => $id,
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
            $q->join('seo', 'seo.id', '=', 'relation_seo_post_info.seo_id')
            ->where('seo.language', $language);
        })
        ->with(['seos' => function ($q) use ($language) {
            $q->join('seo', 'seo.id', '=', 'relation_seo_post_info.seo_id')
            ->where('seo.language', $language);
        }]);
    }

    public function seo() {
        return $this->hasOne(\App\Models\Seo::class, 'id', 'seo_id');
    }

    public function seos() {
        return $this->hasMany(\App\Models\RelationSeoPostInfo::class, 'post_info_id', 'id');
    }

    public function contact() {
        return $this->hasOne(\App\Models\PostContact::class, 'post_info_id', 'id');
    }

    public function exchanges(){
        return $this->hasMany(\App\Models\RelationExchangeInfoPostInfo::class, 'post_info_id', 'id');
    }

    public function exchangeTags(){
        return $this->hasMany(\App\Models\RelationExchangeTagPostInfo::class, 'post_info_id', 'id');
    }

    public function exchangeOutstandings(){
        return $this->hasMany(\App\Models\RelationPostInfoExchangeOutstanding::class, 'post_info_id', 'id');
    }

    public function files(){
        return $this->hasMany(\App\Models\SystemFile::class, 'attachment_id', 'id')->where('relation_table', 'post_info');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function postPackage() {
        return $this->belongsTo(PostPackage::class, 'post_package_id', 'id');
    }

    public function walletTransaction() {
        return $this->belongsTo(WalletTransaction::class, 'wallet_transaction_id', 'id');
    }

    public function trackingStats() {
        return $this->hasOne(\App\Models\PostTrackingStats::class, 'post_id', 'id');
    }

    public function trackings() {
        return $this->hasMany(\App\Models\PostTracking::class, 'post_id', 'id');
    }

    public function isExpired() {
        return $this->expired_at && $this->expired_at->isPast();
    }

    public function isPublished() {
        return $this->post_status === 'published' && !$this->isExpired();
    }

    public function belongsToUser($userId) {
        return $this->user_id === $userId;
    }
}
