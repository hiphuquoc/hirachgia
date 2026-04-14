<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Upload;
use App\Models\Seo;
use App\Models\Prompt;
use App\Models\RelationSeoCategoryPlace;
use App\Models\CategoryPlace;
use App\Services\BuildInsertUpdateModel;
use Illuminate\Support\Facades\DB;

class CategoryPlaceController extends Controller {

    public function __construct(BuildInsertUpdateModel $BuildInsertUpdateModel){
        $this->BuildInsertUpdateModel  = $BuildInsertUpdateModel;
    }

    public static function list(Request $request){
        $params             = [];
        if(!empty($request->get('search_name'))) $params['search_name'] = $request->get('search_name');
        $list               = CategoryPlace::getTreeCategory();
        return view('admin.categoryPlace.list', compact('list', 'params'));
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
        
        $item               = CategoryPlace::select('*')
                                ->where('id', $id)
                                ->with('seo.contents', 'seos.infoSeo.contents', 'seos.infoSeo.jobAutoTranslate')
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
                                    ->where('reference_table', 'category_place')
                                    ->get();
            
            $type               = !empty($itemSeo) ? 'edit' : 'create';
            $type               = $request->get('type') ?? $type;
            
            if($type=='edit'){
                $parents        = CategoryPlace::select('*')
                                    ->where('id', '!=', $item->id)
                                    ->get();
            }else {
                $parents        = CategoryPlace::all();
            }
            return view('admin.categoryPlace.view', compact('item', 'itemSeo', 'prompts', 'type', 'language', 'parents', 'message'));
        } else {
            return redirect()->route('admin.categoryPlace.list');
        }
    }

    public function createAndUpdate(Request $request){
        try {
            DB::beginTransaction();
            $idSeo              = $request->get('seo_id');
            $idSeoVI            = $request->get('seo_id_vi') ?? 0;
            $idCategory         = $request->get('category_place_id');
            $language           = $request->get('language');
            $categoryType       = 'category_place';
            $type               = $request->get('type');
            $sign               = $request->get('sign') ?? null;
            $icon               = $request->get('icon') ?? null;
            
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
                Seo::updateItem($idSeo, $seo);
            }else {
                $idSeo = Seo::insertItem($seo, $idSeoVI);
            }
            
            if(!empty($idSeo)){
                if(!empty($request->get('content'))) CategoryController::insertAndUpdateContents($idSeo, $request->get('content'));
                
                if($language=='vi'){
                    $flagShow           = !empty($request->get('flag_show'))&&$request->get('flag_show')=='on' ? 1 : 0;
                    if(empty($idCategory)){
                        $idCategory          = CategoryPlace::insertItem([
                            'flag_show'     => $flagShow,
                            'seo_id'        => $idSeo,
                            'sign'          => $sign,
                            'icon'          => $icon,
                        ]);
                    }else {
                        CategoryPlace::updateItem($idCategory, [
                            'flag_show'     => $flagShow,
                            'sign'          => $sign,
                            'icon'          => $icon,
                        ]);
                    }
                }
                
                $relationSeoCategoryInfo = RelationSeoCategoryPlace::select('*')
                                        ->where('seo_id', $idSeo)
                                        ->where('category_place_id', $idCategory)
                                        ->first();
                if(empty($relationSeoCategoryInfo)) RelationSeoCategoryPlace::insertItem([
                    'seo_id'        => $idSeo,
                    'category_place_id'   => $idCategory
                ]);
                DB::commit();
                
                $message        = [
                    'type'      => 'success',
                    'message'   => '<strong>Thành công!</strong> Đã cập nhật chuyên mục Địa điểm!'
                ];
                
                if(!empty($request->get('index_google'))&&$request->get('index_google')=='on') {
                    $flagIndex = IndexController::indexUrl($idSeo);
                    if($flagIndex==200){
                        $message['message'] = '<strong>Thành công!</strong> Đã cập nhật chuyên mục Địa điểm và Báo Google Index!';
                    }else {
                        $message['message'] = '<strong>Thành công!</strong> Đã cập nhật chuyên mục Địa điểm <span style="color:red;">nhưng báo Google Index lỗi</span>';
                    }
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
        return redirect()->route('admin.categoryPlace.view', ['id' => $idCategory, 'language' => $language]);
    }

    public function delete(Request $request){
        try {
            DB::beginTransaction();
            $id = $request->get('id');
            if (!$id) return false;

            $info       = CategoryPlace::select('*')
                            ->where('id', $id)
                            ->with('seo', 'seos')
                            ->first();

            if (!empty($info->seo->image)) {
                Upload::deleteWallpaper($info->seo->image);
            }

            $info->places()->delete();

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
            
            $info->delete();
            
            DB::commit();
            return true;
        } catch (\Exception $exception){
            DB::rollBack();
            return false;
        }
    }
}
