<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Email berisi link untuk mengganti password admin.
class LinkResetPassword extends Notification
{
    public function __construct(private string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Alamat selalu memakai APP_URL, bukan alamat dari permintaan, supaya link tidak bisa dibelokkan ke situs palsu
        $link = rtrim(config('app.url'), '/').route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false);

        return (new MailMessage)
            ->subject('Ganti password admin PAUD/TK AS-SYIFA')
            ->view('emails.reset-password', [
                'nama' => $notifiable->name,
                'link' => $link,
                'menit' => config('auth.passwords.users.expire'),
            ]);
    }
}
