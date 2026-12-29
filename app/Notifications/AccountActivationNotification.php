<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountActivationNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $code,
        private readonly string $roleLabel
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $data = [
            'name'          => $notifiable->name,
            'role'          => $this->roleLabel,
            'code'          => $this->code,
            'activationUrl' => url('/activer-compte'),
        ];

        return (new MailMessage)
            ->subject('Activation de votre compte - ED-SDI Attestation Service')
            ->view(['html' => 'mail.activation', 'text' => 'mail.activation-text'], $data);
    }
}
