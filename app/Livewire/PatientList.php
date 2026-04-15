<?php

namespace App\Livewire;

use App\Models\Patient;
use Livewire\Component;
use Livewire\WithPagination;

class PatientList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterSource = '';
    public bool $showForm = false;

    // Form fields
    public ?int $editingId = null;
    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $birthDate = '';
    public string $cpf = '';
    public string $leadSource = 'outro';
    public string $notes = '';
    public string $address = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateForm(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function editPatient(int $id): void
    {
        $patient = Patient::where('user_id', auth()->id())->findOrFail($id);
        $this->editingId  = $patient->id;
        $this->name       = $patient->name;
        $this->phone      = $patient->phone ?? '';
        $this->email      = $patient->email ?? '';
        $this->birthDate  = $patient->birth_date?->format('Y-m-d') ?? '';
        $this->cpf        = $patient->cpf ?? '';
        $this->leadSource = $patient->lead_source;
        $this->notes      = $patient->notes ?? '';
        $this->address    = $patient->address ?? '';
        $this->showForm   = true;
    }

    public function savePatient(): void
    {
        $this->validate([
            'name'        => 'required|min:3',
            'phone'       => 'nullable|min:10',
            'email'       => 'nullable|email',
            'birthDate'   => 'nullable|date',
            'leadSource'  => 'required|in:indicacao,instagram,google,facebook,whatsapp,outro',
        ], [
            'name.required' => 'Nome obrigatório.',
            'name.min'      => 'Nome muito curto.',
            'email.email'   => 'E-mail inválido.',
        ]);

        $data = [
            'user_id'     => auth()->id(),
            'name'        => $this->name,
            'phone'       => $this->phone,
            'email'       => $this->email ?: null,
            'birth_date'  => $this->birthDate ?: null,
            'cpf'         => $this->cpf ?: null,
            'lead_source' => $this->leadSource,
            'notes'       => $this->notes ?: null,
            'address'     => $this->address ?: null,
        ];

        if ($this->editingId) {
            Patient::where('user_id', auth()->id())->findOrFail($this->editingId)->update($data);
        } else {
            Patient::create($data);
        }

        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('notify', message: 'Paciente salvo com sucesso!', type: 'success');
    }

    public function deletePatient(int $id): void
    {
        Patient::where('user_id', auth()->id())->findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Paciente removido.', type: 'info');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'phone', 'email', 'birthDate', 'cpf', 'notes', 'address']);
        $this->leadSource = 'outro';
    }

    public function render(): \Illuminate\View\View
    {
        $patients = Patient::where('user_id', auth()->id())
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
            )
            ->when($this->filterSource, fn($q) => $q->where('lead_source', $this->filterSource))
            ->withCount('appointments')
            ->orderBy('name')
            ->paginate(20);

        return view('livewire.patient-list', compact('patients'))
            ->layout('layouts.app', ['title' => 'Pacientes']);
    }
}
