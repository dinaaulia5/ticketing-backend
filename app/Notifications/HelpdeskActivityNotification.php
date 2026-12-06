<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class HelpdeskActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected string $categoryType,
        protected string $badge,
        protected string $title,
        protected string $description,
        protected ?string $actionUrl = null
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->categoryType, // ticket | warning | success | info
            'badge' => $this->badge,
            'title' => $this->title,
            'desc' => $this->description,
            'url' => $this->actionUrl,
        ];
    }
}
