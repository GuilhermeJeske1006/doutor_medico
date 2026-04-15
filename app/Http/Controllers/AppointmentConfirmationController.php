<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentConfirmationController extends Controller
{
    public function show(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)
            ->with(['patient', 'user'])
            ->firstOrFail();

        return view('public.confirm', compact('appointment'));
    }

    public function confirm(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)->firstOrFail();

        if (in_array($appointment->status, ['scheduled', 'confirmed'])) {
            $appointment->update([
                'status'       => 'confirmed',
                'confirmed_at' => now(),
            ]);
        }

        return view('public.confirm-success', ['appointment' => $appointment->fresh(['patient', 'user']), 'action' => 'confirmed']);
    }

    public function reschedule(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)->firstOrFail();

        if (in_array($appointment->status, ['scheduled', 'confirmed'])) {
            $appointment->update(['status' => 'negotiating']);
        }

        return view('public.confirm-success', ['appointment' => $appointment->fresh(['patient', 'user']), 'action' => 'reschedule']);
    }
}
