<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\Notifications\AppointmentNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendConfirmationNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Appointment $appointment)
    {
    }

    public function handle(AppointmentNotificationService $notifications): void
    {
        $appointment = $this->appointment->fresh(['patient', 'user']);

        if (!$appointment || $appointment->confirmation_sent) {
            return;
        }

        if ($notifications->sendConfirmation($appointment)) {
            $appointment->update(['confirmation_sent' => true]);
        }
    }
}
