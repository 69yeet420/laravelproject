<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewClassAssigned extends Notification
{
    public function __construct(public $schoolClass)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // add 'broadcast' for real-time
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => "You have been assigned to class: {$this->schoolClass->name}",
            'class_id' => $this->schoolClass->id,
            'class_name' => $this->schoolClass->name,
            'url' => route('faculty.classes', $this->schoolClass->id),
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New Class Assignment")
            ->line("You've been assigned to: {$this->schoolClass->name}")
            ->action('View Class', route('faculty.classes', $this->schoolClass->id));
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
