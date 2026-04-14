<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DepositPromotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class DepositPromotionController extends Controller
{
    public function list(Request $request)
    {
        $viewPerPage = Cookie::get('viewDepositPromotion') ?? 20;
        $list = DepositPromotion::orderBy('sort_order', 'ASC')
            ->orderBy('min_amount', 'ASC')
            ->paginate($viewPerPage);

        return view('admin.deposit-promotions.list', compact('list', 'viewPerPage'));
    }

    public function create()
    {
        return view('admin.deposit-promotions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0|gt:min_amount',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ], [
            'max_amount.gt' => 'Số tiền tối đa phải lớn hơn số tiền tối thiểu',
            'discount_percent.max' => 'Phần trăm chiết khấu không được vượt quá 100%',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu',
        ]);

        // Đảm bảo có ít nhất một loại chiết khấu
        if (empty($request->discount_percent) && empty($request->discount_amount)) {
            return back()->withInput()->with('error', 'Vui lòng nhập phần trăm hoặc số tiền chiết khấu!');
        }

        $params = $request->only([
            'name', 'min_amount', 'max_amount', 'discount_percent', 'discount_amount',
            'is_active', 'sort_order', 'start_date', 'end_date', 'description'
        ]);

        // Set default values
        $params['discount_percent'] = $params['discount_percent'] ?? 0;
        $params['discount_amount'] = $params['discount_amount'] ?? 0;
        $params['is_active'] = $request->has('is_active') ? 1 : 0;
        $params['sort_order'] = $params['sort_order'] ?? 0;

        try {
            DepositPromotion::create($params);
            return redirect()->route('admin.deposit-promotions.list')
                ->with('success', 'Tạo chương trình khuyến mãi thành công!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $item = DepositPromotion::findOrFail($id);
        return view('admin.deposit-promotions.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0|gt:min_amount',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ], [
            'max_amount.gt' => 'Số tiền tối đa phải lớn hơn số tiền tối thiểu',
            'discount_percent.max' => 'Phần trăm chiết khấu không được vượt quá 100%',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu',
        ]);

        // Đảm bảo có ít nhất một loại chiết khấu
        if (empty($request->discount_percent) && empty($request->discount_amount)) {
            return back()->withInput()->with('error', 'Vui lòng nhập phần trăm hoặc số tiền chiết khấu!');
        }

        $item = DepositPromotion::findOrFail($id);
        
        $params = $request->only([
            'name', 'min_amount', 'max_amount', 'discount_percent', 'discount_amount',
            'is_active', 'sort_order', 'start_date', 'end_date', 'description'
        ]);

        // Set default values
        $params['discount_percent'] = $params['discount_percent'] ?? 0;
        $params['discount_amount'] = $params['discount_amount'] ?? 0;
        $params['is_active'] = $request->has('is_active') ? 1 : 0;
        $params['sort_order'] = $params['sort_order'] ?? 0;

        try {
            $item->update($params);
            return redirect()->route('admin.deposit-promotions.list')
                ->with('success', 'Cập nhật chương trình khuyến mãi thành công!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $item = DepositPromotion::findOrFail($id);
        
        try {
            $item->delete();
            return redirect()->route('admin.deposit-promotions.list')
                ->with('success', 'Xóa chương trình khuyến mãi thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        $item = DepositPromotion::findOrFail($id);
        $item->is_active = !$item->is_active;
        $item->save();

        return back()->with('success', 'Cập nhật trạng thái thành công!');
    }
}

