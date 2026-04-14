<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialMediaPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SocialMediaPostController extends Controller
{
    /**
     * Danh sách posts
     */
    public function list(Request $request)
    {
        $viewPerPage = Cookie::get('viewSocialMediaPost') ?? 20;
        
        $query = SocialMediaPost::with('blog.seo', 'account', 'workflow')
            ->orderBy('created_at', 'DESC');

        // Filter theo platform
        if ($request->has('platform') && $request->get('platform')) {
            $query->where('platform', $request->get('platform'));
        }

        // Filter theo status
        if ($request->has('status') && $request->get('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter theo account
        if ($request->has('account_id') && $request->get('account_id')) {
            $query->where('social_media_account_id', $request->get('account_id'));
        }

        $list = $query->paginate($viewPerPage);
        $params = $request->only(['platform', 'status', 'account_id']);

        return view('admin.social-media-posts.list', compact('list', 'viewPerPage', 'params'));
    }

    /**
     * Xem chi tiết post
     */
    public function view(Request $request)
    {
        $id = $request->get('id') ?? 0;
        $post = SocialMediaPost::with('blog.seo', 'account', 'workflow')->find($id);
        
        if (!$post) {
            return redirect()->route('admin.social-media-posts.list')
                ->with('error', 'Không tìm thấy post!');
        }

        return view('admin.social-media-posts.view', compact('post'));
    }
}

