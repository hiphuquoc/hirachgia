<?php

namespace App\Http\Middleware;
use Symfony\Component\HttpFoundation\Cookie;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Google OAuth callback (uses its own g_csrf_token)
        'auth/google/callback',
        
        // Payment IPN callbacks (verified by signature)
        'api/payment/momo/ipn',
        'api/payment/zalopay/callback',
        'api/payment/vnpay/ipn',
        
        // VNPay IPN (legacy route)
        'vnpay/url_ipn',
    ];
}
