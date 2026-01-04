<?php

namespace App\Notifications;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewIncidentSubmitted extends Notification
{
    use Queueable;

    public $incident;

    /**
     * Create a new notification instance.
     */
    public function __construct(Incident $incident)
    {
        $this->incident = $incident;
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
        $typeLabels = [
            'fraud' => 'احتيال',
            'phishing' => 'تصيد إلكتروني',
            'malware' => 'برمجيات ضارة',
            'data_breach' => 'اختراق بيانات',
            'other' => 'أخرى',
        ];

        return [
            'incident_id' => $this->incident->id,
            'subject' => $this->incident->subject,
            'type' => $this->incident->type,
            'type_label' => $typeLabels[$this->incident->type] ?? $this->incident->type,
            'submitter_name' => $this->incident->user->name,
            'message' => "بلاغ جديد من {$this->incident->user->name}: {$this->incident->subject}",
        ];
    }
}
