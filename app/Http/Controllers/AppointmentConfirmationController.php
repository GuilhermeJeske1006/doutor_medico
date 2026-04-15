<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Services\AppointmentService;

class AppointmentConfirmationController extends Controller
{
    public function show(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)
            ->with(['patient', 'user'])
            ->firstOrFail();

        return view('public.confirm', compact('appointment'));
    }

    public function confirm(string $token, AppointmentService $service)
    {
        $appointment = Appointment::where('confirmation_token', $token)->firstOrFail();

        if ($appointment->status === 'scheduled') {
            $service->changeStatus($appointment, 'confirmed');
        }

        return view('public.confirm-success', ['appointment' => $appointment->fresh(['patient', 'user']), 'action' => 'confirmed']);
    }

    public function reschedule(string $token, AppointmentService $service)
    {
        $appointment = Appointment::where('confirmation_token', $token)->firstOrFail();

        if (in_array($appointment->status, ['scheduled', 'confirmed'])) {
            $service->changeStatus($appointment, 'negotiating');
        }

        return view('public.confirm-success', ['appointment' => $appointment->fresh(['patient', 'user']), 'action' => 'reschedule']);
    }
}
