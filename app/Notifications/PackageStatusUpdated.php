<?php

namespace App\\Notifications;

use App\\Models\\Package;
use Illuminate\\Bus\\Queueable;
use Illuminate\\Notifications\\Notification;
use Illuminate\\Notifications\\Messages\\MailMessage;

class PackageStatusUpdated extends Notification
{
    use Queueable;

    public $package;

    public function __construct(Package $package)
    {
        $this->package = $package;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Update over uw pakket: ' . $this->package->tracking_number)
            ->greeting('Beste klant,')
            ->line('Er is een update over de status van uw pakket.')
            ->line('Tracking Nummer: ' . $this->package->tracking_number)
            ->line('Huidige Status: ' . $this->package->current_status)
            ->line('Bedankt voor het wachten!')
            ->action('Bekijk uw pakket', url('/track/' . $this->package->tracking_number))
            ->salutation('Met vriendelijke groet, Speedy Packet Team');
    }
}
