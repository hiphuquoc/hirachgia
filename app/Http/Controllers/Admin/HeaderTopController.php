<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use App\Models\HeaderTop;

class HeaderTopController extends Controller
{
    /**
     * List all header top items
     */
    public function list(Request $request)
    {
        $params = [];
        $language = $request->get('language') ?? 'vi';
        
        // Search
        if (!empty($request->get('search_message'))) {
            $params['search_message'] = $request->get('search_message');
        }
        
        // Paginate
        $viewPerPage = Cookie::get('viewHeaderTop') ?? 20;
        $params['paginate'] = $viewPerPage;
        
        // Get list
        $query = HeaderTop::query();
        
        if (!empty($params['search_message'])) {
            $query->where('message', 'like', '%' . $params['search_message'] . '%');
        }
        
        $query->where('language', $language);
        $query->orderBy('ordering', 'asc')->orderBy('id', 'desc');
        
        $list = $query->paginate($viewPerPage);
        
        return view('admin.headerTop.list', compact('list', 'viewPerPage', 'params', 'language'));
    }
    
    /**
     * View form for create/edit
     */
    public function view(Request $request)
    {
        $id = $request->get('id') ?? 0;
        $language = $request->get('language') ?? 'vi';
        $type = $request->get('type') ?? 'create';
        
        $item = null;
        if (!empty($id)) {
            $item = HeaderTop::find($id);
            if ($item) {
                $type = 'edit';
                $language = $item->language;
            } else {
                return redirect()->route('admin.headerTop.list', ['language' => $language]);
            }
        }
        
        // Get available languages
        $languages = config('language', []);
        
        return view('admin.headerTop.view', compact('item', 'type', 'language', 'languages'));
    }
    
    /**
     * Create or update header top
     */
    public function createAndUpdate(Request $request)
    {
        // Xử lý checkbox is_active trước khi validate
        $request->merge([
            'is_active' => $request->has('is_active') ? true : false
        ]);
        
        $request->validate([
            'badge_text' => 'nullable|string|max:255',
            'message' => 'required|string',
            'link' => 'nullable|url',
            'link_text' => 'nullable|string|max:255',
            'language' => 'required|string',
            'is_active' => 'boolean',
            'display_location' => 'required|string|in:all,user,main',
            'duration' => 'nullable|integer|min:1000|max:60000',
            'ordering' => 'nullable|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
        
        try {
            DB::beginTransaction();
            
            $id = $request->get('id') ?? 0;
            $type = $request->get('type') ?? 'create';
            
            $data = [
                'badge_text' => $request->get('badge_text') ?? 'KHUYẾN MÃI',
                'message' => $request->get('message'),
                'link' => $request->get('link'),
                'link_text' => $request->get('link_text'),
                'language' => $request->get('language'),
                'is_active' => $request->get('is_active') ? 1 : 0,
                'display_location' => $request->get('display_location') ?? 'all',
                'duration' => $request->get('duration') ?? 5000,
                'ordering' => $request->get('ordering') ?? 0,
                'start_date' => $request->get('start_date') ? date('Y-m-d H:i:s', strtotime($request->get('start_date'))) : null,
                'end_date' => $request->get('end_date') ? date('Y-m-d H:i:s', strtotime($request->get('end_date'))) : null,
            ];
            
            if ($type == 'edit' && !empty($id)) {
                HeaderTop::updateItem($id, $data);
                $message = [
                    'type' => 'success',
                    'message' => '<strong>Thành công!</strong> Đã cập nhật thông báo Header Top!'
                ];
            } else {
                $id = HeaderTop::insertItem($data);
                $message = [
                    'type' => 'success',
                    'message' => '<strong>Thành công!</strong> Đã thêm thông báo Header Top mới!'
                ];
            }
            
            DB::commit();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            $message = [
                'type' => 'danger',
                'message' => '<strong>Thất bại!</strong> Có lỗi xảy ra: ' . $exception->getMessage()
            ];
        }
        
        $request->session()->put('message', $message);
        return redirect()->route('admin.headerTop.view', ['id' => $id, 'language' => $request->get('language')]);
    }
    
    /**
     * Delete header top
     */
    public function delete(Request $request)
    {
        try {
            $id = $request->get('id');
            
            if (!$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID không hợp lệ!'
                ]);
            }
            
            $item = HeaderTop::find($id);
            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy dữ liệu!'
                ]);
            }
            
            $item->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa thành công!'
            ]);
            
        } catch (\Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $exception->getMessage()
            ]);
        }
    }
}

