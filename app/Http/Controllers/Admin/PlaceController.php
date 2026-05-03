<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\RoutingController;
use App\Helpers\Upload;
use App\Models\CategoryPlace;
use App\Models\Place;
use App\Models\Seo;
use App\Models\RelationCategoryPlacePlaceInfo;
use App\Models\RelationSeoPlaceInfo;
use App\Models\Prompt;
use App\Models\Tag;
use App\Helpers\Image;
use App\Services\BuildInsertUpdateModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;

use Laravel\Scout\EngineManager;
use Meilisearch\Client as MeilisearchClient;
use Illuminate\Support\Facades\Log;
use App\Services\HtmlCacheService;

class PlaceController extends Controller {

    public function __construct(BuildInsertUpdateModel $BuildInsertUpdateModel){
        $this->BuildInsertUpdateModel  = $BuildInsertUpdateModel;
    }

    public function list(Request $request){
        $params             = [];
        if(!empty($request->get('search_name'))) $params['search_name'] = $request->get('search_name');
        if(!empty($request->get('search_category'))) $params['search_category'] = $request->get('search_category');
        
        $viewPerPage        = Cookie::get('viewPlaceInfo') ?? 50;
        $params['paginate'] = $viewPerPage;
        $categories         = CategoryPlace::all();
        $list               = Place::getList($params);
        return view('admin.place.list', compact('list', 'categories', 'params', 'viewPerPage'));
    }

    public function view(Request $request){
        $message            = $request->get('message') ?? null;
        $id                 = $request->get('id') ?? 0;
        $language           = $request->get('language') ?? 'vi';
        
        $flagView           = false;
        foreach(config('language') as $ld){
            if($ld['key']==$language) {
                $flagView   = true;
                break;
            }
        }
        
        $item               = Place::select('*')
                                ->where('id', $id)
                                ->with('seo.contents', 'seos.infoSeo.contents', 'seos.infoSeo.jobAutoTranslate', 'files')
                                ->first();
        if(empty($item) && $id != 0) $flagView = false;
        
        if($flagView==true){
            $itemSeo            = null;
            if(!empty($item->seos)){
                foreach($item->seos as $s){
                    if(!empty($s->infoSeo->language)&&$s->infoSeo->language==$language) {
                        $itemSeo = $s->infoSeo;
                        break;
                    }
                }
            }
            
            $prompts            = Prompt::select('*')
                                    ->where('reference_table', 'place_info')
                                    ->get();
            $tags               = Tag::all();
            $type               = !empty($itemSeo) ? 'edit' : 'create';
            $type               = $request->get('type') ?? $type;
            
            $parents            = CategoryPlace::all();
            return view('admin.place.view', compact('item', 'itemSeo', 'prompts', 'type', 'tags', 'language', 'parents', 'message'));
        } else {
            return redirect()->route('admin.place.list');
        }
    }

    public function createAndUpdate(Request $request){
        try {
            DB::beginTransaction();
            $idSeo              = $request->get('seo_id') ?? 0;
            $idSeoVI            = $request->get('seo_id_vi') ?? 0;
            $idPlace            = $request->get('place_info_id');
            $language           = $request->get('language');
            $categoryType       = 'place_info';
            $type               = $request->get('type');
            
            $action             = !empty($idSeo)&&$type=='edit' ? 'edit' : 'create';
            
            $dataPath           = [];
            if($request->hasFile('image')) {
                $name           = !empty($request->get('slug')) ? $request->get('slug') : time();
                $fileName       = $name.'.'.config('image.extension');
                $folderUpload   =  config('main_'.config('app.name').'.google_cloud_storage.images');
                $dataPath       = Upload::uploadWallpaper($request->file('image'), $fileName, $folderUpload);
            }
            
            $seo                = $this->BuildInsertUpdateModel->buildArrayTableSeo($request->all(), $categoryType, $dataPath);
            if($action=='edit'){
                if(!empty($request->get('content'))) CategoryController::insertAndUpdateContents($idSeo, $request->get('content'));
                Seo::updateItem($idSeo, $seo);
            }else {
                $idSeo = Seo::insertItem($seo, $idSeoVI);
                if(!empty($request->get('content'))) CategoryController::insertAndUpdateContents($idSeo, $request->get('content'));
            }
            
            if($language=='vi'){
                $status           = !empty($request->get('status'))&&$request->get('status')=='on' ? 1 : 0;
                $outstanding      = !empty($request->get('outstanding'))&&$request->get('outstanding')=='on' ? 1 : 0;
                $flagShow         = !empty($request->get('flag_show'))&&$request->get('flag_show')=='on' ? 1 : 0;

                $placeData = [
                    'status'        => $status,
                    'outstanding'   => $outstanding,
                    'flag_show'     => $flagShow,
                    'address'       => $request->get('address'),
                    'phone'         => $request->get('phone'),
                    'website'       => $request->get('website'),
                    'map'           => $request->get('map'),
                    'working_time'  => $request->get('working_time'),
                    'price'         => $request->get('price'),
                ];

                if(empty($idPlace)){
                    $placeData['seo_id'] = $idSeo;
                    $idPlace = Place::insertItem($placeData);
                }else {
                    Place::updateItem($idPlace, $placeData);
                }
                
                RelationCategoryPlacePlaceInfo::select('*')
                    ->where('place_info_id', $idPlace)
                    ->delete();
                if(!empty($request->get('categories'))){
                    foreach($request->get('categories') as $idCategoryPlace){
                        RelationCategoryPlacePlaceInfo::insertItem([
                            'category_place_id'  => $idCategoryPlace,
                            'place_info_id'      => $idPlace
                        ]);
                    }
                }
            }
            
            $relationSeoPlaceInfo = RelationSeoPlaceInfo::select('*')
                                    ->where('seo_id', $idSeo)
                                    ->where('place_info_id', $idPlace)
                                    ->first();
            if(empty($relationSeoPlaceInfo)) RelationSeoPlaceInfo::insertItem([
                'seo_id'        => $idSeo,
                'place_info_id'   => $idPlace
            ]);

            // === Gallery Upload ===
            if($request->hasFile('galleries') && $language=='vi'){
                GalleryController::upload($request->file('galleries'), [
                    'name'              => $request->get('slug') ?? 'place-'.time(),
                    'attachment_id'     => $idPlace,
                    'relation_table'    => 'place_info',
                    'file_type'         => 'image',
                ]);
            }
            DB::commit();

            $this->clearHtmlCacheForPlace($idPlace);
            
            $message        = [
                'type'      => 'success',
                'message'   => '<strong>Thành công!</strong> Đã cập nhật Địa điểm!'
            ];
            
            if(!empty($request->get('index_google'))&&$request->get('index_google')=='on') {
                $flagIndex = IndexController::indexUrl($idSeo);
                if($flagIndex==200){
                    $message['message'] = '<strong>Thành công!</strong> Đã cập nhật Địa điểm và Báo Google Index!';
                }else {
                    $message['message'] = '<strong>Thành công!</strong> Đã cập nhật Địa điểm <span style="color:red;">nhưng báo Google Index lỗi</span>';
                }
            }
        } catch (\Exception $exception){
            DB::rollBack();
        }
        
        if(empty($message)){
            $message        = [
                'type'      => 'danger',
                'message'   => '<strong>Thất bại!</strong> Có lỗi xảy ra, vui lòng thử lại'
            ];
        }
        $request->session()->put('message', $message);
        return redirect()->route('admin.place.view', ['id' => $idPlace, 'language' => $language]);
    }

    public function delete(Request $request){
        try {
            DB::beginTransaction();
            
            $id = $request->get('id');
            if (!$id) return false;

            $info       = Place::select('*')
                            ->where('id', $id)
                            ->with('seo', 'seos')
                            ->first();

            if (!$info) return false;

            $this->clearHtmlCacheForPlace($id);

            if (!empty($info->seo->image)) {
                Upload::deleteWallpaper($info->seo->image);
            }

            $info->categories()->delete();

            foreach ($info->seos as $s) {
                if (!empty($s->infoSeo->image)) {
                    Upload::deleteWallpaper($s->infoSeo->image);
                }

                if (!empty($s->infoSeo->contents)) {
                    foreach ($s->infoSeo->contents as $c) {
                        $c->delete();
                    }
                }

                $s->infoSeo()->delete();
                $s->delete();
            }

            $engineManager = app(EngineManager::class);
            $engineManager->forgetEngines();
            \App\Models\Place::withoutSyncingToSearch(function () use ($info) {
                $info->delete();
            });

            try {
                $meili = new MeilisearchClient(config('services.meilisearch.host'), config('services.meilisearch.key'));
                $meili->index('place_info')->deleteDocument($id);
            } catch (\Exception $e) {
                Log::warning("Meilisearch delete failed for place ID $id: ".$e->getMessage());
            }
            DB::commit();
            return true;
        } catch (\Exception $exception){
            DB::rollBack();
            return false;
        }
    }

    /**
     * Xóa file cache HTML trang chi tiết địa điểm (mọi ngôn ngữ) sau khi sửa/xóa.
     */
    private function clearHtmlCacheForPlace($placeInfoId): void
    {
        if (empty($placeInfoId) || !config('app.cache_html', false)) {
            return;
        }
        $htmlCacheService = app(HtmlCacheService::class);
        $seoIds = RelationSeoPlaceInfo::where('place_info_id', $placeInfoId)->pluck('seo_id');
        foreach ($seoIds as $seoId) {
            $slugFull = Seo::where('id', $seoId)->value('slug_full');
            if (!empty($slugFull)) {
                $htmlCacheService->clear(RoutingController::buildNameCache($slugFull));
            }
        }
    }
}
