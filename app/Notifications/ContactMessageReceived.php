<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactMessageReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage $contactMessage) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('New contact message from :name', ['name' => $this->contactMessage->name]))
            ->line(__('Name: :name', ['name' => $this->contactMessage->name]))
            ->line(__('Email: :email', ['email' => $this->contactMessage->email]))
            ->line(__('Subject: :subject', ['subject' => $this->contactMessage->subject]))
            ->line($this->contactMessage->message);
    }
}
