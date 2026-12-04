<?php

namespace App\Notifications;

use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PondAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Alert $alert
    ) {}

    /**
     * Deliver notifications through the database.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Store the notification data.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'alert_id' => $this->alert->id,
            'pond_id' => $this->alert->pond_id,
            'pond_name' => $this->alert->pond->pond_name,
            'title' => $this->alert->title,
            'severity' => $this->alert->severity,
            'sensor_type' => $this->alert->sensor_type,
            'triggered_value' => $this->alert->triggered_value,
            'threshold_value' => $this->alert->threshold_value,
            'unit' => $this->alert->sensor_type === 'dissolved_oxygen'
                ? 'mg/L'
                : '°C',
            'message' => $this->alert->message,
            'url' => route('alerts.show', $this->alert->id),
        ];
    }
}
