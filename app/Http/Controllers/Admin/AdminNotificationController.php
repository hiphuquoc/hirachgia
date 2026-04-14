<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\CompanyOwnershipVerification;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

class AdminNotificationController extends Controller
{
    /**
     * Danh sách thông báo
     */
    public function list(Request $request)
    {
        $params = [];
        
        // Search theo type
        if (!empty($request->get('search_type'))) {
            $params['search_type'] = $request->get('search_type');
        }
        
        // Search theo status
        if (!empty($request->get('search_status'))) {
            $params['search_status'] = $request->get('search_status');
        }
        
        // Paginate
        $viewPerPage = Cookie::get('viewAdminNotification') ?? 20;
        $params['paginate'] = $viewPerPage;
        
        // Query
        $query = AdminNotification::with(['user', 'admin'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc');
        
        // Filter theo type
        if (!empty($params['search_type'])) {
            $query->where('type', $params['search_type']);
        }
        
        // Filter theo status
        if (!empty($params['search_status'])) {
            $query->where('status', $params['search_status']);
        }
        
        $list = $query->paginate($viewPerPage);
        
        // Thống kê
        $stats = [
            'pending' => AdminNotification::where('status', AdminNotification::STATUS_PENDING)->count(),
            'approved' => AdminNotification::where('status', AdminNotification::STATUS_APPROVED)->count(),
            'rejected' => AdminNotification::where('status', AdminNotification::STATUS_REJECTED)->count(),
        ];
        
        return view('admin.notification.list', compact('list', 'params', 'viewPerPage', 'stats'));
    }

    /**
     * Xem chi tiết thông báo
     */
    public function view(Request $request)
    {
        $id = $request->get('id') ?? 0;
        
        $notification = AdminNotification::with(['user', 'admin'])->findOrFail($id);
        
        // Load related data based on type
        $relatedData = null;
        if ($notification->type === AdminNotification::TYPE_COMPANY_OWNERSHIP_VERIFICATION) {
            $relatedData = CompanyOwnershipVerification::with(['company', 'user', 'reviewer'])
                ->where('user_id', $notification->user_id)
                ->where('company_id', $notification->reference_id)
                ->first();
        }
        
        return view('admin.notification.view', compact('notification', 'relatedData'));
    }

    /**
     * Duyệt thông báo
     */
    public function approve(Request $request, $id)
    {
        $notification = AdminNotification::findOrFail($id);
        
        if ($notification->status !== AdminNotification::STATUS_PENDING) {
            return back()->with('error', 'Thông báo này đã được xử lý rồi!');
        }
        
        $adminId = auth()->id();
        $notes = $request->input('admin_notes');
        
        DB::beginTransaction();
        try {
            $notification->approve($adminId, $notes);
            
            // Xử lý theo type
            if ($notification->type === AdminNotification::TYPE_COMPANY_OWNERSHIP_VERIFICATION) {
                $verification = CompanyOwnershipVerification::where('user_id', $notification->user_id)
                    ->where('company_id', $notification->reference_id)
                    ->where('status', CompanyOwnershipVerification::STATUS_PENDING)
                    ->first();
                
                if ($verification) {
                    $verification->approve($adminId, $notes);
                }
            }
            
            DB::commit();
            
            return redirect()->route('admin.notification.list')
                ->with('success', 'Đã duyệt thông báo thành công!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Từ chối thông báo
     */
    public function reject(Request $request, $id)
    {
        $notification = AdminNotification::findOrFail($id);
        
        if ($notification->status !== AdminNotification::STATUS_PENDING) {
            return back()->with('error', 'Thông báo này đã được xử lý rồi!');
        }
        
        $request->validate([
            'admin_notes' => 'required|string|min:10|max:500',
        ]);
        
        $adminId = auth()->id();
        $notes = $request->input('admin_notes');
        
        DB::beginTransaction();
        try {
            $notification->reject($adminId, $notes);
            
            // Xử lý theo type
            if ($notification->type === AdminNotification::TYPE_COMPANY_OWNERSHIP_VERIFICATION) {
                $verification = CompanyOwnershipVerification::where('user_id', $notification->user_id)
                    ->where('company_id', $notification->reference_id)
                    ->where('status', CompanyOwnershipVerification::STATUS_PENDING)
                    ->first();
                
                if ($verification) {
                    $verification->reject($adminId, $notes);
                }
            }
            
            DB::commit();
            
            return redirect()->route('admin.notification.list')
                ->with('success', 'Đã từ chối thông báo!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Đánh dấu đã đọc
     */
    public function markAsRead($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->markAsRead(auth()->id());
        
        return response()->json(['success' => true]);
    }

    /**
     * Lấy số lượng thông báo pending (AJAX)
     */
    public function getPendingCount()
    {
        $count = AdminNotification::where('status', AdminNotification::STATUS_PENDING)->count();
        
        return response()->json(['count' => $count]);
    }
}
