<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\Notifications\AppointmentNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendAppointmentReminder implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Appointment $appointment)
    {
    }

    public function handle(AppointmentNotificationService $notifications): void
    {
        $appointment = $this->appointment->fresh(['patient', 'user']);

        if (!$appointment || $appointment->reminder_sent) {
            return;
        }

        if (in_array($appointment->status, ['requested', 'missed', 'attended', 'negotiating'])) {
            return;
        }

        if ($notifications->sendReminder($appointment)) {
            $appointment->update(['reminder_sent' => true]);
        }
    }
}
