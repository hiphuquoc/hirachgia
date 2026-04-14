<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cookie;

class PostReviewController extends Controller
{
    /**
     * Danh sách bài đăng chờ duyệt
     */
    public function list(Request $request)
    {
        $params = [];
        
        // Search theo tên
        if (!empty($request->get('search_name'))) {
            $params['search_name'] = $request->get('search_name');
        }
        
        // Search theo user
        if (!empty($request->get('search_user'))) {
            $params['search_user'] = $request->get('search_user');
        }
        
        // Paginate
        $viewPerPage = Cookie::get('viewPostReview') ?? 20;
        $params['paginate'] = $viewPerPage;
        
        // Lấy danh sách bài đăng chờ duyệt
        $query = Post::where('post_status', 'pending')
            ->with(['user', 'postPackage', 'seo'])
            ->orderBy('created_at', 'DESC');
        
        // Filter theo tên bài đăng
        if (!empty($params['search_name'])) {
            $query->whereHas('seo', function($q) use ($params) {
                $q->where('title', 'like', '%' . $params['search_name'] . '%');
            });
        }
        
        // Filter theo user
        if (!empty($params['search_user'])) {
            $query->whereHas('user', function($q) use ($params) {
                $q->where('name', 'like', '%' . $params['search_user'] . '%')
                  ->orWhere('email', 'like', '%' . $params['search_user'] . '%');
            });
        }
        
        $list = $query->paginate($viewPerPage);
        
        return view('admin.post-review.list', compact('list', 'params', 'viewPerPage'));
    }

    /**
     * Xem chi tiết bài đăng chờ duyệt
     */
    public function view(Request $request)
    {
        $id = $request->get('id') ?? 0;
        
        $post = Post::where('id', $id)
            ->where('post_status', 'pending')
            ->with(['user', 'postPackage', 'seo.postContents', 'seos'])
            ->first();
        
        if (empty($post)) {
            return redirect()->route('admin.post-review.list')
                ->with('error', 'Bài đăng không tồn tại hoặc không ở trạng thái chờ duyệt!');
        }
        
        return view('admin.post-review.view', compact('post'));
    }

    /**
     * Duyệt bài (chuyển từ pending -> published)
     */
    public function approve(Request $request, $id)
    {
        $post = Post::where('id', $id)
            ->where('post_status', 'pending')
            ->with('postPackage')
            ->first();
        
        if (empty($post)) {
            return back()->with('error', 'Bài đăng không tồn tại hoặc không ở trạng thái chờ duyệt!');
        }
        
        DB::beginTransaction();
        try {
            $now = now();
            $durationDays = $post->duration_days ?? ($post->postPackage->duration_days ?? 1);
            
            // Xử lý published_at
            $publishedAt = $post->published_at;
            
            if ($publishedAt) {
                // Đã có published_at (đăng theo lịch)
                $publishedAt = \Carbon\Carbon::parse($publishedAt);
                
                // Nếu published_at trong tương lai, giữ nguyên và chờ schedule
                // Nếu published_at <= now, publish ngay
                if ($publishedAt->lte($now)) {
                    $publishedAt = $now;
                }
            } else {
                // Không có published_at (đăng ngay), set = now
                $publishedAt = $now;
            }
            
            // Tính expired_at
            $expiredAt = $publishedAt->copy()->addDays($durationDays);
            
            // Cập nhật trạng thái
            // Nếu published_at trong tương lai, vẫn giữ status = published nhưng sẽ được check bởi command
            $post->update([
                'post_status' => 'published',
                'published_at' => $publishedAt,
                'expired_at' => $expiredAt,
            ]);
            
            // Cập nhật thông báo admin
            \App\Models\AdminNotification::where('type', \App\Models\AdminNotification::TYPE_POST_APPROVAL)
                ->where('reference_type', 'post')
                ->where('reference_id', $post->id)
                ->where('status', \App\Models\AdminNotification::STATUS_PENDING)
                ->first()
                ?->approve(auth()->id(), 'Bài đăng đã được duyệt và xuất bản.');
            
            DB::commit();
            
            return redirect()->route('admin.post-review.list')
                ->with('success', 'Duyệt bài thành công! Bài đăng đã được xuất bản.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Approve post error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Từ chối bài (chuyển từ pending -> rejected)
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'reject_reason' => 'nullable|string|max:500'
        ]);
        
        $post = Post::where('id', $id)
            ->where('post_status', 'pending')
            ->first();
        
        if (empty($post)) {
            return back()->with('error', 'Bài đăng không tồn tại hoặc không ở trạng thái chờ duyệt!');
        }
        
        DB::beginTransaction();
        try {
            // Cập nhật trạng thái
            $post->update([
                'post_status' => 'rejected',
            ]);
            
            // Cập nhật thông báo admin
            $rejectReason = $request->input('reject_reason', 'Bài đăng không đạt yêu cầu.');
            \App\Models\AdminNotification::where('type', \App\Models\AdminNotification::TYPE_POST_APPROVAL)
                ->where('reference_type', 'post')
                ->where('reference_id', $post->id)
                ->where('status', \App\Models\AdminNotification::STATUS_PENDING)
                ->first()
                ?->reject(auth()->id(), $rejectReason);
            
            DB::commit();
            
            return redirect()->route('admin.post-review.list')
                ->with('success', 'Từ chối bài đăng thành công!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Reject post error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Duyệt nhiều bài cùng lúc
     */
    public function approveMultiple(Request $request)
    {
        $request->validate([
            'post_ids' => 'required|array',
            'post_ids.*' => 'required|integer|exists:post_info,id'
        ]);
        
        $postIds = $request->get('post_ids');
        
        DB::beginTransaction();
        try {
            $posts = Post::whereIn('id', $postIds)
                ->where('post_status', 'pending')
                ->with('postPackage')
                ->get();
            
            foreach ($posts as $post) {
                $now = now();
                $durationDays = $post->duration_days ?? ($post->postPackage->duration_days ?? 1);
                
                // Xử lý published_at
                $publishedAt = $post->published_at;
                if ($publishedAt) {
                    $publishedAt = \Carbon\Carbon::parse($publishedAt);
                    if ($publishedAt->lte($now)) {
                        $publishedAt = $now;
                    }
                } else {
                    $publishedAt = $now;
                }
                
                // Tính expired_at
                $expiredAt = $publishedAt->copy()->addDays($durationDays);
                
                $post->update([
                    'post_status' => 'published',
                    'published_at' => $publishedAt,
                    'expired_at' => $expiredAt,
                ]);
                
                // Cập nhật thông báo admin cho từng bài
                \App\Models\AdminNotification::where('type', \App\Models\AdminNotification::TYPE_POST_APPROVAL)
                    ->where('reference_type', 'post')
                    ->where('reference_id', $post->id)
                    ->where('status', \App\Models\AdminNotification::STATUS_PENDING)
                    ->first()
                    ?->approve(auth()->id(), 'Bài đăng đã được duyệt và xuất bản (duyệt hàng loạt).');
            }
            
            DB::commit();
            
            return redirect()->route('admin.post-review.list')
                ->with('success', 'Đã duyệt ' . count($posts) . ' bài đăng thành công!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Approve multiple posts error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}

