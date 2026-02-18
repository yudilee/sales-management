<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OverdueVisitNotification extends Notification
{
    use Queueable;

    public $visitData;

    /**
     * Create a new notification instance.
     */
    public function __construct($visitData)
    {
        $this->visitData = $visitData;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'prospect_id' => $this->visitData['prospect_id'],
            'company_name' => $this->visitData['company_name'],
            'visit_date' => $this->visitData['visit_date'],
            'message' => 'Overdue visit for ' . $this->visitData['company_name'],
            'url' => url('/visit/show/' . $this->visitData['prospect_id']),
        ];
    }
}
