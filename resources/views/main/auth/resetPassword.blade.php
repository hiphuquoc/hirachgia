@extends('layouts.main')

@push('cssFirstView')
    @if(config('app.env')=='local')
        @vite('resources/sources/main/reset-password-first-view.scss')
    @else
        @php
            $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFile = $manifest['resources/sources/main/reset-password-first-view.scss']['file'] ?? null;
        @endphp
        @if($cssFile)
        <style type="text/css">
            {!! file_get_contents(asset('build/' . $cssFile)) !!}
        </style>
        @endif
    @endif
@endpush

@section('content')
<div class="resetPasswordPage">
    <div class="resetPasswordPage_container">
        <div class="resetPasswordPage_card">
            <div class="resetPasswordPage_header">
                <div class="resetPasswordPage_header_icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
                <h1 class="resetPasswordPage_title">Đặt lại mật khẩu</h1>
                <p class="resetPasswordPage_subtitle">Nhập mật khẩu mới cho tài khoản của bạn</p>
            </div>

            <div id="resetPasswordError" class="resetPasswordPage_error" style="display: none;">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm-1.72 6.97a.75.75 0 10-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 101.06 1.06L12 13.06l1.72 1.72a.75.75 0 101.06-1.06L13.06 12l1.72-1.72a.75.75 0 10-1.06-1.06L12 10.94l-1.72-1.72z" clip-rule="evenodd"/>
                </svg>
                <span id="resetPasswordErrorText"></span>
            </div>

            <div id="resetPasswordSuccess" class="resetPasswordPage_success" style="display: none;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Đặt lại mật khẩu thành công! Đang chuyển hướng...</span>
            </div>

            <form id="formResetPassword" class="resetPasswordPage_form" method="POST" action="{{ route('admin.resetPassword') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                
                <!-- Email Field -->
                <div class="resetPasswordPage_field">
                    <label for="resetEmail" class="resetPasswordPage_label">
                        Email
                        <span class="resetPasswordPage_label_required">*</span>
                    </label>
                    <div class="resetPasswordPage_inputWrapper">
                        <svg class="resetPasswordPage_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        <input 
                            type="email" 
                            id="resetEmail" 
                            name="email" 
                            class="resetPasswordPage_input" 
                            placeholder="Nhập email của bạn"
                            value="{{ $email }}"
                            required
                            autocomplete="email"
                            readonly
                        />
                    </div>
                    <div class="resetPasswordPage_fieldError" id="resetEmailError" style="display: none;"></div>
                </div>

                <!-- New Password Field -->
                <div class="resetPasswordPage_field">
                    <label for="resetPassword" class="resetPasswordPage_label">
                        Mật khẩu mới
                        <span class="resetPasswordPage_label_required">*</span>
                    </label>
                    <div class="resetPasswordPage_inputWrapper">
                        <svg class="resetPasswordPage_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                        <input 
                            type="password" 
                            id="resetPassword" 
                            name="password" 
                            class="resetPasswordPage_input" 
                            placeholder="Nhập mật khẩu mới (tối thiểu 6 ký tự)"
                            required
                            minlength="6"
                            autocomplete="new-password"
                        />
                    </div>
                    <div class="resetPasswordPage_fieldError" id="resetPasswordError" style="display: none;"></div>
                </div>

                <!-- Confirm Password Field -->
                <div class="resetPasswordPage_field">
                    <label for="resetPasswordConfirmation" class="resetPasswordPage_label">
                        Xác nhận mật khẩu mới
                        <span class="resetPasswordPage_label_required">*</span>
                    </label>
                    <div class="resetPasswordPage_inputWrapper">
                        <svg class="resetPasswordPage_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                        <input 
                            type="password" 
                            id="resetPasswordConfirmation" 
                            name="password_confirmation" 
                            class="resetPasswordPage_input" 
                            placeholder="Nhập lại mật khẩu mới"
                            required
                            minlength="6"
                            autocomplete="new-password"
                        />
                    </div>
                    <div class="resetPasswordPage_fieldError" id="resetPasswordConfirmationError" style="display: none;"></div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="resetPasswordPage_submit" id="resetPasswordSubmitBtn">
                    <span class="resetPasswordPage_submit_text">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                        </svg>
                        Đặt lại mật khẩu
                    </span>
                    <span class="resetPasswordPage_submit_loading" style="display: none;">
                        <svg class="resetPasswordPage_spinner" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
                            <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/>
                        </svg>
                        Đang xử lý...
                    </span>
                </button>
            </form>

            <div class="resetPasswordPage_footer">
                <p class="resetPasswordPage_footer_text">
                    Nhớ mật khẩu? <a href="{{ route('admin.loginForm') }}" class="resetPasswordPage_footer_link">Đăng nhập ngay</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    
    const form = document.getElementById('formResetPassword');
    if (!form) return;
    
    const passwordInput = document.getElementById('resetPassword');
    const passwordConfirmationInput = document.getElementById('resetPasswordConfirmation');
    const submitBtn = document.getElementById('resetPasswordSubmitBtn');
    const errorContainer = document.getElementById('resetPasswordError');
    const errorText = document.getElementById('resetPasswordErrorText');
    const successContainer = document.getElementById('resetPasswordSuccess');
    
    function showError(message) {
        errorText.textContent = message;
        errorContainer.style.display = 'flex';
        successContainer.style.display = 'none';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function hideError() {
        errorContainer.style.display = 'none';
    }
    
    function showFieldError(fieldId, message) {
        const errorEl = document.getElementById(fieldId + 'Error');
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.style.display = 'block';
        }
    }
    
    function hideFieldError(fieldId) {
        const errorEl = document.getElementById(fieldId + 'Error');
        if (errorEl) {
            errorEl.style.display = 'none';
        }
    }
    
    // Real-time validation
    passwordInput.addEventListener('input', function() {
        if (this.value.length > 0 && this.value.length < 6) {
            showFieldError('resetPassword', 'Mật khẩu phải có ít nhất 6 ký tự');
        } else {
            hideFieldError('resetPassword');
        }
        
        // Check password confirmation match
        if (passwordConfirmationInput.value.length > 0) {
            if (this.value !== passwordConfirmationInput.value) {
                showFieldError('resetPasswordConfirmation', 'Mật khẩu xác nhận không khớp');
            } else {
                hideFieldError('resetPasswordConfirmation');
            }
        }
    });
    
    passwordConfirmationInput.addEventListener('input', function() {
        if (this.value !== passwordInput.value) {
            showFieldError('resetPasswordConfirmation', 'Mật khẩu xác nhận không khớp');
        } else {
            hideFieldError('resetPasswordConfirmation');
        }
    });
    
    // Form submission
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        hideError();
        hideFieldError('resetPassword');
        hideFieldError('resetPasswordConfirmation');
        
        // Validate
        if (passwordInput.value.length < 6) {
            showError('Mật khẩu phải có ít nhất 6 ký tự');
            showFieldError('resetPassword', 'Mật khẩu phải có ít nhất 6 ký tự');
            return;
        }
        
        if (passwordInput.value !== passwordConfirmationInput.value) {
            showError('Mật khẩu xác nhận không khớp');
            showFieldError('resetPasswordConfirmation', 'Mật khẩu xác nhận không khớp');
            return;
        }
        
        // Disable submit button and show loading
        submitBtn.disabled = true;
        submitBtn.querySelector('.resetPasswordPage_submit_text').style.display = 'none';
        submitBtn.querySelector('.resetPasswordPage_submit_loading').style.display = 'flex';
        
        const formData = new FormData(form);
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            });
            
            const data = await response.json();
            
            if (data.success) {
                successContainer.style.display = 'flex';
                form.style.display = 'none';
                
                setTimeout(() => {
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        window.location.href = '{{ route("admin.loginForm") }}';
                    }
                }, 2000);
            } else {
                showError(data.message || 'Có lỗi xảy ra khi đặt lại mật khẩu');
                
                if (data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        const fieldName = field.replace('_', '');
                        showFieldError('reset' + fieldName.charAt(0).toUpperCase() + fieldName.slice(1), data.errors[field][0]);
                    });
                }
                
                submitBtn.disabled = false;
                submitBtn.querySelector('.resetPasswordPage_submit_text').style.display = 'flex';
                submitBtn.querySelector('.resetPasswordPage_submit_loading').style.display = 'none';
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Có lỗi xảy ra. Vui lòng thử lại sau.');
            submitBtn.disabled = false;
            submitBtn.querySelector('.resetPasswordPage_submit_text').style.display = 'flex';
            submitBtn.querySelector('.resetPasswordPage_submit_loading').style.display = 'none';
        }
    });
})();
</script>
@endsection

