<?php

namespace App\Livewire;

use App\Jobs\SendConfirmationNotification;
use App\Jobs\SendPreConsultationLink;
use App\Models\Appointment;
use App\Models\Patient;
use App\Services\AppointmentService;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Agenda extends Component
{
    use WithPagination;

    public string $selectedDate = '';
    public string $filterStatus = '';
    public string $searchPatient = '';
    public string $view = 'month';
    public bool $showCreateModal = false;
    public bool $showApprovalModal = false;

    // Form fields
    public int|string $patientId = '';
    public string $dateTime = '';
    public string $notes = '';
    public string $price = '';
    public string $newPatientName = '';
    public bool $isNewPatient = false;
    public int|string $approvalAppointmentId = '';
    public string $approvalDateTime = '';

    protected $queryString = ['filterStatus', 'selectedDate', 'view'];

    public function mount(): void
    {
        $this->selectedDate = request('date', today()->toDateString());
        $this->filterStatus = request('status', '');
        $this->view         = request('view', 'month');
    }

    public function getAppointmentsProperty()
    {
        return Appointment::where('user_id', auth()->id())
            ->whereDate('date_time', $this->selectedDate)
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->searchPatient, fn($q) => $q->whereHas('patient', fn($q2) =>
                $q2->where('name', 'like', "%{$this->searchPatient}%")
            ))
            ->with('patient')
            ->orderBy('date_time')
            ->get();
    }

    public function getPatientsProperty()
    {
        return Patient::where('user_id', auth()->id())
            ->where('active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'phone']);
    }

    public function getMonthCalendarProperty(): array
    {
        $date  = Carbon::parse($this->selectedDate);
        $start = $date->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $end   = $date->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $appointments = Appointment::where('user_id', auth()->id())
            ->whereBetween('date_time', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->with('patient')
            ->orderBy('date_time')
            ->get()
            ->groupBy(fn($a) => $a->date_time->format('Y-m-d'));

        $weeks   = [];
        $current = $start->copy();

        while ($current <= $end) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $dateKey = $current->format('Y-m-d');
                $week[]  = [
                    'date'           => $current->copy(),
                    'isCurrentMonth' => $current->month === $date->month,
                    'isToday'        => $current->isToday(),
                    'isSelected'     => $dateKey === $this->selectedDate,
                    'appointments'   => $appointments->get($dateKey, collect()),
                ];
                $current->addDay();
            }
            $weeks[] = $week;
        }

        return $weeks;
    }

    public function getWeekDaysProperty(): array
    {
        $date  = Carbon::parse($this->selectedDate);
        $start = $date->copy()->startOfWeek(Carbon::MONDAY);

        $appointments = Appointment::where('user_id', auth()->id())
            ->whereBetween('date_time', [
                $start->copy()->startOfDay(),
                $start->copy()->addDays(6)->endOfDay(),
            ])
            ->with('patient')
            ->orderBy('date_time')
            ->get()
            ->groupBy(fn($a) => $a->date_time->format('Y-m-d'));

        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $day     = $start->copy()->addDays($i);
            $dateKey = $day->format('Y-m-d');
            $days[]  = [
                'date'         => $day,
                'isToday'      => $day->isToday(),
                'isSelected'   => $dateKey === $this->selectedDate,
                'appointments' => $appointments->get($dateKey, collect()),
            ];
        }

        return $days;
    }

    public function setView(string $view): void
    {
        $this->view = $view;
    }

    public function selectDay(string $date): void
    {
        $this->selectedDate = $date;
        $this->view         = 'day';
    }

    public function previousMonth(): void
    {
        $this->selectedDate = Carbon::parse($this->selectedDate)->subMonthNoOverflow()->toDateString();
        $this->resetPage();
    }

    public function nextMonth(): void
    {
        $this->selectedDate = Carbon::parse($this->selectedDate)->addMonthNoOverflow()->toDateString();
        $this->resetPage();
    }

    public function previousWeek(): void
    {
        $this->selectedDate = Carbon::parse($this->selectedDate)->subWeek()->toDateString();
        $this->resetPage();
    }

    public function nextWeek(): void
    {
        $this->selectedDate = Carbon::parse($this->selectedDate)->addWeek()->toDateString();
        $this->resetPage();
    }

    public function changeStatus(int $appointmentId, string $status): void
    {
        $appointment = Appointment::where('user_id', auth()->id())->findOrFail($appointmentId);
        app(AppointmentService::class)->changeStatus($appointment, $status);
        $this->dispatch('notify', message: 'Status atualizado com sucesso!', type: 'success');
    }

    public function openCreateModal(?string $date = null): void
    {
        $this->reset(['patientId', 'notes', 'price', 'newPatientName', 'isNewPatient']);
        $baseDate       = $date ?? $this->selectedDate;
        $this->dateTime = Carbon::parse($baseDate)->setHour(8)->setMinute(0)->format('Y-m-d\TH:i');
        $this->showCreateModal = true;
    }

    public function saveAppointment(AppointmentService $service): void
    {
        $this->validate([
            'dateTime'       => 'required|date',
            'patientId'      => 'required_if:isNewPatient,false',
            'newPatientName' => 'required_if:isNewPatient,true|min:3',
            'price'          => 'nullable|numeric|min:0',
        ], [
            'patientId.required_if'      => 'Selecione um paciente.',
            'newPatientName.required_if' => 'Informe o nome do paciente.',
            'dateTime.required'          => 'Informe a data e hora.',
        ]);

        $patientId = $this->patientId;

        if ($this->isNewPatient) {
            $patient = Patient::create([
                'user_id'     => auth()->id(),
                'name'        => $this->newPatientName,
                'lead_source' => 'outro',
            ]);
            $patientId = $patient->id;
        }

        $service->create(auth()->user(), [
            'patient_id' => $patientId,
            'date_time'  => $this->dateTime,
            'notes'      => $this->notes,
            'price'      => $this->price ?: null,
            'status'     => 'scheduled',
        ]);

        $this->showCreateModal = false;
        $this->dispatch('notify', message: 'Consulta agendada com sucesso!', type: 'success');
    }

    public function sendConfirmation(int $id): void
    {
        $appointment = Appointment::where('user_id', auth()->id())->findOrFail($id);

        if ($appointment->status !== 'scheduled') {
            $this->dispatch('notify', message: 'A confirmação só pode ser enviada para consultas já aprovadas.', type: 'error');
            return;
        }

        $appointment->update(['confirmation_sent' => false]); // permite reenvio
        SendConfirmationNotification::dispatch($appointment);
        $this->dispatch('notify', message: 'Confirmação enviada!', type: 'success');
    }

    public function openApprovalModal(int $id): void
    {
        $appointment = Appointment::where('user_id', auth()->id())->findOrFail($id);
        $this->approvalAppointmentId = $appointment->id;
        $this->approvalDateTime = $appointment->date_time->format('Y-m-d\TH:i');
        $this->showApprovalModal = true;
    }

    public function approveAppointment(AppointmentService $service): void
    {
        $this->validate([
            'approvalDateTime' => 'required|date|after:now',
        ], [
            'approvalDateTime.required' => 'Informe a data e hora aprovadas.',
            'approvalDateTime.after' => 'Escolha um horário futuro para aprovação.',
        ]);

        $appointment = Appointment::where('user_id', auth()->id())->findOrFail($this->approvalAppointmentId);

        $appointment->update([
            'date_time' => $this->approvalDateTime,
        ]);

        $service->changeStatus($appointment, 'scheduled');

        $this->showApprovalModal = false;
        $this->dispatch('notify', message: 'Horário aprovado e enviado para confirmação do paciente.', type: 'success');
    }

    public function sendPreConsultation(int $id): void
    {
        $appointment = Appointment::where('user_id', auth()->id())
            ->with('preConsultation')
            ->findOrFail($id);

        if (!$appointment->preConsultation) {
            $this->dispatch('notify', message: 'Esta consulta não tem pré-consulta vinculada.', type: 'error');
            return;
        }

        SendPreConsultationLink::dispatch($appointment);
        $this->dispatch('notify', message: 'Link de pré-consulta enviado!', type: 'success');
    }

    public function deleteAppointment(int $id): void
    {
        Appointment::where('user_id', auth()->id())->findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Consulta removida.', type: 'info');
    }

    public function previousDay(): void
    {
        $this->selectedDate = Carbon::parse($this->selectedDate)->subDay()->toDateString();
        $this->resetPage();
    }

    public function nextDay(): void
    {
        $this->selectedDate = Carbon::parse($this->selectedDate)->addDay()->toDateString();
        $this->resetPage();
    }

    public function goToToday(): void
    {
        $this->selectedDate = today()->toDateString();
        $this->resetPage();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.agenda', [
            'appointments'  => $this->view === 'day'   ? $this->appointments  : collect(),
            'patients'      => $this->patients,
            'monthCalendar' => $this->view === 'month' ? $this->monthCalendar : [],
            'weekDays'      => $this->view === 'week'  ? $this->weekDays      : [],
        ])->layout('layouts.app', ['title' => 'Agenda']);
    }
}
