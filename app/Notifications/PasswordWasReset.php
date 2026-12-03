<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordWasReset extends Notification
{
    use Queueable;

    public $password;

    /**
     * Create a new notification instance.
     */
    public function __construct($password)
    {
        $this->password = $password;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // ! membuat kalimat selamat siang, selamat pagi atau sore
        // ! dengan mengecek waktu saat ini,
        // ! dan mengecek apakah waktu saat ini di antara jam 6 pagi dan 12 sore
        if (date('H') >= 6 && date('H') < 12) {
            $greeting = 'Selamat pagi';
        } elseif (date('H') >= 12 && date('H') < 18) {
            $greeting = 'Selamat siang';
        } else {
            $greeting = 'Selamat sore';
        }

        return (new MailMessage)
            ->subject('Reset Password Email Aplikasi Web ' . config('app.name'))
            ->greeting($greeting . ', ' . $notifiable->name)
            ->line('Password akun Anda telah direset. Berikut password baru Anda:')
            ->line('Password: ' . $this->password)
            ->action('Login ' . config('app.name'), url('/login'))
            ->line('Terima kasih,')
            ->salutation('Salam, ' . config('app.name'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
