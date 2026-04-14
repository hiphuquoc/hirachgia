<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Google\Client as Google_Client;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Exception;

class ProviderController extends Controller {

    public function saveIntendedUrl(Request $request){
        $url = $request->input('url');
        if ($url && filter_var($url, FILTER_VALIDATE_URL)) {
            // Only save if URL is from same domain
            $appUrl = config('app.url');
            if (strpos($url, $appUrl) === 0) {
                $request->session()->put('url.intended', $url);
                return response()->json(['success' => true]);
            }
        }
        return response()->json(['success' => false]);
    }

    public function googleLogin(Request $request){
        try {
            set_time_limit(30);
            
            $cookieToken = $request->cookie('g_csrf_token');
            $inputToken = $request->input('g_csrf_token');
            
            if ($cookieToken && $inputToken && $cookieToken !== $inputToken) {
                return response()->json(['success' => false, 'error' => 'Invalid CSRF token'], 400);
            }
            
            $idToken = $request->input('credential');
            if (!$idToken) {
                return response()->json(['success' => false, 'error' => 'Missing credential'], 400);
            }
            
            $clientId = config('app.google_client_id') ?: config('services.google.client_id');
            if (!$clientId) {
                return response()->json(['success' => false, 'error' => 'Google authentication not configured'], 500);
            }
            
            $client = new Google_Client(['client_id' => $clientId]);
            $payload = $client->verifyIdToken($idToken);
            
            if (!$payload) {
                return response()->json(['success' => false, 'error' => 'Invalid authentication token'], 400);
            }
            
            $email = $payload['email'] ?? null;
            if (!$email) {
                return response()->json(['success' => false, 'error' => 'Email not found in token'], 400);
            }
            
            $finduser = User::where('email', $email)->first();
            
            if($finduser){
                $dataUpdate = [
                    'provider'      => 'google',
                    'provider_id'   => $payload['sub'] ?? null
                ];
                if(empty($finduser->password)){
                    $dataUpdate['password'] = Hash::make(config('main_'.config('app.name').'.password_user_default'));
                }
                User::updateItem($finduser->id, $dataUpdate);
                Auth::login($finduser);
            } else {
                $arrayCreate = [
                    'email'         => $email,
                    'name'          => $payload['name'] ?? 'Google User',
                    'provider'      => 'google',
                    'provider_id'   => $payload['sub'] ?? null,
                    'password'      => Hash::make(config('main_'.config('app.name').'.password_user_default')),
                    'role'          => 'user',
                    'wallet_balance' => 0,
                ];
                $newUser = User::create($arrayCreate);
                Auth::login($newUser);
            }
            
            $request->session()->regenerate();
            
            $redirectUrl = $request->session()->pull('url.intended', route('user.dashboard.index'));
            
            if ($redirectUrl === route('user.dashboard.index') && $request->header('referer')) {
                $referer = $request->header('referer');
                $appUrl = config('app.url');
                if (strpos($referer, $appUrl) === 0) {
                    $redirectUrl = $referer;
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Đăng nhập thành công!',
                'redirect' => $redirectUrl
            ]);
            
        } catch (Exception $e) {
            \Log::error('Google login error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Đăng nhập Google thất bại. Vui lòng thử lại.'
            ], 500);
        }
    }


    public function facebookRedirect(){
        return Socialite::driver('facebook')->redirect();
    }

    public function facebookCallback(Request $request){
        try {
            $socialUser = Socialite::driver('facebook')->user();
            
            // Tìm user theo provider_id (ưu tiên) hoặc email
            $finduser = null;
            $facebookId = $socialUser->getId();
            $email = $socialUser->getEmail();
            
            // Ưu tiên tìm theo provider_id
            if ($facebookId) {
                $finduser = User::where('provider', 'facebook')
                    ->where('provider_id', $facebookId)
                    ->first();
            }
            
            // Nếu không tìm thấy và có email, tìm theo email
            if (!$finduser && $email) {
                $finduser = User::where('email', $email)->first();
            }
            
            if(!empty($finduser)){
                // User đã tồn tại - cập nhật thông tin
                $dataUpdate = [
                    'provider'      => 'facebook',
                    'provider_id'   => $socialUser->getId(),
                ];
                
                // Cập nhật name nếu rỗng
                if(empty($finduser->name) && $socialUser->getName()) {
                    $dataUpdate['name'] = $socialUser->getName();
                }
                
                // Tạo password mặc định nếu chưa có
                if(empty($finduser->password)){
                    $dataUpdate['password'] = Hash::make(config('main_'.config('app.name').'.password_user_default', 'default_password_123'));
                }
                
                // Cập nhật avatar nếu có
                if(empty($finduser->avatar) && $socialUser->getAvatar()) {
                    $dataUpdate['avatar'] = $socialUser->getAvatar();
                }
                
                User::updateItem($finduser->id, $dataUpdate);
                Auth::login($finduser);
            } else {
                // Tạo user mới
                $email = $socialUser->getEmail();
                
                // Nếu không có email, tạo email giả từ Facebook ID
                if (!$email) {
                    $email = 'fb_' . $socialUser->getId() . '@facebook.temp';
                }
                
                // Kiểm tra email đã tồn tại chưa
                $existingUser = User::where('email', $email)->first();
                if ($existingUser) {
                    // Nếu email đã tồn tại nhưng không phải Facebook user, cập nhật
                    $dataUpdate = [
                        'provider'      => 'facebook',
                        'provider_id'   => $facebookId,
                    ];
                    User::updateItem($existingUser->id, $dataUpdate);
                    Auth::login($existingUser);
                } else {
                    // Tạo user mới
                    $arrayCreate = [
                        'email'         => $email,
                        'name'          => $socialUser->getName() ?? 'Facebook User',
                        'provider'      => 'facebook',
                        'provider_id'   => $facebookId,
                        'password'      => Hash::make(config('main_'.config('app.name').'.password_user_default', 'default_password_123')),
                        'role'          => 'user',
                        'wallet_balance' => 0,
                    ];
                    
                    // Thêm avatar nếu có
                    if($socialUser->getAvatar()) {
                        $arrayCreate['avatar'] = $socialUser->getAvatar();
                    }
                    
                    $newUser = User::create($arrayCreate);
                    Auth::login($newUser);
                }
            }
            
            $request->session()->regenerate();
            return redirect($_SERVER['HTTP_REFERER'] ?? route('user.dashboard.index'));
        } catch (Exception $e) {
            \Log::error('Facebook login error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect('/')->with('error', 'Đăng nhập Facebook thất bại. Vui lòng thử lại.');
        }
    }

}
