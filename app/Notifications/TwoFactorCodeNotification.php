<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorCodeNotification extends Notification
{
    use Queueable;

    public $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Uw 2FA verificatiecode')
            ->greeting('Beste klant,')
            ->line('Gebruik de volgende code om in te loggen op uw account:')
            ->line('**' . $this->code . '**')
            ->line('Deze code is 10 minuten geldig.')
            ->line('Als u dit niet heeft aangevraagd, negeert u deze e-mail.');
    }
}
