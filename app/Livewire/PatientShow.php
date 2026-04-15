<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Patient;
use App\Services\AppointmentService;
use Livewire\Component;

class PatientShow extends Component
{
    public Patient $patient;

    public function mount(int $id): void
    {
        $this->patient = Patient::where('user_id', auth()->id())
            ->with(['appointments' => fn($q) => $q->with('prescriptions')->orderByDesc('date_time')])
            ->findOrFail($id);
    }

    public function scheduleAppointment(): void
    {
        $this->redirect(route('agenda', ['patient' => $this->patient->id]));
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.patient-show')
            ->layout('layouts.app', ['title' => $this->patient->name]);
    }
}
