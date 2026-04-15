<?php

namespace App\Listeners;

use App\Events\AppointmentCreated;
use App\Jobs\SendConfirmationNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAppointmentConfirmation implements ShouldQueue
{
    public function handle(AppointmentCreated $event): void
    {
        $appointment = $event->appointment;
        $user = $appointment->user;

        if ($user->auto_confirm) {
            SendConfirmationNotification::dispatch($appointment);
        }
    }
}
