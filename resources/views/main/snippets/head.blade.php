<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<script>(function(){var mq=window.matchMedia('(hover: none), (pointer: coarse)');if(mq.matches)document.documentElement.classList.add('no-hover');else document.documentElement.classList.remove('no-hover');mq.addEventListener('change',function(){if(mq.matches)document.documentElement.classList.add('no-hover');else document.documentElement.classList.remove('no-hover');});})();</script>
<style>html.no-hover *:hover{transform:none!important;box-shadow:none!important}</style>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta http-equiv="Cross-Origin-Opener-Policy" content="same-origin-allow-popups">
@if(Route::is('main.confirm') || Route::is('user.*'))
    <meta name="robots" content="noindex,nofollow">
@else
    @if(!empty($index)&&$index=='no')
        <meta name="robots" content="noindex,nofollow">
    @else 
        <meta name="robots" content="index,follow">
    @endif
@endif
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="fragment" content="!" />
@if(!empty($language))
    <meta name="language" content="{{ $language }}" />
@endif
<!-- Dmca -->
<meta name='dmca-site-verification' content='{{ config('app.dmca_validate') }}' />
{{-- <!-- Tối ưu hóa việc tải ảnh từ Google Cloud Storage -->
<link rel="preconnect" href="https://cdn.wallsora.com" crossorigin>
<link rel="dns-prefetch" href="https://cdn.wallsora.com"> --}}
<!-- Favicon -->
<link rel="shortcut icon" href="https://hoptackinhdoanh.storage.googleapis.com/storage/images/favicon-hoptackinhdoanh.webp" type="image/x-icon" />
<!-- Global Error Handler - Phải đặt sớm nhất để bắt tất cả lỗi, KHÔNG defer -->
<script>
    // Global error handler để bắt các uncaught promise rejections
    // Phải đặt sớm nhất, trước tất cả các script khác, KHÔNG defer
    // Chạy ngay lập tức khi script được parse
    (function() {
        'use strict';
        
        // Bắt unhandled promise rejections - Đặt sớm nhất có thể
        if (typeof window !== 'undefined') {
            window.addEventListener('unhandledrejection', function(event) {
                try {
                    // Bỏ qua lỗi từ onboarding.js (Google Tag Manager, extensions, etc.)
                    if (event && event.reason !== undefined) {
                        const reason = event.reason;
                        
                        // Chuyển đổi reason thành string để kiểm tra
                        let reasonString = '';
                        let reasonStack = '';
                        let reasonMessage = '';
                        
                        try {
                            reasonString = String(reason);
                            if (reason && reason.stack) {
                                reasonStack = String(reason.stack);
                            }
                            if (reason && reason.message) {
                                reasonMessage = String(reason.message);
                            }
                            if (reason && typeof reason.toString === 'function') {
                                reasonString = reason.toString();
                            }
                        } catch (e) {
                            // Nếu không convert được, bỏ qua
                        }
                        
                        // Kiểm tra nếu lỗi đến từ onboarding.js hoặc các service bên thứ ba
                        const isOnboardingError = (
                            reasonString.indexOf('onboarding') !== -1 ||
                            reasonStack.indexOf('onboarding.js') !== -1 ||
                            reasonMessage.indexOf('onboarding') !== -1 ||
                            reasonString.indexOf('gads-scrapper') !== -1 ||
                            reasonStack.indexOf('gads-scrapper.js') !== -1 ||
                            reasonStack.indexOf('onboarding') !== -1
                        );
                        
                        if (isOnboardingError) {
                            // Ngăn lỗi hiển thị trong console
                            event.preventDefault();
                            event.stopPropagation();
                            return false;
                        }
                    }
                } catch (e) {
                    // Nếu có lỗi trong error handler, bỏ qua
                }
            }, true); // Use capture phase để bắt sớm nhất
            
            // Bắt các JavaScript errors khác từ onboarding.js
            window.addEventListener('error', function(event) {
                try {
                    if (event && event.filename) {
                        const filename = String(event.filename);
                        if (filename.indexOf('onboarding.js') !== -1 || 
                            filename.indexOf('gads-scrapper.js') !== -1) {
                            event.preventDefault();
                            event.stopPropagation();
                            return false;
                        }
                    }
                } catch (e) {
                    // Bỏ qua
                }
            }, true); // Use capture phase
        }
    })();
</script>
<!-- view mode -->
<script src="{{ asset('js/viewMode.js') }}" async></script>

<!-- CSS Khung nhìn đầu tiên - Inline Css -->
@stack('cssFirstView')
<!-- Css tải sau -->
@stack('headCustom')
@if(config('app.env')=='local')
    <!-- tải font nếu dev -->
    <style type="text/css">
        /* @font-face {
            font-family: 'Segoe-UI';
            font-style: normal;
            font-weight: 500;
            src: url('/fonts/SegoeUI.ttf');
            font-display: swap;
        }

        @font-face {
            font-family: 'Segoe-UI Semi';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url('/fonts/SegoeUI-SemiBold.ttf');
        }

        @font-face {
            font-family: 'Segoe-UI Bold';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url('/fonts/SegoeUI-Bold.ttf');
        } */

        @font-face {
            font-family: 'SVN-Gilroy';
            font-style: normal;
            font-display: swap;
            font-weight: 500;
            src: url('/fonts/svn-gilroy_medium.ttf');
        }

        @font-face {
            font-family: 'SVN-Gilroy Med';
            font-style: normal;
            font-display: swap;
            font-weight: 700;
            src: url('/fonts/svn-gilroy_med.ttf');
        }

        @font-face {
            font-family: 'SVN-Gilroy Semi';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url('/fonts/svn-gilroy_semibold.ttf');
        }

        @font-face {
            font-family: 'SVN-Gilroy Bold';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url('/fonts/svn-gilroy_semibold.ttf');
        }
        /* @font-face {
        font-family: 'MT';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: url('/fonts/mt-regular.otf'); */
    /* } */
    </style>
@endif
{{-- @include('main.snippets.fonts') --}}

<!-- START:: ===== GOOGLE FONTS -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lexend:wght@100..900&display=swap" rel="stylesheet">
<!-- END:: ===== GOOGLE FONTS -->
