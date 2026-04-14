<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $token;
    public $email;
    public $language;
    public $resetUrl;

    /**
     * Create a new message instance.
     *
     * @param string $token
     * @param string $email
     * @param string $language
     * @return void
     */
    public function __construct($token, $email, $language = 'vi')
    {
        $this->token = $token;
        $this->email = $email;
        $this->language = $language;
        $this->resetUrl = url('/reset-password?token=' . $token . '&email=' . urlencode($email));
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = config('data_language_1.' . $this->language . '.password_reset_subject') ?? 'Đặt lại mật khẩu';
        $domainName = config('app.domain_name') ?? config('app.name') ?? 'Hợp Tác Kinh Doanh';
        
        return $this->subject($subject . ' - ' . $domainName)
                    ->view('main.mail.passwordReset')
                    ->with([
                        'token' => $this->token,
                        'email' => $this->email,
                        'language' => $this->language,
                        'resetUrl' => $this->resetUrl,
                    ]);
    }
}

