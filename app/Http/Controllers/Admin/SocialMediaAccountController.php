<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialMediaAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class SocialMediaAccountController extends Controller
{
    /**
     * Danh sách accounts
     */
    public function list(Request $request)
    {
        $viewPerPage = Cookie::get('viewSocialMediaAccount') ?? 20;
        $list = SocialMediaAccount::orderBy('created_at', 'DESC')
            ->paginate($viewPerPage);

        return view('admin.social-media-accounts.list', compact('list', 'viewPerPage'));
    }

    /**
     * Xem chi tiết account
     */
    public function view(Request $request)
    {
        $id = $request->get('id') ?? 0;
        $account = SocialMediaAccount::find($id);
        
        if (!$account) {
            return redirect()->route('admin.social-media-accounts.list')
                ->with('error', 'Không tìm thấy account!');
        }

        return view('admin.social-media-accounts.view', compact('account'));
    }

    /**
     * Tạo mới account
     */
    public function create()
    {
        return view('admin.social-media-accounts.create');
    }

    /**
     * Lưu account mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'platform' => 'required|in:facebook,twitter,instagram,linkedin,tiktok',
            'account_id' => 'nullable|string',
            'account_name' => 'nullable|string',
            'access_token' => 'nullable|string',
            'refresh_token' => 'nullable|string',
            'credentials' => 'nullable|json',
            'is_active' => 'boolean',
        ]);

        try {
            $credentials = [];
            if ($request->has('api_key')) {
                $credentials['api_key'] = $request->get('api_key');
            }
            if ($request->has('api_secret')) {
                $credentials['api_secret'] = $request->get('api_secret');
            }

            $accountId = SocialMediaAccount::insertItem([
                'name' => $request->get('name'),
                'platform' => $request->get('platform'),
                'account_id' => $request->get('account_id'),
                'account_name' => $request->get('account_name'),
                'access_token' => $request->get('access_token'),
                'refresh_token' => $request->get('refresh_token'),
                'credentials' => !empty($credentials) ? json_encode($credentials) : null,
                'token_expires_at' => $request->get('token_expires_at') ? now()->parse($request->get('token_expires_at')) : null,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'settings' => $request->get('settings') ? json_encode($request->get('settings')) : null,
                'notes' => $request->get('notes'),
                'created_by' => auth()->id() ?? 1,
            ]);

            return redirect()->route('admin.social-media-accounts.view', ['id' => $accountId])
                ->with('success', 'Tạo account thành công!');

        } catch (\Exception $e) {
            Log::error("SocialMediaAccountController: Lỗi tạo account", [
                'error' => $e->getMessage()
            ]);
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Cập nhật account
     */
    public function update(Request $request)
    {
        $id = $request->get('id');
        $account = SocialMediaAccount::find($id);

        if (!$account) {
            return back()->with('error', 'Không tìm thấy account!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'platform' => 'required|in:facebook,twitter,instagram,linkedin,tiktok',
            'account_id' => 'nullable|string',
            'account_name' => 'nullable|string',
            'access_token' => 'nullable|string',
            'refresh_token' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        try {
            $credentials = $account->credentials ?? [];
            if ($request->has('api_key')) {
                $credentials['api_key'] = $request->get('api_key');
            }
            if ($request->has('api_secret')) {
                $credentials['api_secret'] = $request->get('api_secret');
            }

            SocialMediaAccount::updateItem($id, [
                'name' => $request->get('name'),
                'platform' => $request->get('platform'),
                'account_id' => $request->get('account_id'),
                'account_name' => $request->get('account_name'),
                'access_token' => $request->get('access_token') ?: $account->access_token,
                'refresh_token' => $request->get('refresh_token') ?: $account->refresh_token,
                'credentials' => !empty($credentials) ? json_encode($credentials) : null,
                'token_expires_at' => $request->get('token_expires_at') ? now()->parse($request->get('token_expires_at')) : null,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'settings' => $request->get('settings') ? json_encode($request->get('settings')) : null,
                'notes' => $request->get('notes'),
            ]);

            return redirect()->route('admin.social-media-accounts.view', ['id' => $id])
                ->with('success', 'Cập nhật account thành công!');

        } catch (\Exception $e) {
            Log::error("SocialMediaAccountController: Lỗi cập nhật account", [
                'account_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Xóa account
     */
    public function delete(Request $request)
    {
        $id = $request->get('id');
        $account = SocialMediaAccount::find($id);

        if (!$account) {
            return back()->with('error', 'Không tìm thấy account!');
        }

        try {
            // Kiểm tra xem có posts nào đang dùng account này không
            if ($account->posts()->count() > 0) {
                return back()->with('error', 'Không thể xóa account này vì đang có posts sử dụng!');
            }

            $account->delete();

            return redirect()->route('admin.social-media-accounts.list')
                ->with('success', 'Xóa account thành công!');

        } catch (\Exception $e) {
            Log::error("SocialMediaAccountController: Lỗi xóa account", [
                'account_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Test connection
     */
    public function testConnection(Request $request)
    {
        $id = $request->get('id');
        $account = SocialMediaAccount::find($id);

        if (!$account) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy account']);
        }

        try {
            $socialMediaService = app(\App\Services\SocialMedia\SocialMediaService::class);
            $isValid = $socialMediaService->validateAccount($account);

            return response()->json([
                'success' => $isValid,
                'message' => $isValid ? 'Kết nối thành công!' : 'Kết nối thất bại!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ]);
        }
    }
}

