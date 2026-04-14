<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountProgram;
use App\Models\DiscountTier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class DiscountProgramController extends Controller
{
    public function list(Request $request)
    {
        $viewPerPage = Cookie::get('viewDiscountProgram') ?? 20;
        $list = DiscountProgram::with('tiers')
            ->orderBy('ordering', 'ASC')
            ->paginate($viewPerPage);

        return view('admin.discount-programs.list', compact('list', 'viewPerPage'));
    }

    public function create()
    {
        return view('admin.discount-programs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'ordering' => 'integer|min:0',
            'tiers' => 'required|array|min:1',
            'tiers.*.days' => 'required|integer|min:1',
            'tiers.*.discount_percent' => 'required|numeric|min:0|max:100',
            'tiers.*.label' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $params = $request->only(['name', 'description', 'is_active', 'ordering']);
            $params['is_active'] = $request->has('is_active') ? 1 : 0;
            
            $id = DiscountProgram::insertItem($params);

            // Nếu bật active, tự tắt các chương trình khác để tránh chọn nhầm (chỉ nên có 1 active)
            if ($params['is_active'] == 1) {
                DiscountProgram::where('id', '!=', $id)->update(['is_active' => 0]);
            }

            // Tạo tiers
            foreach ($request->tiers as $index => $tierData) {
                DiscountTier::create([
                    'discount_program_id' => $id,
                    'days' => $tierData['days'],
                    'discount_percent' => $tierData['discount_percent'],
                    'label' => $tierData['label'] ?? null,
                    'ordering' => $index,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.discount-programs.list')
                ->with('success', 'Tạo chương trình giảm giá thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())->withInput();
        }
    }

    public function view($id)
    {
        $item = DiscountProgram::with('tiers')->findOrFail($id);
        return view('admin.discount-programs.view', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'ordering' => 'integer|min:0',
            'tiers' => 'required|array|min:1',
            'tiers.*.id' => 'nullable|exists:discount_tiers,id',
            'tiers.*.days' => 'required|integer|min:1',
            'tiers.*.discount_percent' => 'required|numeric|min:0|max:100',
            'tiers.*.label' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $item = DiscountProgram::findOrFail($id);
            
            $params = $request->only(['name', 'description', 'is_active', 'ordering']);
            $params['is_active'] = $request->has('is_active') ? 1 : 0;
            
            DiscountProgram::updateItem($id, $params);

            // Nếu bật active, tự tắt các chương trình khác để tránh chọn nhầm
            if ($params['is_active'] == 1) {
                DiscountProgram::where('id', '!=', $id)->update(['is_active' => 0]);
            }

            // Xóa các tier cũ không còn trong request
            $tierIds = collect($request->tiers)->pluck('id')->filter();
            DiscountTier::where('discount_program_id', $id)
                ->whereNotIn('id', $tierIds)
                ->delete();

            // Cập nhật hoặc tạo tiers
            foreach ($request->tiers as $index => $tierData) {
                if (!empty($tierData['id'])) {
                    // Update existing tier
                    DiscountTier::where('id', $tierData['id'])
                        ->where('discount_program_id', $id)
                        ->update([
                            'days' => $tierData['days'],
                            'discount_percent' => $tierData['discount_percent'],
                            'label' => $tierData['label'] ?? null,
                            'ordering' => $index,
                        ]);
                } else {
                    // Create new tier
                    DiscountTier::create([
                        'discount_program_id' => $id,
                        'days' => $tierData['days'],
                        'discount_percent' => $tierData['discount_percent'],
                        'label' => $tierData['label'] ?? null,
                        'ordering' => $index,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.discount-programs.view', $id)
                ->with('success', 'Cập nhật chương trình giảm giá thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())->withInput();
        }
    }

    public function delete($id)
    {
        $item = DiscountProgram::findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Xóa các tiers
            DiscountTier::where('discount_program_id', $id)->delete();
            // Xóa program
            $item->delete();
            
            DB::commit();
            
            return redirect()->route('admin.discount-programs.list')
                ->with('success', 'Xóa chương trình giảm giá thành công!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}

