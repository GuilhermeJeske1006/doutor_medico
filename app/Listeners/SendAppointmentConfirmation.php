<?php

namespace App\Listeners;

use App\Events\AppointmentCreated;
use App\Jobs\SendConfirmationNotification;
use App\Services\Notifications\AppointmentNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAppointmentConfirmation implements ShouldQueue
{
    public function __construct(private AppointmentNotificationService $notifications) {}

    public function handle(AppointmentCreated $event): void
    {
        $appointment = $event->appointment->fresh(['user', 'patient']);

        if (!$appointment) {
            return;
        }

        if ($appointment->status === 'requested') {
            $this->notifications->sendRequestReceived($appointment);
            $this->notifications->sendAdminAlert($appointment, 'request_created');

            return;
        }

        if ($appointment->status === 'scheduled' && $appointment->user->auto_confirm) {
            SendConfirmationNotification::dispatch($appointment);
        }
    }
}
