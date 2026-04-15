<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Prescription;
use Livewire\Component;

class PrescriptionForm extends Component
{
    public ?int $appointmentId = null;
    public ?int $patientId = null;
    public string $content = '';
    public string $doctorName = '';
    public string $crm = '';

    public function mount(?int $appointment = null): void
    {
        $this->appointmentId = $appointment;

        if ($appointment) {
            $apt = Appointment::where('user_id', auth()->id())->with('patient')->findOrFail($appointment);
            $this->patientId = $apt->patient_id;
        }

        $this->doctorName = auth()->user()->name;
        $this->crm        = auth()->user()->crm ?? '';
    }

    public function getPatientsProperty()
    {
        return Patient::where('user_id', auth()->id())->orderBy('name')->get(['id', 'name']);
    }

    public function save(): void
    {
        $this->validate([
            'content'   => 'required|min:10',
            'patientId' => 'required',
        ], [
            'content.required'   => 'Conteúdo da receita obrigatório.',
            'content.min'        => 'Receita muito curta.',
            'patientId.required' => 'Selecione um paciente.',
        ]);

        $prescription = Prescription::create([
            'user_id'        => auth()->id(),
            'patient_id'     => $this->patientId,
            'appointment_id' => $this->appointmentId,
            'content'        => $this->content,
            'doctor_name'    => $this->doctorName,
            'crm'            => $this->crm,
        ]);

        $this->redirect(route('prescriptions.show', $prescription->id));
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.prescription-form', [
            'patients'    => $this->patients,
            'appointment' => $this->appointmentId
                ? Appointment::with('patient')->find($this->appointmentId)
                : null,
        ])->layout('layouts.app', ['title' => 'Nova Receita']);
    }
}
