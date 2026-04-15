<?php

namespace App\Http\Controllers;

use App\Models\PreConsultation;
use Illuminate\Http\Request;

class PreConsultationController extends Controller
{
    public function show(string $token)
    {
        $preConsultation = PreConsultation::where('token', $token)
            ->with(['appointment.patient', 'appointment.user'])
            ->firstOrFail();

        if ($preConsultation->isSubmitted()) {
            return view('public.pre-consultation-done', compact('preConsultation'));
        }

        return view('public.pre-consultation', compact('preConsultation'));
    }

    public function submit(Request $request, string $token)
    {
        $preConsultation = PreConsultation::where('token', $token)
            ->whereNull('submitted_at')
            ->firstOrFail();

        $validated = $request->validate([
            'queixa_principal' => 'required|min:3',
            'medicamentos'     => 'nullable',
            'alergias'         => 'nullable',
            'historico'        => 'nullable',
            'observacoes'      => 'nullable',
        ]);

        $preConsultation->update([
            'answers'      => $validated,
            'submitted_at' => now(),
        ]);

        return view('public.pre-consultation-done', compact('preConsultation'));
    }
}
