<?php

namespace App\Notifications;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IncidentStatusChanged extends Notification
{
    use Queueable;

    public $incident;
    public $oldStatus;
    public $newStatus;

    /**
     * Create a new notification instance.
     */
    public function __construct(Incident $incident, $oldStatus, $newStatus)
    {
        $this->incident = $incident;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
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
        $statusLabels = [
            'pending' => 'قيد الانتظار',
            'investigating' => 'جاري التحقيق',
            'resolved' => 'محسوم',
            'closed' => 'مغلق',
        ];

        return [
            'incident_id' => $this->incident->id,
            'subject' => $this->incident->subject,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'old_status_label' => $statusLabels[$this->oldStatus] ?? $this->oldStatus,
            'new_status_label' => $statusLabels[$this->newStatus] ?? $this->newStatus,
            'message' => "تم تحديث حالة بلاغك '{$this->incident->subject}' من {$statusLabels[$this->oldStatus]} إلى {$statusLabels[$this->newStatus]}",
            'admin_notes' => $this->incident->admin_notes,
        ];
    }
}
