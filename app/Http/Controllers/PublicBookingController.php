<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Services\AppointmentService;
use Illuminate\Http\Request;

class PublicBookingController extends Controller
{
    public function show(string $slug)
    {
        $user = User::where('public_booking_slug', $slug)
            ->where('public_booking_enabled', true)
            ->firstOrFail();

        return view('public.booking', [
            'user' => $user,
            'suggestedDate' => now()->addDay()->setHour(9)->setMinute(0)->format('Y-m-d\TH:i'),
        ]);
    }

    public function store(Request $request, string $slug, AppointmentService $appointmentService)
    {
        $user = User::where('public_booking_slug', $slug)
            ->where('public_booking_enabled', true)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|min:3|max:120',
            'phone' => 'required|min:10|max:20',
            'email' => 'nullable|email|max:120',
            'birth_date' => 'nullable|date|before:today',
            'date_time' => 'required|date|after:now',
            'notes' => 'nullable|max:1000',
        ], [
            'name.required' => 'Informe seu nome.',
            'phone.required' => 'Informe seu telefone.',
            'date_time.required' => 'Escolha a data e hora desejadas.',
            'date_time.after' => 'Selecione um horário futuro.',
        ]);

        $patient = Patient::firstOrNew([
            'user_id' => $user->id,
            'phone' => $validated['phone'],
        ]);

        $patient->fill([
            'name' => $validated['name'],
            'email' => $validated['email'] ?: $patient->email,
            'birth_date' => $validated['birth_date'] ?: $patient->birth_date,
            'lead_source' => 'whatsapp',
            'notes' => $validated['notes'] ?: $patient->notes,
            'active' => true,
        ]);
        $patient->save();

        $appointment = $appointmentService->create($user, [
            'patient_id' => $patient->id,
            'date_time' => $validated['date_time'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return view('public.booking-success', compact('user', 'patient', 'appointment'));
    }
}
