<?php

namespace App\Services;

use App\Events\AppointmentCreated;
use App\Events\AppointmentStatusChanged;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\PreConsultation;
use App\Models\User;
use Illuminate\Support\Str;

class AppointmentService
{
    public function create(User $user, array $data): Appointment
    {
        $appointment = Appointment::create([
            'user_id'            => $user->id,
            'patient_id'         => $data['patient_id'],
            'date_time'          => $data['date_time'],
            'status'             => $data['status'] ?? 'requested',
            'notes'              => $data['notes'] ?? null,
            'price'              => $data['price'] ?? null,
            'confirmation_token' => Str::random(32),
        ]);

        // Create pre-consultation form token
        PreConsultation::create([
            'appointment_id' => $appointment->id,
            'token'          => Str::random(32),
        ]);

        event(new AppointmentCreated($appointment));

        return $appointment;
    }

    public function changeStatus(Appointment $appointment, string $newStatus): void
    {
        $oldStatus = $appointment->status;
        $attributes = ['status' => $newStatus];

        if ($newStatus === 'confirmed') {
            $attributes['confirmed_at'] = now();
        }

        if ($newStatus === 'scheduled') {
            $attributes['confirmed_at'] = null;
        }

        $appointment->update($attributes);

        event(new AppointmentStatusChanged($appointment, $oldStatus, $newStatus));
    }

    public function generatePaymentLink(Appointment $appointment): string
    {
        $link = 'https://pay.fake/' . Str::random(16);
        $appointment->update(['payment_link' => $link]);

        return $link;
    }

    public function markAsPaid(Appointment $appointment): void
    {
        $appointment->update(['payment_status' => 'paid']);
    }
}
