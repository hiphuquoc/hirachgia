<!DOCTYPE html>
<html lang="{{ $language ?? 'vi' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ config('data_language_1.'.$language.'.password_reset_subject') ?? 'Đặt lại mật khẩu' }}</title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td {font-family: Arial, sans-serif !important;}
    </style>
    <![endif]-->
</head>
<body style="margin: 0; padding: 0; font-family: 'Inter', 'Lexend', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f5f7fa; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;">
    <!-- Wrapper -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f5f7fa;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <!-- Main Container -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px rgba(1, 116, 190, 0.1); overflow: hidden;">
                    <!-- Header with Brand Colors -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0174BE 0%, #0C356A 100%); padding: 40px 30px; text-align: center;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 20px;">
                                        <div style="width: 64px; height: 64px; background-color: rgba(255, 255, 255, 0.2); border-radius: 50%; display: inline-block; padding: 16px; box-sizing: border-box;">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;">
                                                <path d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                            </svg>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center">
                                        <h1 style="margin: 0; font-size: 28px; font-weight: 700; color: #ffffff; letter-spacing: -0.5px;">
                                            {{ config('data_language_1.'.$language.'.password_reset_title') ?? 'Đặt lại mật khẩu' }}
                                        </h1>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <!-- Greeting -->
                                <tr>
                                    <td style="padding-bottom: 20px;">
                                        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #2e3038;">
                                            {{ config('data_language_1.'.$language.'.hello') ?? 'Xin chào' }}, <strong style="color: #0174BE;">{{ $email }}</strong>,
                                        </p>
                                    </td>
                                </tr>

                                <!-- Message -->
                                <tr>
                                    <td style="padding-bottom: 30px;">
                                        <p style="margin: 0; font-size: 16px; line-height: 1.7; color: #585961;">
                                            {{ config('data_language_1.'.$language.'.password_reset_message') ?? 'Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn. Nhấn vào nút bên dưới để đặt lại mật khẩu mới.' }}
                                        </p>
                                    </td>
                                </tr>

                                <!-- CTA Button -->
                                <tr>
                                    <td align="center" style="padding-bottom: 30px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td align="center" style="background: linear-gradient(135deg, #0174BE 0%, #0C356A 100%); border-radius: 8px; box-shadow: 0 4px 12px rgba(1, 116, 190, 0.3);">
                                                    <a href="{{ $resetUrl }}" 
                                                       style="display: inline-block; padding: 16px 40px; color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 600; letter-spacing: 0.3px;">
                                                        {{ config('data_language_1.'.$language.'.reset_password_button') ?? 'Đặt lại mật khẩu' }}
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Alternative Link Box -->
                                <tr>
                                    <td style="padding-bottom: 30px;">
                                        <div style="background-color: #edf2f7; padding: 20px; border-radius: 8px; border-left: 4px solid #0174BE;">
                                            <p style="margin: 0 0 10px; font-size: 14px; font-weight: 600; color: #2e3038;">
                                                {{ config('data_language_1.'.$language.'.link_not_working') ?? 'Nút không hoạt động?' }}
                                            </p>
                                            <p style="margin: 0 0 10px; font-size: 14px; color: #585961; line-height: 1.6;">
                                                {{ config('data_language_1.'.$language.'.copy_link') ?? 'Sao chép và dán liên kết sau vào trình duyệt:' }}
                                            </p>
                                            <p style="margin: 0; font-size: 13px; word-break: break-all;">
                                                <a href="{{ $resetUrl }}" style="color: #0174BE; text-decoration: none; font-weight: 500;">{{ $resetUrl }}</a>
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Security Notice -->
                                <tr>
                                    <td>
                                        <div style="background: linear-gradient(135deg, rgba(252, 242, 89, 0.15) 0%, rgba(255, 165, 0, 0.1) 100%); padding: 18px; border-radius: 8px; border-left: 4px solid #FFA500;">
                                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #92400e;">
                                                <strong style="color: #B45309;">{{ config('data_language_1.'.$language.'.security_notice') ?? 'Lưu ý bảo mật:' }}</strong><br>
                                                <span style="color: #78350F;">{{ config('data_language_1.'.$language.'.password_reset_security') ?? 'Liên kết này sẽ hết hạn sau 60 phút. Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.' }}</span>
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #fcfcfd; padding: 30px; text-align: center; border-top: 1px solid #dee2e6;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 15px;">
                                        <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #585961;">
                                            {{ config('data_language_1.'.$language.'.sincerely') ?? 'Trân trọng' }},<br>
                                            <a href="{{ config('app.url') }}" style="color: #0174BE; text-decoration: none; font-weight: 600; font-size: 15px;">
                                                {{ config('app.domain_name') ?? config('app.name') ?? 'Hợp Tác Kinh Doanh' }}
                                            </a>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center">
                                        <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #9ca3af;">
                                            {{ config('data_language_1.'.$language.'.email_not_requested') ?? 'Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này hoặc liên hệ với chúng tôi nếu bạn có thắc mắc.' }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

