<?php

namespace App\Listeners;

use App\Events\AppointmentStatusChanged;
use App\Jobs\SendConfirmationNotification;
use App\Services\Notifications\AppointmentNotificationService;

class NotifyStatusChange
{
    public function __construct(
        private readonly AppointmentNotificationService $notifications,
    ) {
    }

    public function handle(AppointmentStatusChanged $event): void
    {
        $appointment = $event->appointment->fresh(['user', 'patient']);

        if (!$appointment) {
            return;
        }

        if ($event->newStatus === 'scheduled' && $appointment->user->auto_confirm) {
            $appointment->update([
                'confirmation_sent' => false,
                'confirmation_last_sent_at' => null,
                'confirmation_attempts' => 0,
            ]);

            SendConfirmationNotification::dispatch($appointment);
        }

        if ($event->newStatus === 'confirmed') {
            $this->notifications->sendAdminAlert($appointment, 'patient_confirmed');
        }
    }
}
