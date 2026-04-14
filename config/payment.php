<?php 

return [
    /*
    |--------------------------------------------------------------------------
    | MoMo Payment Gateway
    |--------------------------------------------------------------------------
    */
    'momo' => [
        'action' => 'Thanh toán qua MoMo',
        'partner_name' => env('MOMO_PARTNER_NAME', config('app.name')),
        'store_id' => env('MOMO_STORE_ID', config('app.name')),
        
        // Production
        'endpoint_create' => env('MOMO_ENDPOINT', 'https://payment.momo.vn/v2/gateway/api/create'),
        'partner_code' => env('MOMO_PARTNER_CODE', 'MOMOLNCV20230412'),
        'access_key' => env('MOMO_ACCESS_KEY', 'CnX75vqGxFVp0u9o'),
        'secret_key' => env('MOMO_SECRET_KEY', 'eZzLBvX0RZHhzmlAO1VCU0nmB5JBSAvw'),
        
        // Sandbox (uncomment to use)
        // 'endpoint_create' => 'https://test-payment.momo.vn/v2/gateway/api/create',
        // 'partner_code' => 'MOMOLNCV20230412_TEST',
        // 'access_key' => 'p05z68oqDjIh0rF3',
        // 'secret_key' => 'd2KCebzFK9DPONFVDiAJMAgeY88B7if9',
        
        'payment_success_code' => [0, 9000],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | ZaloPay Payment Gateway
    |--------------------------------------------------------------------------
    */
    'zalopay' => [
        // Production
        'endpoint' => env('ZALOPAY_ENDPOINT', 'https://openapi.zalopay.vn/v2/create'),
        'app_id' => env('ZALOPAY_APP_ID', '2669'),
        'app_user' => env('ZALOPAY_APP_USER', 'user123'),
        'key_1' => env('ZALOPAY_KEY_1', '51mCWr1bU8sg6IThT31DcQCiyHaNMbgw'),
        'key_2' => env('ZALOPAY_KEY_2', 'ql3W79bv0GThJ4djl8JynroiVkdvbpy6'),
        
        // Sandbox (uncomment to use)
        // 'endpoint' => 'https://sb-openapi.zalopay.vn/v2/create',
        // 'key_1' => 'gi1wPy9qc2NA5QakzbDjA1OShlXPiAfG',
        // 'key_2' => '4HZweYiFVY0RQwUTcHozGlTNZy1WyblB',
        
        'api' => [
            'getbanklist' => 'https://gateway.zalopay.vn/api/getlistmerchantbanks',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | VNPay Payment Gateway
    |--------------------------------------------------------------------------
    */
    'vnpay' => [
        'enabled' => env('VNPAY_ENABLED', false),
        
        // Production
        'url' => env('VNPAY_URL', 'https://pay.vnpay.vn/vpcpay.html'),
        'tmn_code' => env('VNPAY_TMN_CODE', ''),
        'hash_secret' => env('VNPAY_HASH_SECRET', ''),
        
        // Sandbox
        // 'url' => 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html',
        // 'tmn_code' => 'HITOURW1',
        // 'hash_secret' => 'UVI7LAJKBKYZME0LQZIU262XD86WKUCG',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Bank Transfer Configuration
    |--------------------------------------------------------------------------
    */
    'bank' => [
        'enabled' => env('BANK_TRANSFER_ENABLED', true),
        'bank_name' => env('BANK_NAME', 'Vietcombank'),
        'bank_code' => env('BANK_CODE', 'VCB'), // For VietQR
        'account_number' => env('BANK_ACCOUNT_NUMBER', ''),
        'account_name' => env('BANK_ACCOUNT_NAME', config('app.name')),
        'branch' => env('BANK_BRANCH', 'Chi nhánh Hà Nội'),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | PayPal Configuration (International)
    |--------------------------------------------------------------------------
    */
    'paypal' => [
        'enabled' => env('PAYPAL_ENABLED', false),
        'mode' => env('PAYPAL_MODE', 'sandbox'), // sandbox or live
        'client_id' => env('PAYPAL_CLIENT_ID', ''),
        'client_secret' => env('PAYPAL_CLIENT_SECRET', ''),
    ],
];
