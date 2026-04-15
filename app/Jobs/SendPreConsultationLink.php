<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\Notifications\AppointmentNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendPreConsultationLink implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Appointment $appointment)
    {
    }

    public function handle(AppointmentNotificationService $notifications): void
    {
        $appointment = $this->appointment->fresh(['patient', 'user', 'preConsultation']);

        if (!$appointment || !$appointment->preConsultation || $appointment->pre_consultation_sent_at) {
            return;
        }

        if ($notifications->sendPreConsultation($appointment)) {
            $appointment->update(['pre_consultation_sent_at' => now()]);
        }
    }
}
