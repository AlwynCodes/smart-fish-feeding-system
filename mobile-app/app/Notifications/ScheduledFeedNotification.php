<?php

namespace App\Notifications;

use App\Models\MobileFeedEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ScheduledFeedNotification extends Notification
{
    use Queueable;

    public function __construct(public MobileFeedEvent $event) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $completed = $this->event->result === 'completed';

        return [
            'feed_event_id' => $this->event->id,
            'title' => $completed ? 'Scheduled feeding completed' : 'Scheduled feeding failed',
            'message' => $completed
                ? "{$this->event->portion_g} g was dispensed successfully."
                : 'The feeder could not complete the scheduled feeding.',
            'device_id' => $this->event->device_id,
            'portion_g' => $this->event->portion_g,
            'result' => $this->event->result,
            'scheduled_for' => $this->event->scheduled_for?->toIso8601String(),
        ];
    }
}
