<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class PostPackageController extends Controller
{
    public function list(Request $request)
    {
        $viewPerPage = Cookie::get('viewPostPackage') ?? 20;
        $list = PostPackage::orderBy('priority', 'DESC')
            ->orderBy('ordering', 'ASC')
            ->paginate($viewPerPage);

        return view('admin.post-packages.list', compact('list', 'viewPerPage'));
    }

    public function create()
    {
        return view('admin.post-packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'color_code' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_highlighted' => 'boolean',
            'requires_approval' => 'boolean',
            'priority' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $params = $request->only([
            'name', 'color_code', 'icon_svg', 'description', 'price', 'duration_days',
            'is_highlighted', 'requires_approval', 'priority', 'is_active', 'ordering'
        ]);
        
        // Convert checkbox values
        $params['is_highlighted'] = $request->has('is_highlighted') ? 1 : 0;
        $params['requires_approval'] = $request->has('requires_approval') ? 1 : 0;
        $params['is_active'] = $request->has('is_active') ? 1 : 0;
        
        // Process features array - Let model handle JSON encoding via cast
        if ($request->has('features')) {
            $features = [];
            foreach ($request->input('features', []) as $feature) {
                if (!empty($feature['name'])) {
                    $features[] = [
                        'name' => $feature['name'],
                        'enabled' => isset($feature['enabled']) && $feature['enabled'] == '1' ? true : false,
                    ];
                }
            }
            $params['features'] = !empty($features) ? $features : null;
        } else {
            $params['features'] = null;
        }

        $id = PostPackage::insertItem($params);

        if ($id) {
            return redirect()->route('admin.post-packages.list')
                ->with('success', 'Tạo gói đăng tin thành công!');
        }

        return back()->with('error', 'Có lỗi xảy ra!');
    }

    public function edit($id)
    {
        $item = PostPackage::findOrFail($id);
        return view('admin.post-packages.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'color_code' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'icon_svg' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*.name' => 'required|string|max:255',
            'features.*.enabled' => 'boolean',
            'is_highlighted' => 'boolean',
            'requires_approval' => 'boolean',
            'priority' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $params = $request->only([
            'name', 'color_code', 'icon_svg', 'description', 'price', 'duration_days',
            'is_highlighted', 'requires_approval', 'priority', 'is_active', 'ordering'
        ]);
        
        // Convert checkbox values
        $params['is_highlighted'] = $request->has('is_highlighted') ? 1 : 0;
        $params['requires_approval'] = $request->has('requires_approval') ? 1 : 0;
        $params['is_active'] = $request->has('is_active') ? 1 : 0;
        
        // Process features array - Let model handle JSON encoding via cast
        if ($request->has('features')) {
            $features = [];
            foreach ($request->input('features', []) as $feature) {
                if (!empty($feature['name'])) {
                    $features[] = [
                        'name' => $feature['name'],
                        'enabled' => isset($feature['enabled']) && $feature['enabled'] == '1' ? true : false,
                    ];
                }
            }
            $params['features'] = !empty($features) ? $features : null;
        } else {
            $params['features'] = null;
        }

        $flag = PostPackage::updateItem($id, $params);

        if ($flag) {
            return redirect()->route('admin.post-packages.list')
                ->with('success', 'Cập nhật gói đăng tin thành công!');
        }

        return back()->with('error', 'Có lỗi xảy ra!');
    }

    public function delete($id)
    {
        $item = PostPackage::findOrFail($id);
        
        // Kiểm tra xem có bài đăng nào đang dùng gói này không
        if ($item->posts()->count() > 0) {
            return back()->with('error', 'Không thể xóa gói này vì đang có bài đăng sử dụng!');
        }

        $item->delete();
        return redirect()->route('admin.post-packages.list')
            ->with('success', 'Xóa gói đăng tin thành công!');
    }
}

