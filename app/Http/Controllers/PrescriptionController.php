<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::where('user_id', auth()->id())
            ->with('patient')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function show(Prescription $prescription)
    {
        abort_if($prescription->user_id !== auth()->id(), 403);
        $prescription->load(['patient', 'appointment', 'user']);

        return view('prescriptions.show', compact('prescription'));
    }

    public function pdf(Prescription $prescription)
    {
        abort_if($prescription->user_id !== auth()->id(), 403);
        $prescription->load(['patient', 'appointment', 'user']);

        $pdf = Pdf::loadView('prescriptions.pdf', compact('prescription'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("receita-{$prescription->id}.pdf");
    }
}
