<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

// ============================================================================
// PUBLIC CONTROLLERS - Controllers cho người dùng công khai
// ============================================================================
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController as CategoryPublic;
use App\Http\Controllers\PostController as PostPublic;
use App\Http\Controllers\CompanyController as CompanyPublic;
use App\Http\Controllers\CategoryBlogController as CategoryBlogPublic;
use App\Http\Controllers\SettingController as SettingPublic;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ConfirmController;
use App\Http\Controllers\OrderController as OrderPublic;
use App\Http\Controllers\VNPayController;
use App\Http\Controllers\RoutingController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\CookieController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\GoogledriveController;
use App\Http\Controllers\CheckOnpageController;

// ============================================================================
// AUTHENTICATION CONTROLLERS - Controllers cho xác thực
// ============================================================================
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProviderController;

// ============================================================================
// ADMIN CONTROLLERS - Controllers cho quản trị viên
// ============================================================================
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\SourceController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\ExchangeController;
use App\Http\Controllers\Admin\ExchangeTagController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\CategoryBlogController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryPlaceController;
use App\Http\Controllers\Admin\PlaceController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\PromptController;
use App\Http\Controllers\Admin\ApiAIController;
use App\Http\Controllers\Admin\ChatGptController;
use App\Http\Controllers\Admin\ImproveController;
use App\Http\Controllers\Admin\ImproveTranslateController;
use App\Http\Controllers\Admin\CheckTranslateOfPageController;
use App\Http\Controllers\Admin\HelperController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TranslateController;
use App\Http\Controllers\Admin\WorkflowController;
use App\Http\Controllers\Admin\SocialMediaAccountController;
use App\Http\Controllers\Admin\BlogRewriteWorkflowController;
use App\Http\Controllers\Admin\SocialMediaPostController;
use App\Http\Controllers\Admin\HeaderTopController;
use App\Http\Controllers\Admin\SliderController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Đây là nơi đăng ký các route web cho ứng dụng. Các route này được
| load bởi RouteServiceProvider trong một group có middleware "web".
|
*/

// ============================================================================
// SITEMAP ROUTES - Đặt trên cùng, trước mọi route khác
// ============================================================================
Route::get('sitemap.xml', fn() => SitemapController::serve('sitemap.xml'))
    ->name('sitemap.main');

Route::get('sitemap/{type}.xml', fn($type) => SitemapController::serve("sitemap/{$type}.xml"))
    ->where('type', '[a-zA-Z0-9_-]+')
    ->name('sitemap.child');

Route::get('sitemap/{language}/{type}.xml', function ($language, $type) {
    if (preg_match('/^(.+)-(\d+)(\.xml)?$/', $type, $m)) {
        $file = "sitemap/{$language}/{$m[1]}-{$m[2]}.xml";
    } else {
        $file = "sitemap/{$language}/{$type}.xml";
    }
    return SitemapController::serve($file);
})
    ->where('language', '[a-z]{2}')
    ->where('type', '[a-zA-Z0-9_-]+(\-\d+)?')
    ->name('sitemap.childForLanguage');

// ============================================================================
// AUTHENTICATION ROUTES - Routes xác thực người dùng
// ============================================================================
Route::get('/he-thong', [LoginController::class, 'loginForm'])->name('admin.loginForm');
Route::post('/loginAdmin', [LoginController::class, 'loginAdmin'])->name('admin.loginAdmin');
Route::post('/loginCustomer', [LoginController::class, 'loginCustomer'])->name('admin.loginCustomer');
Route::post('/registerCustomer', [LoginController::class, 'registerCustomer'])->name('admin.registerCustomer');
Route::post('/forgotPassword', [LoginController::class, 'forgotPassword'])->name('admin.forgotPassword');
Route::get('/reset-password', [LoginController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/resetPassword', [LoginController::class, 'resetPassword'])->name('admin.resetPassword');
Route::post('/changePassword', [\App\Http\Controllers\User\AccountController::class, 'updatePassword'])->name('admin.changePassword');
Route::get('/logout', [LoginController::class, 'logout'])->name('admin.logout');
Route::get('/createUser', [LoginController::class, 'create'])->name('admin.createUser');

// Đăng nhập với Google
Route::get('/setCsrfFirstTime', [CookieController::class, 'setCsrfFirstTime'])->name('main.setCsrfFirstTime');
Route::get('/get-csrf-token', [CookieController::class, 'getCsrfToken'])->name('main.getCsrfToken');
Route::post('/save-intended-url', [ProviderController::class, 'saveIntendedUrl'])->name('main.saveIntendedUrl');
Route::post('/auth/google/login', [ProviderController::class, 'googleLogin'])->name('main.google.login');

// Đăng nhập với Facebook
Route::get('/auth/facebook/redirect', [ProviderController::class, 'facebookRedirect'])->name('main.facebook.redirect');
Route::get('/auth/facebook/callback', [ProviderController::class, 'facebookCallback'])->name('main.facebook.callback');

// ============================================================================
// USER ROUTES - Routes cho người dùng đã đăng nhập
// ============================================================================
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    // Dashboard - Trang tổng hợp
    Route::get('/', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard.index');
    Route::post('/notifications/{notificationId}/read', [\App\Http\Controllers\User\DashboardController::class, 'markNotificationRead'])->name('dashboard.notification.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\User\DashboardController::class, 'markAllNotificationsRead'])->name('dashboard.notifications.read-all');
    
    // Account Settings - Cài đặt tài khoản
    Route::get('/account/change-password', [\App\Http\Controllers\User\AccountController::class, 'changePassword'])->name('account.changePassword');
    Route::get('/account/profile', [\App\Http\Controllers\User\AccountController::class, 'profile'])->name('account.profile');
    Route::post('/account/profile', [\App\Http\Controllers\User\AccountController::class, 'updateProfile'])->name('account.profile.update');
    
    // Wallet - Ví tiền
    Route::get('/wallet', [\App\Http\Controllers\User\WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/deposit', [\App\Http\Controllers\User\WalletController::class, 'depositForm'])->name('wallet.deposit.form');
    Route::post('/wallet/deposit', [\App\Http\Controllers\User\WalletController::class, 'deposit'])->name('wallet.deposit');
    Route::get('/wallet/calculate-promotion', [\App\Http\Controllers\User\WalletController::class, 'calculatePromotion'])->name('wallet.calculatePromotion');
    Route::get('/wallet/history', [\App\Http\Controllers\User\WalletController::class, 'history'])->name('wallet.history');
    Route::get('/wallet/bank-transfer/{transaction}', [\App\Http\Controllers\User\WalletController::class, 'bankTransfer'])->name('wallet.bank-transfer');
    Route::get('/wallet/transaction/{id}', [\App\Http\Controllers\User\WalletController::class, 'transactionDetail'])->name('wallet.transaction.detail');
    
    // Wallet Payment Callbacks - Callback thanh toán ví
    Route::get('/wallet/payment/momo/callback', [\App\Http\Controllers\User\WalletPaymentController::class, 'handleMomoCallback'])->name('wallet.payment.momo.callback');
    Route::get('/wallet/payment/zalopay/callback', [\App\Http\Controllers\User\WalletPaymentController::class, 'handleZalopayCallback'])->name('wallet.payment.zalopay.callback');
    Route::get('/wallet/payment/vnpay/callback', [\App\Http\Controllers\User\WalletPaymentController::class, 'handleVNPayCallback'])->name('wallet.payment.vnpay.callback');
    
    // Company Upgrade - Nâng cấp DN Vàng
    Route::get('/company-upgrade', [\App\Http\Controllers\User\CompanyUpgradeController::class, 'index'])->name('company-upgrade.index');
    Route::get('/company-upgrade/{id}/edit', [\App\Http\Controllers\User\CompanyUpgradeController::class, 'edit'])->name('company-upgrade.edit');
    Route::put('/company-upgrade/{id}', [\App\Http\Controllers\User\CompanyUpgradeController::class, 'update'])->name('company-upgrade.update');
    Route::post('/company-upgrade/{id}/request-ownership', [\App\Http\Controllers\User\CompanyUpgradeController::class, 'requestOwnership'])->name('company-upgrade.request-ownership');
    Route::get('/company-upgrade/search', [\App\Http\Controllers\User\CompanyUpgradeController::class, 'search'])->name('company-upgrade.search');
    Route::post('/company-upgrade', [\App\Http\Controllers\User\CompanyUpgradeController::class, 'store'])->name('company-upgrade.store');
    
    // Company Management - Theo dõi doanh nghiệp
    Route::get('/company-management', [\App\Http\Controllers\User\CompanyManagementController::class, 'index'])->name('company-management.index');
    Route::get('/company-management/{companyId}', [\App\Http\Controllers\User\CompanyManagementController::class, 'show'])->where('companyId', '[0-9]+')->name('company-management.show');
    Route::get('/company-management/search', [\App\Http\Controllers\User\CompanyManagementController::class, 'search'])->name('company-management.search');
    Route::post('/company-management/add-tracking', [\App\Http\Controllers\User\CompanyManagementController::class, 'addTracking'])->name('company-management.add-tracking');
    Route::get('/company-management/get-remove-info', [\App\Http\Controllers\User\CompanyManagementController::class, 'getRemoveTrackingInfo'])->name('company-management.get-remove-info');
    Route::post('/company-management/remove-tracking', [\App\Http\Controllers\User\CompanyManagementController::class, 'removeTracking'])->name('company-management.remove-tracking');
    Route::delete('/company-management/delete-transaction/{transactionId}', [\App\Http\Controllers\User\CompanyManagementController::class, 'deleteTransaction'])->name('company-management.delete-transaction');
    
    // Posts - Quản lý bài viết của người dùng
    // Đặt các route cụ thể (có path dài hơn) trước các route generic (có {id}) để tránh conflict
    Route::get('/posts', [\App\Http\Controllers\User\PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [\App\Http\Controllers\User\PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [\App\Http\Controllers\User\PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/pricing-preview', [\App\Http\Controllers\User\PostController::class, 'pricingPreview'])->name('posts.pricing-preview');
    Route::post('/posts/check-balance', [\App\Http\Controllers\User\PostController::class, 'checkBalance'])->name('posts.check-balance');
    Route::post('/posts/gallery/delete', [\App\Http\Controllers\User\PostController::class, 'deleteGallery'])->name('posts.gallery.delete');
    Route::get('/posts/success/{id}', [\App\Http\Controllers\User\PostController::class, 'success'])->name('posts.success');
    Route::get('/posts/{id}/confirm', [\App\Http\Controllers\User\PostController::class, 'confirm'])->name('posts.confirm');
    Route::get('/posts/{id}/edit', [\App\Http\Controllers\User\PostController::class, 'edit'])->name('posts.edit');
    Route::post('/posts/{id}/publish', [\App\Http\Controllers\User\PostController::class, 'publish'])->name('posts.publish');
    Route::post('/posts/{id}/push', [\App\Http\Controllers\User\PostController::class, 'push'])->name('posts.push');
    Route::put('/posts/{id}', [\App\Http\Controllers\User\PostController::class, 'update'])->name('posts.update');
    Route::post('/posts/{id}', [\App\Http\Controllers\User\PostController::class, 'update']); // Fallback for form POST
    Route::delete('/posts/{id}', [\App\Http\Controllers\User\PostController::class, 'destroy'])->name('posts.destroy');
    
    // Analytics - Thống kê bài đăng
    Route::get('/analytics', [\App\Http\Controllers\User\PostAnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/{id}', [\App\Http\Controllers\User\PostAnalyticsController::class, 'show'])->name('analytics.show');
    Route::get('/analytics/{id}/chart', [\App\Http\Controllers\User\PostAnalyticsController::class, 'getChartData'])->name('analytics.chart');
});

// ============================================================================
// PUBLIC USER ROUTES - Routes công khai không cần đăng nhập
// ============================================================================
// Pricing - Bảng giá tin đăng
Route::get('/user/pricing', [\App\Http\Controllers\User\PricingController::class, 'index'])->name('user.pricing.index');

// Writing Service - Dịch vụ viết tin
Route::get('/user/writing-service', [\App\Http\Controllers\User\WritingServiceController::class, 'index'])->name('user.writing-service.index');

// ============================================================================
// POST TRACKING API ROUTES - API theo dõi tương tác bài đăng
// ============================================================================
Route::prefix('api/tracking')->name('api.tracking.')->group(function () {
    Route::post('/view', [\App\Http\Controllers\Api\PostTrackingController::class, 'trackView'])->name('view');
    Route::post('/phone-reveal', [\App\Http\Controllers\Api\PostTrackingController::class, 'trackPhoneReveal'])->name('phone-reveal');
    Route::post('/zalo-click', [\App\Http\Controllers\Api\PostTrackingController::class, 'trackZaloClick'])->name('zalo-click');
    Route::post('/share', [\App\Http\Controllers\Api\PostTrackingController::class, 'trackShare'])->name('share');
    Route::post('/save', [\App\Http\Controllers\Api\PostTrackingController::class, 'trackSave'])->name('save');
    Route::post('/copy-phone', [\App\Http\Controllers\Api\PostTrackingController::class, 'trackCopyPhone'])->name('copy-phone');
    Route::get('/masked-phone', [\App\Http\Controllers\Api\PostTrackingController::class, 'getMaskedPhone'])->name('masked-phone');
    // Tracking reveal phone/email trong nội dung bài đăng
    Route::post('/content-phone-reveal', [\App\Http\Controllers\Api\PostTrackingController::class, 'trackContentPhoneReveal'])->name('content-phone-reveal');
    Route::post('/content-email-reveal', [\App\Http\Controllers\Api\PostTrackingController::class, 'trackContentEmailReveal'])->name('content-email-reveal');
    
    // Company tracking
    Route::post('/company/view', [\App\Http\Controllers\Api\CompanyTrackingController::class, 'trackView'])->name('company.view');
    Route::post('/company/get-info', [\App\Http\Controllers\Api\CompanyTrackingController::class, 'trackGetInfo'])->name('company.get-info');
    Route::post('/company/click-link', [\App\Http\Controllers\Api\CompanyTrackingController::class, 'trackClickLink'])->name('company.click-link');
    Route::post('/company/phone-reveal', [\App\Http\Controllers\Api\CompanyTrackingController::class, 'trackPhoneReveal'])->name('company.phone-reveal');
    Route::post('/company/email-reveal', [\App\Http\Controllers\Api\CompanyTrackingController::class, 'trackEmailReveal'])->name('company.email-reveal');
    Route::post('/company/copy-info', [\App\Http\Controllers\Api\CompanyTrackingController::class, 'trackCopyInfo'])->name('company.copy-info');
});

// ============================================================================
// PAYMENT IPN ROUTES - Routes IPN từ cổng thanh toán (không cần auth)
// ============================================================================
Route::prefix('api/payment')->name('api.payment.')->group(function () {
    Route::post('/momo/ipn', [\App\Http\Controllers\Api\PaymentIPNController::class, 'momoIPN'])->name('momo.ipn');
    Route::post('/zalopay/callback', [\App\Http\Controllers\Api\PaymentIPNController::class, 'zalopayCallback'])->name('zalopay.callback');
    Route::get('/vnpay/ipn', [\App\Http\Controllers\Api\PaymentIPNController::class, 'vnpayIPN'])->name('vnpay.ipn');
});

// Tài khoản người dùng
Route::middleware('auth')->group(function () {
    Route::prefix('tai-khoan')->group(function () {
        Route::get('/tai-xuong-cua-toi', [AccountController::class, 'orders'])->name('main.account.orders');
    });
});

// ============================================================================
// PAYMENT CALLBACK ROUTES - Routes callback từ cổng thanh toán
// ============================================================================
// VNPay IPN - URL để VNPay gọi lại để xác nhận đơn hàng (khi mạng khách hàng có vấn đề)
Route::post('/vnpay/url_ipn', [VNPayController::class, 'handleIPN'])->name('main.vnpay.ipn');

// Callback xử lý thanh toán
Route::get('/handlePaymentMomo', [ConfirmController::class, 'handlePaymentMomo'])->name('main.handlePaymentMomo');
Route::get('/handlePaymentZalopay', [ConfirmController::class, 'handlePaymentZalopay'])->name('main.handlePaymentZalopay');
Route::get('/handlePaymentVNPay', [ConfirmController::class, 'handlePaymentVNPay'])->name('main.handlePaymentVNPay');
Route::get('/handlePaymentPaypal', [ConfirmController::class, 'handlePaymentPaypal'])->name('main.handlePaymentPaypal');
Route::get('/handlePaymentTwoCheckout', [ConfirmController::class, 'handlePaymentTwoCheckout'])->name('main.handlePaymentTwoCheckout');

// ============================================================================
// CART & CHECKOUT ROUTES - Routes giỏ hàng và thanh toán
// ============================================================================
Route::get('/addToCart', [CartController::class, 'addToCart'])->name('main.addToCart');
Route::get('/updateCart', [CartController::class, 'updateCart'])->name('main.updateCart');
Route::get('/removeProductCart', [CartController::class, 'removeProductCart'])->name('main.removeProductCart');
Route::get('/viewSortCart', [CartController::class, 'viewSortCart'])->name('main.viewSortCart');
Route::get('/loadTotalCart', [CartController::class, 'loadTotalCart'])->name('main.loadTotalCart');

Route::get('/paymentNow', [CheckoutController::class, 'paymentNow'])->name('main.paymentNow');
Route::post('/paymentCart', [CheckoutController::class, 'paymentCart'])->name('main.paymentCart');

// ============================================================================
// ORDER ROUTES - Routes đơn hàng
// ============================================================================
Route::post('/order', [OrderPublic::class, 'create'])->name('main.order');
Route::get('/viewConfirm', [OrderPublic::class, 'viewConfirm'])->name('main.viewConfirm');

// ============================================================================
// AJAX ROUTES - Routes xử lý AJAX
// ============================================================================
Route::get('/setViewMode', [AjaxController::class, 'setViewMode'])->name('main.setViewMode');
Route::get('/buildTocContentMain', [AjaxController::class, 'buildTocContentMain'])->name('main.buildTocContentMain');
Route::get('/loadLoading', [AjaxController::class, 'loadLoading'])->name('ajax.loadLoading');
Route::get('/loadHeaderTop', [AjaxController::class, 'loadHeaderTop'])->name('ajax.loadHeaderTop');
Route::get('/updateCountViews', [AjaxController::class, 'updateCountViews'])->name('ajax.updateCountViews');
Route::get('/loadPostForPage', [PostPublic::class, 'loadPostForPage'])->name('ajax.loadPostForPage');
Route::get('/loadCompanyForPage', [CompanyPublic::class, 'loadCompanyForPage'])->name('ajax.loadCompanyForPage');
Route::get('/registryEmail', [AjaxController::class, 'registryEmail'])->name('ajax.registryEmail');
Route::get('/countCompany', [AjaxController::class, 'countCompany'])->name('ajax.countCompany');
Route::get('/countCompanyTime', [AjaxController::class, 'countCompanyTime'])->name('ajax.countCompanyTime');
Route::get('/setMessageModal', [AjaxController::class, 'setMessageModal'])->name('ajax.setMessageModal');
Route::get('/checkLoginAndSetShow', [AjaxController::class, 'checkLoginAndSetShow'])->name('ajax.checkLoginAndSetShow');
Route::get('/checkLoginForUpgrade', [AjaxController::class, 'checkLoginForUpgrade'])->name('ajax.checkLoginForUpgrade');
Route::get('/loadImageFromGoogleCloud', [AjaxController::class, 'loadImageFromGoogleCloud'])->name('ajax.loadImageFromGoogleCloud');
Route::get('/setSortBy', [AjaxController::class, 'setSortBy'])->name('ajax.setSortBy');
Route::get('/createQRLink', [AjaxController::class, 'createQRLink'])->name('ajax.createQRLink');

// AJAX cho Category
Route::get('/loadInfoCategory', [CategoryPublic::class, 'loadInfoCategory'])->name('main.category.loadInfoCategory');

// AJAX cho Category Blog
Route::get('/showSortBoxInCategoryTag', [CategoryBlogPublic::class, 'showSortBoxInCategoryTag'])->name('main.showSortBoxInCategoryTag');

// ============================================================================
// SEARCH ROUTES - Routes tìm kiếm
// ============================================================================
Route::get('/searchAjax', [SearchController::class, 'searchAjax'])->name('search.searchAjax');

// ============================================================================
// SETTING ROUTES - Routes cài đặt
// ============================================================================
Route::get('/settingCollapsedMenu', [SettingPublic::class, 'settingCollapsedMenu'])->name('main.settingCollapsedMenu');
Route::get('/getStatusCollapse', [SettingPublic::class, 'getStatusCollapse'])->name('main.getStatusCollapse');
Route::get('/settingTimezoneVisitor', [SettingPublic::class, 'settingTimezoneVisitor'])->name('main.settingTimezoneVisitor');

// ============================================================================
// UTILITY ROUTES - Routes tiện ích
// ============================================================================
// Tải hình ảnh khi hoàn tất thanh toán
Route::get('/downloadSource', [GoogledriveController::class, 'downloadSource'])->name('main.downloadSource');

// Kiểm tra onpage website
Route::get('/buildListPostByUrl', [CheckOnpageController::class, 'buildListPostByUrl'])->name('main.checkOnpage.buildListPostByUrl');
Route::get('/crawler', [CheckOnpageController::class, 'crawler'])->name('main.checkOnpage.crawler');

// Xử lý lỗi
Route::get('/error', [\App\Http\Controllers\ErrorController::class, 'handle'])->name('error.handle');

// Route test (có thể xóa trong production)
Route::get('/test123', [HomeController::class, 'test'])->name('main.test');

// ============================================================================
// REDIS TEST ROUTES - Routes test Redis (chỉ dùng trong development)
// ============================================================================
Route::get('/redis-test', function () {
    try {
        Cache::put('redis_test', 'ok', 10);
        return Cache::get('redis_test') === 'ok' ? 'Redis hoạt động' : 'Redis không lưu được';
    } catch (\Exception $e) {
        return 'Lỗi Redis: ' . $e->getMessage();
    }
});

Route::get('/redis-keys', function () {
    try {
        $keys = Redis::connection('default')->keys('*');
        return response()->json($keys);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::get('/redis-info', function () {
    try {
        $info = Redis::connection('default')->info();
        return response()->json($info);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// ============================================================================
// ADMIN ROUTES - Routes quản trị viên (yêu cầu đăng nhập và quyền admin)
// ============================================================================
Route::middleware(['auth', 'role:admin'])->prefix('he-thong')->group(function () {
    
    // ===== CACHE MANAGEMENT - Quản lý cache =====
    Route::prefix('cache')->group(function () {
        Route::get('/clearCacheHtml', [CacheController::class, 'clear'])->name('admin.cache.clearCache');
    });
    
    // ===== AI TOOLS - Công cụ AI =====
    Route::get('/chatGpt', [ChatGptController::class, 'chatGpt'])->name('main.chatGpt');
    Route::get('/improveContent', [ImproveController::class, 'improveContent'])->name('main.improveContent');
    Route::post('/updateNotes', [ImproveTranslateController::class, 'updateNotes'])->name('admin.updateNotes');
    
    // Kiểm tra và dịch trang
    Route::get('/list', [CheckTranslateOfPageController::class, 'list'])->name('admin.checkTranslateOfPage.list');
    Route::post('/checkTranslateOfPage', [CheckTranslateOfPageController::class, 'checkTranslateOfPage'])->name('admin.checkTranslateOfPage.callAI');
    Route::post('/updatePageCheckTranslateOfPage', [CheckTranslateOfPageController::class, 'updatePageCheckTranslateOfPage'])->name('admin.checkTranslateOfPage.updatePageCheckTranslateOfPage');
    Route::post('/reCheckTranslateOfPage', [CheckTranslateOfPageController::class, 'reCheckTranslateOfPage'])->name('admin.checkTranslateOfPage.reCheckTranslateOfPage');
    
    // ===== REDIRECT MANAGEMENT - Quản lý redirect =====
    Route::prefix('redirect')->group(function () {
        Route::get('/list', [RedirectController::class, 'list'])->name('admin.redirect.list');
        Route::get('/create', [RedirectController::class, 'create'])->name('admin.redirect.create');
        Route::get('/delete', [RedirectController::class, 'delete'])->name('admin.redirect.delete');
    });
    
    // ===== PROMPT MANAGEMENT - Quản lý prompt =====
    Route::prefix('prompt')->group(function () {
        Route::get('/list', [PromptController::class, 'list'])->name('admin.prompt.list');
        Route::get('/view', [PromptController::class, 'view'])->name('admin.prompt.view');
        Route::post('/createAndUpdate', [PromptController::class, 'createAndUpdate'])->name('admin.prompt.createAndUpdate');
        Route::get('/loadColumnTable', [PromptController::class, 'loadColumnTable'])->name('admin.prompt.loadColumnTable');
        Route::post('/getPromptTextById', [PromptController::class, 'getPromptTextById'])->name('admin.prompt.getPromptTextById');
        Route::get('/delete', [PromptController::class, 'delete'])->name('admin.prompt.delete');
    });
    
    // ===== API AI MANAGEMENT - Quản lý API AI =====
    Route::prefix('apiai')->group(function () {
        Route::get('/list', [ApiAIController::class, 'list'])->name('admin.apiai.list');
        Route::get('/view', [ApiAIController::class, 'view'])->name('admin.apiai.view');
        Route::get('/changeApiActive', [ApiAIController::class, 'changeApiActive'])->name('admin.apiai.changeApiActive');
    });
    
    // ===== CATEGORY MANAGEMENT - Quản lý danh mục =====
    Route::prefix('category')->group(function () {
        Route::get('/list', [CategoryController::class, 'list'])->name('admin.category.list');
        Route::get('/listLanguageNotExists', [CategoryController::class, 'listLanguageNotExists'])->name('admin.category.listLanguageNotExists');
        Route::get('/view', [CategoryController::class, 'view'])->name('admin.category.view');
        Route::post('/createAndUpdate', [CategoryController::class, 'createAndUpdate'])->name('admin.category.createAndUpdate');
        Route::get('/delete', [CategoryController::class, 'delete'])->name('admin.category.delete');
        Route::get('/removeThumnailsOfCategory', [CategoryController::class, 'removeThumnailsOfCategory'])->name('admin.category.removeThumnailsOfCategory');
        Route::post('/loadFreeWallpaperOfCategory', [CategoryController::class, 'loadFreeWallpaperOfCategory'])->name('admin.category.loadFreeWallpaperOfCategory');
        Route::post('/seachFreeWallpaperOfCategory', [CategoryController::class, 'seachFreeWallpaperOfCategory'])->name('admin.category.seachFreeWallpaperOfCategory');
        Route::post('/chooseFreeWallpaperForCategory', [CategoryController::class, 'chooseFreeWallpaperForCategory'])->name('admin.category.chooseFreeWallpaperForCategory');
    });
    
    // ===== TAG MANAGEMENT - Quản lý tag =====
    Route::prefix('tag')->group(function () {
        Route::get('/list', [TagController::class, 'list'])->name('admin.tag.list');
        Route::get('/listLanguageNotExists', [TagController::class, 'listLanguageNotExists'])->name('admin.tag.listLanguageNotExists');
        Route::get('/view', [TagController::class, 'view'])->name('admin.tag.view');
        Route::post('/createAndUpdate', [TagController::class, 'createAndUpdate'])->name('admin.tag.createAndUpdate');
        Route::get('/delete', [TagController::class, 'delete'])->name('admin.tag.delete');
    });
    
    // ===== PAGE MANAGEMENT - Quản lý trang =====
    Route::prefix('page')->group(function () {
        Route::get('/list', [PageController::class, 'list'])->name('admin.page.list');
        Route::get('/view', [PageController::class, 'view'])->name('admin.page.view');
        Route::post('/createAndUpdate', [PageController::class, 'createAndUpdate'])->name('admin.page.createAndUpdate');
        Route::get('/delete', [PageController::class, 'delete'])->name('admin.page.delete');
    });
    
    // ===== HEADER TOP MANAGEMENT - Quản lý thông báo Header Top =====
    Route::prefix('headerTop')->group(function () {
        Route::get('/list', [HeaderTopController::class, 'list'])->name('admin.headerTop.list');
        Route::get('/view', [HeaderTopController::class, 'view'])->name('admin.headerTop.view');
        Route::post('/createAndUpdate', [HeaderTopController::class, 'createAndUpdate'])->name('admin.headerTop.createAndUpdate');
        Route::get('/delete', [HeaderTopController::class, 'delete'])->name('admin.headerTop.delete');
    });
    
    // ===== SLIDER MANAGEMENT - Quản lý slider trang chủ =====
    Route::prefix('slider')->group(function () {
        Route::get('/list', [SliderController::class, 'list'])->name('admin.slider.list');
        Route::get('/view', [SliderController::class, 'view'])->name('admin.slider.view');
        Route::post('/createAndUpdate', [SliderController::class, 'createAndUpdate'])->name('admin.slider.createAndUpdate');
        Route::get('/delete', [SliderController::class, 'delete'])->name('admin.slider.delete');
        Route::post('/remove', [SliderController::class, 'remove'])->name('admin.slider.remove'); // API remove systemfile image
    });
    
    // ===== EXCHANGE MANAGEMENT - Quản lý trao đổi =====
    Route::prefix('exchange')->group(function () {
        Route::get('/list', [ExchangeController::class, 'list'])->name('admin.exchange.list');
        Route::get('/view', [ExchangeController::class, 'view'])->name('admin.exchange.view');
        Route::post('/createAndUpdate', [ExchangeController::class, 'createAndUpdate'])->name('admin.exchange.createAndUpdate');
        Route::get('/delete', [ExchangeController::class, 'delete'])->name('admin.exchange.delete');
    });
    
    // ===== EXCHANGE TAG MANAGEMENT - Quản lý tag trao đổi =====
    Route::prefix('exchangeTag')->group(function () {
        Route::get('/list', [ExchangeTagController::class, 'list'])->name('admin.exchangeTag.list');
        Route::get('/view', [ExchangeTagController::class, 'view'])->name('admin.exchangeTag.view');
        Route::post('/createAndUpdate', [ExchangeTagController::class, 'createAndUpdate'])->name('admin.exchangeTag.createAndUpdate');
        Route::get('/delete', [ExchangeTagController::class, 'delete'])->name('admin.exchangeTag.delete');
    });
    
    // ===== CATEGORY BLOG MANAGEMENT - Quản lý danh mục blog =====
    Route::prefix('categoryBlog')->group(function () {
        Route::get('/', [CategoryBlogController::class, 'list'])->name('admin.categoryBlog.list');
        Route::post('/createAndUpdate', [CategoryBlogController::class, 'createAndUpdate'])->name('admin.categoryBlog.createAndUpdate');
        Route::get('/view', [CategoryBlogController::class, 'view'])->name('admin.categoryBlog.view');
        Route::get('/delete', [CategoryBlogController::class, 'delete'])->name('admin.categoryBlog.delete');
    });
    
    // ===== BLOG MANAGEMENT - Quản lý blog =====
    Route::prefix('blog')->group(function () {
        Route::get('/', [BlogController::class, 'list'])->name('admin.blog.list');
        Route::get('/view', [BlogController::class, 'view'])->name('admin.blog.view');
        Route::post('/createAndUpdate', [BlogController::class, 'createAndUpdate'])->name('admin.blog.createAndUpdate');
        Route::get('/delete', [BlogController::class, 'delete'])->name('admin.blog.delete');
    });
    
    // ===== CATEGORY PLACE MANAGEMENT - Quản lý danh mục địa điểm =====
    Route::prefix('categoryPlace')->group(function () {
        Route::get('/', [CategoryPlaceController::class, 'list'])->name('admin.categoryPlace.list');
        Route::post('/createAndUpdate', [CategoryPlaceController::class, 'createAndUpdate'])->name('admin.categoryPlace.createAndUpdate');
        Route::get('/view', [CategoryPlaceController::class, 'view'])->name('admin.categoryPlace.view');
        Route::get('/delete', [CategoryPlaceController::class, 'delete'])->name('admin.categoryPlace.delete');
    });
    
    // ===== PLACE MANAGEMENT - Quản lý địa điểm =====
    Route::prefix('place')->group(function () {
        Route::get('/', [PlaceController::class, 'list'])->name('admin.place.list');
        Route::get('/view', [PlaceController::class, 'view'])->name('admin.place.view');
        Route::post('/createAndUpdate', [PlaceController::class, 'createAndUpdate'])->name('admin.place.createAndUpdate');
        Route::get('/delete', [PlaceController::class, 'delete'])->name('admin.place.delete');
    });
    
    // ===== POST MANAGEMENT - Quản lý bài viết =====
    Route::prefix('post')->group(function () {
        Route::get('/', [PostController::class, 'list'])->name('admin.post.list');
        Route::get('/view', [PostController::class, 'view'])->name('admin.post.view');
        Route::post('/createAndUpdate', [PostController::class, 'createAndUpdate'])->name('admin.post.createAndUpdate');
        Route::post('/uploadAttachment', [PostController::class, 'uploadAttachment'])->name('admin.post.uploadAttachment');
        Route::post('/deleteAttachment', [PostController::class, 'deleteAttachment'])->name('admin.post.deleteAttachment');
        Route::get('/delete', [PostController::class, 'delete'])->name('admin.post.delete');
    });
    
    // ===== ADMIN NOTIFICATIONS - Quản lý thông báo admin =====
    Route::prefix('notification')->group(function () {
        Route::get('/list', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'list'])->name('admin.notification.list');
        Route::get('/view', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'view'])->name('admin.notification.view');
        Route::post('/{id}/approve', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'approve'])->name('admin.notification.approve');
        Route::post('/{id}/reject', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'reject'])->name('admin.notification.reject');
        Route::post('/{id}/read', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'markAsRead'])->name('admin.notification.read');
        Route::get('/pending-count', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'getPendingCount'])->name('admin.notification.pending-count');
    });
    
    // ===== POST PACKAGES MANAGEMENT - Quản lý gói bài viết =====
    Route::prefix('post-packages')->group(function () {
        Route::get('/list', [\App\Http\Controllers\Admin\PostPackageController::class, 'list'])->name('admin.post-packages.list');
        Route::get('/create', [\App\Http\Controllers\Admin\PostPackageController::class, 'create'])->name('admin.post-packages.create');
        Route::post('/store', [\App\Http\Controllers\Admin\PostPackageController::class, 'store'])->name('admin.post-packages.store');
        Route::get('/edit/{id}', [\App\Http\Controllers\Admin\PostPackageController::class, 'edit'])->name('admin.post-packages.edit');
        Route::post('/update/{id}', [\App\Http\Controllers\Admin\PostPackageController::class, 'update'])->name('admin.post-packages.update');
        Route::get('/delete/{id}', [\App\Http\Controllers\Admin\PostPackageController::class, 'delete'])->name('admin.post-packages.delete');
    });
    
    // ===== DISCOUNT PROGRAMS MANAGEMENT - Quản lý chương trình giảm giá =====
    Route::prefix('discount-programs')->group(function () {
        Route::get('/list', [\App\Http\Controllers\Admin\DiscountProgramController::class, 'list'])->name('admin.discount-programs.list');
        Route::get('/create', [\App\Http\Controllers\Admin\DiscountProgramController::class, 'create'])->name('admin.discount-programs.create');
        Route::post('/store', [\App\Http\Controllers\Admin\DiscountProgramController::class, 'store'])->name('admin.discount-programs.store');
        Route::get('/view/{id}', [\App\Http\Controllers\Admin\DiscountProgramController::class, 'view'])->name('admin.discount-programs.view');
        Route::post('/update/{id}', [\App\Http\Controllers\Admin\DiscountProgramController::class, 'update'])->name('admin.discount-programs.update');
        Route::get('/delete/{id}', [\App\Http\Controllers\Admin\DiscountProgramController::class, 'delete'])->name('admin.discount-programs.delete');
    });
    
    // ===== DEPOSIT PROMOTIONS MANAGEMENT - Quản lý chương trình khuyến mãi nạp tiền =====
    Route::prefix('deposit-promotions')->group(function () {
        Route::get('/list', [\App\Http\Controllers\Admin\DepositPromotionController::class, 'list'])->name('admin.deposit-promotions.list');
        Route::get('/create', [\App\Http\Controllers\Admin\DepositPromotionController::class, 'create'])->name('admin.deposit-promotions.create');
        Route::post('/store', [\App\Http\Controllers\Admin\DepositPromotionController::class, 'store'])->name('admin.deposit-promotions.store');
        Route::get('/edit/{id}', [\App\Http\Controllers\Admin\DepositPromotionController::class, 'edit'])->name('admin.deposit-promotions.edit');
        Route::post('/update/{id}', [\App\Http\Controllers\Admin\DepositPromotionController::class, 'update'])->name('admin.deposit-promotions.update');
        Route::get('/delete/{id}', [\App\Http\Controllers\Admin\DepositPromotionController::class, 'delete'])->name('admin.deposit-promotions.delete');
        Route::get('/toggle-status/{id}', [\App\Http\Controllers\Admin\DepositPromotionController::class, 'toggleStatus'])->name('admin.deposit-promotions.toggleStatus');
    });
    
    // ===== POST REVIEW MANAGEMENT - Quản lý duyệt bài =====
    Route::prefix('post-review')->group(function () {
        Route::get('/list', [\App\Http\Controllers\Admin\PostReviewController::class, 'list'])->name('admin.post-review.list');
        Route::get('/view', [\App\Http\Controllers\Admin\PostReviewController::class, 'view'])->name('admin.post-review.view');
        Route::post('/approve/{id}', [\App\Http\Controllers\Admin\PostReviewController::class, 'approve'])->name('admin.post-review.approve');
        Route::post('/reject/{id}', [\App\Http\Controllers\Admin\PostReviewController::class, 'reject'])->name('admin.post-review.reject');
        Route::post('/approve-multiple', [\App\Http\Controllers\Admin\PostReviewController::class, 'approveMultiple'])->name('admin.post-review.approve-multiple');
    });
    
    // ===== COMPANY MANAGEMENT - Quản lý công ty =====
    Route::prefix('company')->group(function () {
        Route::get('/', [CompanyController::class, 'list'])->name('admin.company.list');
        Route::get('/view', [CompanyController::class, 'view'])->name('admin.company.view');
        Route::post('/createAndUpdate', [CompanyController::class, 'createAndUpdate'])->name('admin.company.createAndUpdate');
        Route::get('/delete', [CompanyController::class, 'delete'])->name('admin.company.delete');
    });
    
    // ===== GALLERY MANAGEMENT - Quản lý thư viện ảnh =====
    Route::prefix('gallery')->group(function () {
        Route::post('/remove', [GalleryController::class, 'remove'])->name('admin.gallery.remove');
    });
    
    // ===== SOURCE MANAGEMENT - Quản lý nguồn =====
    Route::prefix('source')->group(function () {
        Route::post('/remove', [SourceController::class, 'remove'])->name('admin.source.remove');
    });
    
    // ===== IMAGE MANAGEMENT - Quản lý hình ảnh =====
    Route::prefix('image')->group(function () {
        Route::get('/', [ImageController::class, 'list'])->name('admin.image.list');
        Route::post('/uploadImages', [ImageController::class, 'uploadImages'])->name('admin.image.uploadImages');
        Route::get('/loadImage', [ImageController::class, 'loadImage'])->name('admin.image.loadImage');
        Route::get('/loadModal', [ImageController::class, 'loadModal'])->name('admin.image.loadModal');
        Route::post('/changeImage', [ImageController::class, 'changeImage'])->name('admin.image.changeImage');
        Route::post('/removeImage', [ImageController::class, 'removeImage'])->name('admin.image.removeImage');
    });
    
    // ===== HELPER TOOLS - Công cụ hỗ trợ =====
    Route::prefix('helper')->group(function () {
        Route::get('/convertStrToSlug', [HelperController::class, 'convertStrToSlug'])->name('admin.helper.convertStrToSlug');
        Route::post('/deleteLanguage', [HelperController::class, 'deleteLanguage'])->name('admin.helper.deleteLanguage');
    });
    
    // ===== SETTING MANAGEMENT - Quản lý cài đặt =====
    Route::prefix('setting')->group(function () {
        Route::get('/view', [SettingController::class, 'view'])->name('admin.setting.view');
    });
    
    // ===== TRANSLATE MANAGEMENT - Quản lý dịch thuật =====
    Route::prefix('translate')->group(function () {
        Route::get('/list', [TranslateController::class, 'list'])->name('admin.translate.list');
        Route::get('/delete', [TranslateController::class, 'delete'])->name('admin.translate.delete');
        Route::get('/redirectEdit', [TranslateController::class, 'redirectEdit'])->name('admin.translate.redirectEdit');
        Route::post('/reRequestTranslate', [TranslateController::class, 'reRequestTranslate'])->name('admin.translate.reRequestTranslate');
        Route::post('/createJobTranslateContentAjax', [TranslateController::class, 'createJobTranslateContentAjax'])->name('admin.translate.createJobTranslateContentAjax');
        Route::post('/createMultiJobTranslateContent', [TranslateController::class, 'createMultiJobTranslateContent'])->name('admin.translate.createMultiJobTranslateContent');
        Route::post('/createJobTranslateAndCreatePageAjax', [TranslateController::class, 'createJobTranslateAndCreatePageAjax'])->name('admin.translate.createJobTranslateAndCreatePageAjax');
        Route::post('/autoTranslateMissing', [TranslateController::class, 'autoTranslateMissing'])->name('admin.translate.autoTranslateMissing');
        Route::post('/createJobWriteContent', [TranslateController::class, 'createJobWriteContent'])->name('admin.translate.createJobWriteContent');
    });
    
    // ===== WORKFLOW MANAGEMENT - Quản lý workflow tự động =====
    Route::prefix('workflows')->group(function () {
        Route::get('/list', [WorkflowController::class, 'list'])->name('admin.workflows.list');
        Route::get('/view', [WorkflowController::class, 'view'])->name('admin.workflows.view');
        Route::get('/create', [WorkflowController::class, 'create'])->name('admin.workflows.create');
        Route::post('/store', [WorkflowController::class, 'store'])->name('admin.workflows.store');
        Route::post('/update', [WorkflowController::class, 'update'])->name('admin.workflows.update');
        Route::post('/delete', [WorkflowController::class, 'delete'])->name('admin.workflows.delete');
        Route::post('/run', [WorkflowController::class, 'run'])->name('admin.workflows.run');
    });
    
    // ===== SOCIAL MEDIA ACCOUNTS - Quản lý tài khoản social media =====
    Route::prefix('social-media-accounts')->group(function () {
        Route::get('/list', [SocialMediaAccountController::class, 'list'])->name('admin.social-media-accounts.list');
        Route::get('/view', [SocialMediaAccountController::class, 'view'])->name('admin.social-media-accounts.view');
        Route::get('/create', [SocialMediaAccountController::class, 'create'])->name('admin.social-media-accounts.create');
        Route::post('/store', [SocialMediaAccountController::class, 'store'])->name('admin.social-media-accounts.store');
        Route::post('/update', [SocialMediaAccountController::class, 'update'])->name('admin.social-media-accounts.update');
        Route::post('/delete', [SocialMediaAccountController::class, 'delete'])->name('admin.social-media-accounts.delete');
        Route::post('/test-connection', [SocialMediaAccountController::class, 'testConnection'])->name('admin.social-media-accounts.test-connection');
    });
    
    // ===== BLOG REWRITE WORKFLOWS - Quản lý workflow rewrite blog và đăng social =====
    Route::prefix('blog-rewrite-workflows')->group(function () {
        Route::get('/list', [BlogRewriteWorkflowController::class, 'list'])->name('admin.blog-rewrite-workflows.list');
        Route::get('/view', [BlogRewriteWorkflowController::class, 'view'])->name('admin.blog-rewrite-workflows.view');
        Route::get('/create', [BlogRewriteWorkflowController::class, 'create'])->name('admin.blog-rewrite-workflows.create');
        Route::post('/store', [BlogRewriteWorkflowController::class, 'store'])->name('admin.blog-rewrite-workflows.store');
        Route::post('/update', [BlogRewriteWorkflowController::class, 'update'])->name('admin.blog-rewrite-workflows.update');
        Route::post('/delete', [BlogRewriteWorkflowController::class, 'delete'])->name('admin.blog-rewrite-workflows.delete');
        Route::post('/run', [BlogRewriteWorkflowController::class, 'run'])->name('admin.blog-rewrite-workflows.run');
    });
    
    // ===== SOCIAL MEDIA POSTS - Quản lý posts đã đăng lên social media =====
    Route::prefix('social-media-posts')->group(function () {
        Route::get('/list', [SocialMediaPostController::class, 'list'])->name('admin.social-media-posts.list');
        Route::get('/view', [SocialMediaPostController::class, 'view'])->name('admin.social-media-posts.view');
    });
});

// ============================================================================
// PUBLIC PAGE ROUTES - Routes trang công khai (đặt cuối cùng)
// ============================================================================

// Trang chủ - Hỗ trợ đa ngôn ngữ
$validLanguages = ['']; // Ngôn ngữ mặc định
foreach (config('language') as $key => $value) {
    $validLanguages[] = $key;
}
Route::get('/{language?}', [HomeController::class, 'home'])
    ->where('language', implode('|', $validLanguages))
    ->name('main.home');

// Trang giỏ hàng
$validCarts = config('main_'.env('APP_NAME').'.url_cart_page');
if (!empty($validCarts)) {
    Route::get('/{slugCart}', [CartController::class, 'index'])
        ->where('slugCart', implode('|', $validCarts))
        ->name('main.cart');
}

// Trang xác nhận
$validSlugs = config('main_'.env('APP_NAME').'.url_confirm_page');
if (!empty($validSlugs)) {
    Route::get('/{slug}', [ConfirmController::class, 'confirm'])
        ->where('slug', implode('|', $validSlugs))
        ->name('main.confirm');
}

// ============================================================================
// CATCH-ALL ROUTING - Route bắt tất cả các URL còn lại (đặt cuối cùng)
// ============================================================================
Route::middleware(['checkRedirect'])->group(function () {
    Route::get("/{slug}/{slug2?}/{slug3?}/{slug4?}/{slug5?}/{slug6?}/{slug7?}/{slug8?}/{slug9?}/{slug10?}", [RoutingController::class, 'routing'])
        ->name('routing');
});
