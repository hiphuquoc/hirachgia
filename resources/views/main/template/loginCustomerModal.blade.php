<div id="modalLoginFormCustomerBox" class="modernLoginModal">
    <!-- Modal Backdrop -->
    <div class="modernLoginModal_backdrop" onclick="toggleModalCustomerLoginForm('modalLoginFormCustomerBox');"></div>
    
    <!-- Modal Content -->
    <div class="modernLoginModal_dialog">
        <div class="modernLoginModal_content">
            <!-- Close Button -->
            <button type="button" class="modernLoginModal_close" onclick="toggleModalCustomerLoginForm('modalLoginFormCustomerBox');" aria-label="Đóng">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
            
            <!-- Left Side - Branding -->
            <div class="modernLoginModal_left">
                <div class="modernLoginModal_left_content">
                    <div class="modernLoginModal_left_logo">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                        </svg>
        </div>
                    <h2 class="modernLoginModal_left_title">Chào mừng trở lại!</h2>
                    <p class="modernLoginModal_left_desc">Đăng nhập để tiếp tục sử dụng các dịch vụ của chúng tôi</p>
                </div>
            </div>
            
            <!-- Right Side - Form -->
            <div class="modernLoginModal_right">
                <div class="modernLoginModal_right_content">
            @php
                        $loginByLanguage = config('data_language_1.'.$language.'.login') ?? 'Đăng nhập';
            @endphp
                    
                    <!-- Tabs: Login/Register/Forgot Password -->
                    <div class="modernLoginModal_tabs">
                        <button type="button" class="modernLoginModal_tab modernLoginModal_tab--active" data-tab="login" onclick="switchAuthTab('login')">
                            <span>Đăng nhập</span>
                        </button>
                        <button type="button" class="modernLoginModal_tab" data-tab="register" onclick="switchAuthTab('register')">
                            <span>Đăng ký</span>
                        </button>
                        <button type="button" class="modernLoginModal_tab" data-tab="forgot" onclick="switchAuthTab('forgot')" style="display: none;">
                            <span>Quên mật khẩu</span>
                        </button>
                    </div>
                    
                    <div class="modernLoginModal_header">
                        <h3 class="modernLoginModal_title" id="authTitle">Đăng nhập</h3>
                        <p class="modernLoginModal_subtitle" id="authSubtitle">Nhập thông tin đăng nhập của bạn</p>
                </div>
                    
                    <!-- Error Message -->
                    <div id="modernLoginError" class="modernLoginModal_error" style="display: none;">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm-1.72 6.97a.75.75 0 10-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 101.06 1.06L12 13.06l1.72 1.72a.75.75 0 101.06-1.06L13.06 12l1.72-1.72a.75.75 0 10-1.06-1.06L12 10.94l-1.72-1.72z" clip-rule="evenodd"/>
                        </svg>
                        <span id="modernLoginErrorText"></span>
                                </div>
                    
                    <!-- Login Form -->
                    <form id="formLogin" class="modernLoginForm modernLoginForm--active" method="POST" action="{{ route('admin.loginCustomer') }}">
                        @csrf
                        
                        <!-- Email Field -->
                        <div class="modernLoginForm_field">
                            <label for="loginEmail" class="modernLoginForm_label">
                                {{ config('data_language_1.'.$language.'.login_email') ?? 'Email' }}
                                <span class="modernLoginForm_label_required">*</span>
                            </label>
                            <div class="modernLoginForm_inputWrapper">
                                <svg class="modernLoginForm_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                </svg>
                                <input 
                                    type="email" 
                                    id="loginEmail" 
                                    name="email" 
                                    class="modernLoginForm_input" 
                                    placeholder="Nhập email của bạn"
                                    autocomplete="email"
                                    required
                                    autofocus
                                />
                            </div>
                            <div class="modernLoginForm_error" id="emailError" style="display: none;"></div>
                                </div>
                        
                        <!-- Password Field -->
                        <div class="modernLoginForm_field">
                            <div class="modernLoginForm_labelRow" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                <label for="loginPassword" class="modernLoginForm_label">
                                    {{ config('data_language_1.'.$language.'.password') ?? 'Mật khẩu' }}
                                    <span class="modernLoginForm_label_required">*</span>
                                </label>
                                <a href="#" class="modernLoginForm_forgotLink" onclick="event.preventDefault(); switchAuthTab('forgot');" style="font-size: 0.875rem; color: #10b981; text-decoration: none; font-weight: 500; transition: color 0.2s;">
                                    Quên mật khẩu?
                                </a>
                                </div>
                            <div class="modernLoginForm_inputWrapper">
                                <svg class="modernLoginForm_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                                <input 
                                    type="password" 
                                    id="loginPassword" 
                                    name="password" 
                                    class="modernLoginForm_input" 
                                    placeholder="Nhập mật khẩu"
                                    autocomplete="current-password"
                                    required
                                />
                                <button 
                                    type="button" 
                                    class="modernLoginForm_passwordToggle" 
                                    onclick="togglePasswordVisibility('loginPassword', this)"
                                    aria-label="Hiển thị mật khẩu"
                                >
                                    <svg class="modernLoginForm_passwordToggle_icon modernLoginForm_passwordToggle_icon--hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="modernLoginForm_passwordToggle_icon modernLoginForm_passwordToggle_icon--show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                                        <path d="M1 1l22 22"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="modernLoginForm_error" id="passwordError" style="display: none;"></div>
                        </div>
                        
                        <!-- Remember Me -->
                        <div class="modernLoginForm_field modernLoginForm_field--checkbox">
                            <label class="modernLoginForm_checkbox">
                                <input type="checkbox" name="remember" id="remember" value="1" checked>
                                <span class="modernLoginForm_checkbox_label">
                                    {{ config('data_language_1.'.$language.'.remember_me') ?? 'Ghi nhớ đăng nhập' }}
                                </span>
                            </label>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="modernLoginForm_submit" id="loginSubmitBtn">
                            <span class="modernLoginForm_submit_text">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                                </svg>
                                {{ $loginByLanguage }}
                            </span>
                            <span class="modernLoginForm_submit_loading" style="display: none;">
                                <svg class="modernLoginForm_spinner" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
                                    <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/>
                                </svg>
                                <span>Đang đăng nhập...</span>
                            </span>
                        </button>
                    </form>
                    
                    <!-- Social Login Divider -->
                    <div class="modernLoginModal_divider">
                        <span>{{ config('data_language_1.'.$language.'.or_login_with') ?? 'Hoặc đăng nhập bằng' }}</span>
                                </div>
                    
                    <!-- Social Login -->
                    <div class="modernLoginModal_social">
                        <!-- Google Login -->
                        <div class="modernLoginModal_social_item modernLoginModal_social_item--google">
                                        @php
                                            // Try to get Google Client ID from multiple sources
                                            $googleClientId = config('app.google_client_id');
                                            if (empty($googleClientId)) {
                                                $googleClientId = config('services.google.client_id');
                                            }
                                        @endphp
                                        @if(empty($googleClientId))
                                            <div style="padding: 1rem; background: #fee; color: #c33; border-radius: 8px; margin-bottom: 1rem;">
                                                <strong>Lỗi cấu hình:</strong> Google Client ID chưa được cấu hình. 
                                                <br>Vui lòng thêm vào file .env một trong các biến sau:
                                                <br>- <code>GOOGLE_CLIENT_ID=your-client-id</code>
                                                <br>- <code>GOOGLE_DRIVE_CLIENT_ID=your-client-id</code>
                                            </div>
                                        @else
                                        <div id="g_id_onload" 
                                            data-_token="{{ csrf_token() }}" 
                                            data-client_id="{{ $googleClientId }}" 
                                            data-context="signin"
                                            data-ux_mode="popup"
                                            data-callback="handleGoogleSignIn"
                                            data-auto_prompt="false"
                                            data-auto_select="true"
                                            data-itp_support="true">
                                        </div>
                                        @endif
                            <div class="g_id_signin modernLoginModal_social_googleWrapper"
                                            data-type="standard"
                                            data-shape="rectangular"
                                data-theme="outline"
                                            data-text="signin_with"
                                            data-size="large"
                                            data-logo_alignment="left">
                                        </div>
                            <!-- Custom Google Button Wrapper - đặt phía trên iframe -->
                            <button type="button" class="modernLoginModal_social_button modernLoginModal_social_button--google" id="googleLoginButtonWrapper">
                                <svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                                </svg>
                                <span>Đăng nhập với Google</span>
                            </button>
                                    </div>
                        
                        <!-- Facebook Login -->
                        <div class="modernLoginModal_social_item">
                            <a href="{{ route('main.facebook.redirect') }}" 
                               class="modernLoginModal_social_button modernLoginModal_social_button--facebook"
                               title="Đăng nhập bằng Facebook">
                                <svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                <span>Đăng nhập với Facebook</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Register Form -->
                    <form id="formRegister" class="modernLoginForm" method="POST" action="{{ route('admin.registerCustomer') }}" style="display: none;">
                        @csrf
                        
                        <!-- Name Field -->
                        <div class="modernLoginForm_field">
                            <label for="registerName" class="modernLoginForm_label">
                                Họ và tên
                                <span class="modernLoginForm_label_required">*</span>
                            </label>
                            <div class="modernLoginForm_inputWrapper">
                                <svg class="modernLoginForm_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                                <input 
                                    type="text" 
                                    id="registerName" 
                                    name="name" 
                                    class="modernLoginForm_input" 
                                    placeholder="Nhập họ và tên của bạn"
                                    autocomplete="name"
                                    required
                                    minlength="2"
                                />
                            </div>
                            <div class="modernLoginForm_error" id="registerNameError" style="display: none;"></div>
                        </div>
                        
                        <!-- Email Field -->
                        <div class="modernLoginForm_field">
                            <label for="registerEmail" class="modernLoginForm_label">
                                Email
                                <span class="modernLoginForm_label_required">*</span>
                            </label>
                            <div class="modernLoginForm_inputWrapper">
                                <svg class="modernLoginForm_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                </svg>
                                <input 
                                    type="email" 
                                    id="registerEmail" 
                                    name="email" 
                                    class="modernLoginForm_input" 
                                    placeholder="Nhập email của bạn"
                                    autocomplete="email"
                                    required
                                />
                            </div>
                            <div class="modernLoginForm_error" id="registerEmailError" style="display: none;"></div>
                        </div>
                        
                        <!-- Password Field -->
                        <div class="modernLoginForm_field">
                            <label for="registerPassword" class="modernLoginForm_label">
                                Mật khẩu
                                <span class="modernLoginForm_label_required">*</span>
                            </label>
                            <div class="modernLoginForm_inputWrapper">
                                <svg class="modernLoginForm_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                                <input 
                                    type="password" 
                                    id="registerPassword" 
                                    name="password" 
                                    class="modernLoginForm_input" 
                                    placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)"
                                    autocomplete="new-password"
                                    required
                                    minlength="6"
                                />
                                <button 
                                    type="button" 
                                    class="modernLoginForm_passwordToggle" 
                                    onclick="togglePasswordVisibility('registerPassword', this)"
                                    aria-label="Hiển thị mật khẩu"
                                >
                                    <svg class="modernLoginForm_passwordToggle_icon modernLoginForm_passwordToggle_icon--hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="modernLoginForm_passwordToggle_icon modernLoginForm_passwordToggle_icon--show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                                        <path d="M1 1l22 22"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="modernLoginForm_error" id="registerPasswordError" style="display: none;"></div>
                                </div>
                        
                        <!-- Password Confirmation Field -->
                        <div class="modernLoginForm_field">
                            <label for="registerPasswordConfirmation" class="modernLoginForm_label">
                                Xác nhận mật khẩu
                                <span class="modernLoginForm_label_required">*</span>
                            </label>
                            <div class="modernLoginForm_inputWrapper">
                                <svg class="modernLoginForm_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                                <input 
                                    type="password" 
                                    id="registerPasswordConfirmation" 
                                    name="password_confirmation" 
                                    class="modernLoginForm_input" 
                                    placeholder="Nhập lại mật khẩu"
                                    autocomplete="new-password"
                                    required
                                    minlength="6"
                                />
                                <button 
                                    type="button" 
                                    class="modernLoginForm_passwordToggle" 
                                    onclick="togglePasswordVisibility('registerPasswordConfirmation', this)"
                                    aria-label="Hiển thị mật khẩu"
                                >
                                    <svg class="modernLoginForm_passwordToggle_icon modernLoginForm_passwordToggle_icon--hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="modernLoginForm_passwordToggle_icon modernLoginForm_passwordToggle_icon--show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                                        <path d="M1 1l22 22"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="modernLoginForm_error" id="registerPasswordConfirmationError" style="display: none;"></div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="modernLoginForm_submit" id="registerSubmitBtn">
                            <span class="modernLoginForm_submit_text">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                                </svg>
                                Đăng ký
                            </span>
                            <span class="modernLoginForm_submit_loading" style="display: none;">
                                <svg class="modernLoginForm_spinner" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
                                    <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/>
                                </svg>
                                <span>Đang đăng ký...</span>
                            </span>
                        </button>
                    </form>
                    
                    <!-- Forgot Password Form -->
                    <form id="formForgotPassword" class="modernLoginForm" method="POST" action="{{ route('admin.forgotPassword') }}" style="display: none;">
                        @csrf
                        
                        <div class="modernLoginForm_field">
                            <label for="forgotEmail" class="modernLoginForm_label">
                                Email
                                <span class="modernLoginForm_label_required">*</span>
                            </label>
                            <div class="modernLoginForm_inputWrapper">
                                <svg class="modernLoginForm_inputIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                </svg>
                                <input 
                                    type="email" 
                                    id="forgotEmail" 
                                    name="email" 
                                    class="modernLoginForm_input" 
                                    placeholder="Nhập email của bạn"
                                    required
                                    autocomplete="email"
                                />
                            </div>
                            <div class="modernLoginForm_error" id="forgotEmailError" style="display: none;"></div>
                        </div>

                        <button type="submit" class="modernLoginForm_submit" id="forgotPasswordSubmitBtn">
                            <span class="modernLoginForm_submit_text">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                </svg>
                                Gửi liên kết đặt lại mật khẩu
                            </span>
                            <span class="modernLoginForm_submit_loading" style="display: none;">
                                <svg class="modernLoginForm_spinner" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
                                    <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/>
                                </svg>
                                <span>Đang gửi...</span>
                            </span>
                        </button>
                    </form>
                    
                    <!-- Footer Links -->
                    <div class="modernLoginModal_footer" id="loginFooter" style="display: block;">
                        <p class="modernLoginModal_footer_text">
                            Chưa có tài khoản? 
                            <a href="#" class="modernLoginModal_footer_link" onclick="event.preventDefault(); switchAuthTab('register');">
                                Đăng ký ngay
                            </a>
                        </p>
                        <!-- <p class="modernLoginModal_footer_text" style="margin-top: 0.75rem; text-align: center;">
                            <a href="#" class="modernLoginModal_footer_link" onclick="event.preventDefault(); switchAuthTab('forgot');" style="font-size: 0.875rem;">
                                Quên mật khẩu?
                            </a>
                        </p> -->
                    </div>
                    
                    <div class="modernLoginModal_footer" id="registerFooter" style="display: none;">
                        <p class="modernLoginModal_footer_text">
                            Đã có tài khoản? 
                            <a href="#" class="modernLoginModal_footer_link" onclick="event.preventDefault(); switchAuthTab('login');">
                                Đăng nhập ngay
                            </a>
                        </p>
                    </div>
                    
                    <div class="modernLoginModal_footer" id="forgotFooter" style="display: none;">
                        <p class="modernLoginModal_footer_text">
                            Nhớ mật khẩu? 
                            <a href="#" class="modernLoginModal_footer_link" onclick="event.preventDefault(); switchAuthTab('login');">
                                Đăng nhập ngay
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</div>

<script>
// Switch between Login, Register, and Forgot Password tabs
window.switchAuthTab = function(tab) {
    const loginForm = document.getElementById('formLogin');
    const registerForm = document.getElementById('formRegister');
    const forgotForm = document.getElementById('formForgotPassword');
    const loginTab = document.querySelector('[data-tab="login"]');
    const registerTab = document.querySelector('[data-tab="register"]');
    const forgotTab = document.querySelector('[data-tab="forgot"]');
    const loginFooter = document.getElementById('loginFooter');
    const registerFooter = document.getElementById('registerFooter');
    const forgotFooter = document.getElementById('forgotFooter');
    const authTitle = document.getElementById('authTitle');
    const authSubtitle = document.getElementById('authSubtitle');
    
    // Hide error messages
    const errorContainer = document.getElementById('modernLoginError');
    if (errorContainer) errorContainer.style.display = 'none';
    ['emailError', 'passwordError', 'registerNameError', 'registerEmailError', 'registerPasswordError', 'registerPasswordConfirmationError', 'forgotEmailError'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });
    
    // Hide all forms and footers first
    [loginForm, registerForm, forgotForm].forEach(form => {
        if (form) {
            form.style.display = 'none';
            form.classList.remove('modernLoginForm--active');
        }
    });
    [loginFooter, registerFooter, forgotFooter].forEach(footer => {
        if (footer) footer.style.display = 'none';
    });
    [loginTab, registerTab, forgotTab].forEach(tabEl => {
        if (tabEl) tabEl.classList.remove('modernLoginModal_tab--active');
    });
    
    const socialDivider = document.querySelector('.modernLoginModal_divider');
    const socialSection = document.querySelector('.modernLoginModal_social');
    
    if (tab === 'register') {
        if (registerForm) {
            registerForm.style.display = 'flex';
            registerForm.classList.add('modernLoginForm--active');
        }
        if (registerTab) registerTab.classList.add('modernLoginModal_tab--active');
        if (registerFooter) registerFooter.style.display = 'block';
        if (authTitle) authTitle.textContent = 'Đăng ký';
        if (authSubtitle) authSubtitle.textContent = 'Tạo tài khoản mới để bắt đầu';
        if (socialDivider) socialDivider.style.display = 'none';
        if (socialSection) socialSection.style.display = 'none';
    } else if (tab === 'forgot') {
        // Show forgot password tab (but keep it hidden visually, only show form)
        if (forgotTab) {
            forgotTab.classList.add('modernLoginModal_tab--active');
            forgotTab.style.display = 'none'; // Keep hidden but active for tab switching
        }
        
        if (forgotForm) {
            forgotForm.style.display = 'flex';
            forgotForm.classList.add('modernLoginForm--active');
        }
        if (forgotFooter) forgotFooter.style.display = 'block';
        if (authTitle) authTitle.textContent = 'Quên mật khẩu';
        if (authSubtitle) authSubtitle.textContent = 'Nhập email để nhận liên kết đặt lại mật khẩu';
        if (socialDivider) socialDivider.style.display = 'none';
        if (socialSection) socialSection.style.display = 'none';
    } else {
        // Login tab
        if (loginForm) {
            loginForm.style.display = 'flex';
            loginForm.classList.add('modernLoginForm--active');
        }
        if (loginTab) loginTab.classList.add('modernLoginModal_tab--active');
        if (loginFooter) loginFooter.style.display = 'block';
        if (authTitle) authTitle.textContent = 'Đăng nhập';
        if (authSubtitle) authSubtitle.textContent = 'Nhập thông tin đăng nhập của bạn';
        if (socialDivider) socialDivider.style.display = 'flex';
        if (socialSection) socialSection.style.display = 'flex';
    }
};

// Toggle password visibility
function togglePasswordVisibility(inputId, button) {
    const input = document.getElementById(inputId);
    const hideIcon = button.querySelector('.modernLoginForm_passwordToggle_icon--hide');
    const showIcon = button.querySelector('.modernLoginForm_passwordToggle_icon--show');
    
    if (input.type === 'password') {
        input.type = 'text';
        hideIcon.style.display = 'none';
        showIcon.style.display = 'block';
        button.setAttribute('aria-label', 'Ẩn mật khẩu');
    } else {
        input.type = 'password';
        hideIcon.style.display = 'block';
        showIcon.style.display = 'none';
        button.setAttribute('aria-label', 'Hiển thị mật khẩu');
    }
}

// Form validation and submission
(function() {
    'use strict';
    
    const form = document.getElementById('formLogin');
    if (!form) return;
    
    const emailInput = document.getElementById('loginEmail');
    const passwordInput = document.getElementById('loginPassword');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const errorContainer = document.getElementById('modernLoginError');
    const errorText = document.getElementById('modernLoginErrorText');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    
    // Real-time validation
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function showFieldError(field, message) {
        const errorEl = field === 'email' ? emailError : passwordError;
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.style.display = 'block';
        }
    }
    
    function hideFieldError(field) {
        const errorEl = field === 'email' ? emailError : passwordError;
        if (errorEl) {
            errorEl.style.display = 'none';
        }
    }
    
    function showError(message) {
        if (errorText) {
            errorText.textContent = message;
        }
        if (errorContainer) {
            errorContainer.style.display = 'flex';
        }
        // Scroll to error
        errorContainer?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    function hideError() {
        if (errorContainer) {
            errorContainer.style.display = 'none';
        }
    }
    
    // Email validation
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && !validateEmail(value)) {
                showFieldError('email', 'Email không hợp lệ');
            } else {
                hideFieldError('email');
            }
        });
        
        emailInput.addEventListener('input', function() {
            hideFieldError('email');
            hideError();
        });
    }
    
    // Password validation
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && value.length < 6) {
                showFieldError('password', 'Mật khẩu phải có ít nhất 6 ký tự');
            } else {
                hideFieldError('password');
            }
        });
        
        passwordInput.addEventListener('input', function() {
            hideFieldError('password');
            hideError();
        });
    }
    
    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Hide previous errors
        hideError();
        hideFieldError('email');
        hideFieldError('password');
        
        // Get form values
        const email = emailInput?.value.trim() || '';
        const password = passwordInput?.value || '';
        const remember = document.getElementById('remember')?.checked || false;
        
        // Validate
        if (!email) {
            showFieldError('email', 'Vui lòng nhập email');
            emailInput?.focus();
            return;
        }
        
        if (!validateEmail(email)) {
            showFieldError('email', 'Email không hợp lệ');
            emailInput?.focus();
            return;
        }
        
        if (!password) {
            showFieldError('password', 'Vui lòng nhập mật khẩu');
            passwordInput?.focus();
            return;
        }
        
        if (password.length < 6) {
            showFieldError('password', 'Mật khẩu phải có ít nhất 6 ký tự');
            passwordInput?.focus();
            return;
        }
        
        // Show loading state
        const submitText = submitBtn?.querySelector('.modernLoginForm_submit_text');
        const submitLoading = submitBtn?.querySelector('.modernLoginForm_submit_loading');
        
        if (submitBtn) {
            submitBtn.disabled = true;
        }
        if (submitText) {
            submitText.style.display = 'none';
        }
        if (submitLoading) {
            submitLoading.style.display = 'flex';
        }
        
        // Prepare form data
        const formData = new FormData(form);
        // Lấy CSRF token mới từ meta tag (được cập nhật bởi getFreshCsrfToken)
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        formData.append('_token', csrfToken);
        
        // Submit via AJAX
        fetch('{{ route("admin.loginCustomer") }}', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData,
            credentials: 'same-origin',
        })
        .then(response => response.json())
        .then(data => {
            // Reset loading state
            if (submitBtn) {
                submitBtn.disabled = false;
            }
            if (submitText) {
                submitText.style.display = 'flex';
            }
            if (submitLoading) {
                submitLoading.style.display = 'none';
            }
            
            if (data.success) {
                // Success - close modal and reload
                const modal = document.getElementById('modalLoginFormCustomerBox');
                if (modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                }
                
                // Show success message
                const successMsg = document.createElement('div');
                successMsg.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #07A35D; color: #fff; padding: 1rem 1.5rem; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.2); z-index: 1000000; display: flex; align-items: center; gap: 0.75rem; animation: slideDown 0.3s ease;';
                successMsg.innerHTML = '<svg viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height: 20px; flex-shrink: 0;"><path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd"/></svg><span style="font-weight: 600;">Đăng nhập thành công!</span>';
                document.body.appendChild(successMsg);
                
                setTimeout(() => {
                    if (document.body.contains(successMsg)) {
                        successMsg.style.opacity = '0';
                        successMsg.style.transition = 'opacity 0.3s';
                        setTimeout(() => {
                            if (document.body.contains(successMsg)) {
                                document.body.removeChild(successMsg);
                            }
                        }, 300);
                    }
                }, 1000);
                
                // Check if there's an intended URL to redirect to
                // Lấy từ session (sẽ được server trả về sau khi đăng nhập thành công)
                // Hoặc từ localStorage nếu đã lưu trước đó
                const intendedUrl = data.redirect_url || localStorage.getItem('intendedUrlAfterLogin');
                
                // Update UI first
                if (typeof checkLoginAndSetShow === 'function') {
                    checkLoginAndSetShow();
                }
                
                // Redirect sau 1 giây (đủ để show success message)
                setTimeout(() => {
                    if (intendedUrl && intendedUrl !== window.location.href) {
                        // Redirect về URL intended
                        localStorage.removeItem('intendedUrlAfterLogin'); // Xóa sau khi dùng
                        window.location.href = intendedUrl;
                    } else {
                        // Không có intended URL, reload page
                        window.location.reload();
                    }
                }, 1000);
            } else {
                // Show error
                const errorMessage = data.message || 'Email hoặc mật khẩu không chính xác';
                showError(errorMessage);
                passwordInput?.focus();
            }
        })
        .catch(error => {
            console.error('Login error:', error);
            
            // Reset loading state
            if (submitBtn) {
                submitBtn.disabled = false;
            }
            if (submitText) {
                submitText.style.display = 'flex';
            }
            if (submitLoading) {
                submitLoading.style.display = 'none';
            }
            
            showError('Có lỗi xảy ra. Vui lòng thử lại sau.');
        });
    });
    
    // Allow Enter key to submit
    [emailInput, passwordInput].forEach(input => {
        if (input) {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    form.dispatchEvent(new Event('submit'));
                }
            });
        }
    });
})();

// Register form validation and submission
(function() {
    'use strict';
    
    const form = document.getElementById('formRegister');
    if (!form) return;
    
    const nameInput = document.getElementById('registerName');
    const emailInput = document.getElementById('registerEmail');
    const passwordInput = document.getElementById('registerPassword');
    const passwordConfirmationInput = document.getElementById('registerPasswordConfirmation');
    const submitBtn = document.getElementById('registerSubmitBtn');
    const errorContainer = document.getElementById('modernLoginError');
    const errorText = document.getElementById('modernLoginErrorText');
    
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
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
    
    function showError(message) {
        if (errorText) {
            errorText.textContent = message;
        }
        if (errorContainer) {
            errorContainer.style.display = 'flex';
        }
        errorContainer?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    function hideError() {
        if (errorContainer) {
            errorContainer.style.display = 'none';
        }
    }
    
    // Real-time validation
    if (nameInput) {
        nameInput.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && value.length < 2) {
                showFieldError('registerName', 'Họ tên phải có ít nhất 2 ký tự');
            } else {
                hideFieldError('registerName');
            }
        });
        
        nameInput.addEventListener('input', function() {
            hideFieldError('registerName');
            hideError();
        });
    }
    
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && !validateEmail(value)) {
                showFieldError('registerEmail', 'Email không hợp lệ');
            } else {
                hideFieldError('registerEmail');
            }
        });
        
        emailInput.addEventListener('input', function() {
            hideFieldError('registerEmail');
            hideError();
        });
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && value.length < 6) {
                showFieldError('registerPassword', 'Mật khẩu phải có ít nhất 6 ký tự');
            } else {
                hideFieldError('registerPassword');
            }
        });
        
        passwordInput.addEventListener('input', function() {
            hideFieldError('registerPassword');
            hideError();
            
            // Check password confirmation match
            if (passwordConfirmationInput && passwordConfirmationInput.value) {
                if (this.value !== passwordConfirmationInput.value) {
                    showFieldError('registerPasswordConfirmation', 'Mật khẩu xác nhận không khớp');
                } else {
                    hideFieldError('registerPasswordConfirmation');
                }
            }
        });
    }
    
    if (passwordConfirmationInput) {
        passwordConfirmationInput.addEventListener('blur', function() {
            const password = passwordInput?.value || '';
            if (this.value && this.value !== password) {
                showFieldError('registerPasswordConfirmation', 'Mật khẩu xác nhận không khớp');
            } else {
                hideFieldError('registerPasswordConfirmation');
            }
        });
        
        passwordConfirmationInput.addEventListener('input', function() {
            const password = passwordInput?.value || '';
            if (this.value && this.value !== password) {
                showFieldError('registerPasswordConfirmation', 'Mật khẩu xác nhận không khớp');
            } else {
                hideFieldError('registerPasswordConfirmation');
            }
            hideError();
        });
    }
    
    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        hideError();
        ['registerName', 'registerEmail', 'registerPassword', 'registerPasswordConfirmation'].forEach(hideFieldError);
        
        const name = nameInput?.value.trim() || '';
        const email = emailInput?.value.trim() || '';
        const password = passwordInput?.value || '';
        const passwordConfirmation = passwordConfirmationInput?.value || '';
        
        // Validate
        if (!name) {
            showFieldError('registerName', 'Vui lòng nhập họ tên');
            nameInput?.focus();
            return;
        }
        
        if (name.length < 2) {
            showFieldError('registerName', 'Họ tên phải có ít nhất 2 ký tự');
            nameInput?.focus();
            return;
        }
        
        if (!email) {
            showFieldError('registerEmail', 'Vui lòng nhập email');
            emailInput?.focus();
            return;
        }
        
        if (!validateEmail(email)) {
            showFieldError('registerEmail', 'Email không hợp lệ');
            emailInput?.focus();
            return;
        }
        
        if (!password) {
            showFieldError('registerPassword', 'Vui lòng nhập mật khẩu');
            passwordInput?.focus();
            return;
        }
        
        if (password.length < 6) {
            showFieldError('registerPassword', 'Mật khẩu phải có ít nhất 6 ký tự');
            passwordInput?.focus();
            return;
        }
        
        if (!passwordConfirmation) {
            showFieldError('registerPasswordConfirmation', 'Vui lòng xác nhận mật khẩu');
            passwordConfirmationInput?.focus();
            return;
        }
        
        if (password !== passwordConfirmation) {
            showFieldError('registerPasswordConfirmation', 'Mật khẩu xác nhận không khớp');
            passwordConfirmationInput?.focus();
            return;
        }
        
        // Show loading
        const submitText = submitBtn?.querySelector('.modernLoginForm_submit_text');
        const submitLoading = submitBtn?.querySelector('.modernLoginForm_submit_loading');
        
        if (submitBtn) submitBtn.disabled = true;
        if (submitText) submitText.style.display = 'none';
        if (submitLoading) submitLoading.style.display = 'flex';
        
        // Submit
        const formData = new FormData(form);
        // Lấy CSRF token mới từ meta tag (được cập nhật bởi getFreshCsrfToken)
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        formData.append('_token', csrfToken);
        
        fetch('{{ route("admin.registerCustomer") }}', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData,
            credentials: 'same-origin',
        })
        .then(response => response.json())
        .then(data => {
            if (submitBtn) submitBtn.disabled = false;
            if (submitText) submitText.style.display = 'flex';
            if (submitLoading) submitLoading.style.display = 'none';
            
            if (data.success) {
                // Success - close modal and reload
                const modal = document.getElementById('modalLoginFormCustomerBox');
                if (modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                }
                
                // Show success message
                const successMsg = document.createElement('div');
                successMsg.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #07A35D; color: #fff; padding: 1rem 1.5rem; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.2); z-index: 1000000; display: flex; align-items: center; gap: 0.75rem; animation: slideDown 0.3s ease;';
                successMsg.innerHTML = '<svg viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height: 20px; flex-shrink: 0;"><path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd"/></svg><span style="font-weight: 600;">Đăng ký thành công!</span>';
                document.body.appendChild(successMsg);
                
                setTimeout(() => {
                    if (document.body.contains(successMsg)) {
                        successMsg.style.opacity = '0';
                        successMsg.style.transition = 'opacity 0.3s';
                        setTimeout(() => {
                            if (document.body.contains(successMsg)) {
                                document.body.removeChild(successMsg);
                            }
                        }, 300);
                    }
                }, 2000);
                
                // Reload page
                setTimeout(() => {
                    if (typeof checkLoginAndSetShow === 'function') {
                        checkLoginAndSetShow();
                    }
                    window.location.reload();
                }, 500);
            } else {
                const errorMessage = data.message || 'Có lỗi xảy ra khi đăng ký';
                showError(errorMessage);
            }
        })
        .catch(error => {
            console.error('Register error:', error);
            if (submitBtn) submitBtn.disabled = false;
            if (submitText) submitText.style.display = 'flex';
            if (submitLoading) submitLoading.style.display = 'none';
            showError('Có lỗi xảy ra. Vui lòng thử lại sau.');
        });
    });
})();

// Forgot Password form validation and submission
(function() {
    'use strict';
    
    const form = document.getElementById('formForgotPassword');
    if (!form) return;
    
    const emailInput = document.getElementById('forgotEmail');
    const submitBtn = document.getElementById('forgotPasswordSubmitBtn');
    const errorContainer = document.getElementById('modernLoginError');
    const errorText = document.getElementById('modernLoginErrorText');
    
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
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
    
    function showError(message) {
        if (errorText) {
            errorText.textContent = message;
        }
        if (errorContainer) {
            errorContainer.style.display = 'flex';
        }
        errorContainer?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    function hideError() {
        if (errorContainer) {
            errorContainer.style.display = 'none';
        }
    }
    
    // Real-time validation
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && !validateEmail(value)) {
                showFieldError('forgotEmail', 'Email không hợp lệ');
            } else {
                hideFieldError('forgotEmail');
            }
        });
        
        emailInput.addEventListener('input', function() {
            hideFieldError('forgotEmail');
            hideError();
        });
    }
    
    // Form submission
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        hideError();
        hideFieldError('forgotEmail');
        
        const email = emailInput?.value.trim() || '';
        
        // Validate
        if (!email) {
            showFieldError('forgotEmail', 'Vui lòng nhập email');
            emailInput?.focus();
            return;
        }
        
        if (!validateEmail(email)) {
            showFieldError('forgotEmail', 'Email không hợp lệ');
            emailInput?.focus();
            return;
        }
        
        // Show loading state
        const submitText = submitBtn?.querySelector('.modernLoginForm_submit_text');
        const submitLoading = submitBtn?.querySelector('.modernLoginForm_submit_loading');
        
        if (submitBtn) {
            submitBtn.disabled = true;
        }
        if (submitText) {
            submitText.style.display = 'none';
        }
        if (submitLoading) {
            submitLoading.style.display = 'flex';
        }
        
        // Prepare form data
        const formData = new FormData(form);
        formData.append('language', '{{ $language ?? "vi" }}');
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: formData,
                credentials: 'same-origin',
            });
            
            const data = await response.json();
            
            // Reset loading state
            if (submitBtn) {
                submitBtn.disabled = false;
            }
            if (submitText) {
                submitText.style.display = 'flex';
            }
            if (submitLoading) {
                submitLoading.style.display = 'none';
            }
            
            if (data.success) {
                // Show success message
                if (errorContainer) {
                    errorContainer.style.cssText = 'display: flex; align-items: center; gap: 0.75rem; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; background-color: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;';
                    if (errorText) {
                        errorText.textContent = data.message || 'Chúng tôi đã gửi liên kết đặt lại mật khẩu đến email của bạn. Vui lòng kiểm tra hộp thư (cả thư rác).';
                    }
                    errorContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
                
                // Clear form
                if (emailInput) {
                    emailInput.value = '';
                }
            } else {
                // Show error
                const errorMessage = data.message || 'Có lỗi xảy ra. Vui lòng thử lại sau.';
                showError(errorMessage);
                
                if (data.errors && data.errors.email) {
                    showFieldError('forgotEmail', data.errors.email[0]);
                }
                
                emailInput?.focus();
            }
        } catch (error) {
            console.error('Forgot password error:', error);
            
            // Reset loading state
            if (submitBtn) {
                submitBtn.disabled = false;
            }
            if (submitText) {
                submitText.style.display = 'flex';
            }
            if (submitLoading) {
                submitLoading.style.display = 'none';
            }
            
            showError('Có lỗi xảy ra. Vui lòng thử lại sau.');
        }
    });
})();
</script>
