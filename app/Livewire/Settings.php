<?php

namespace App\Livewire;

use Livewire\Component;

class Settings extends Component
{
    public string $clinicName = '';
    public string $phone = '';
    public string $crm = '';
    public string $specialty = '';
    public bool $autoConfirm = true;
    public bool $autoReminder = true;
    public bool $notifyByEmail = true;
    public bool $notifyByWhatsapp = false;
    public bool $publicBookingEnabled = true;
    public string $publicBookingUrl = '';
    public string $confirmMessageTemplate = '';
    public string $reminderMessageTemplate = '';

    public function mount(): void
    {
        $user = auth()->user();
        $this->clinicName             = $user->clinic_name ?? '';
        $this->phone                  = $user->phone ?? '';
        $this->crm                    = $user->crm ?? '';
        $this->specialty              = $user->specialty ?? '';
        $this->autoConfirm            = $user->auto_confirm      ?? true;
        $this->autoReminder           = $user->auto_reminder     ?? true;
        $this->notifyByEmail          = $user->notify_by_email   ?? true;
        $this->notifyByWhatsapp       = $user->notify_by_whatsapp ?? false;
        $this->publicBookingEnabled   = $user->public_booking_enabled ?? true;
        $this->publicBookingUrl       = $user->public_booking_url;
        $this->confirmMessageTemplate = $user->confirm_message_template ?? 'Olá {nome}! Sua consulta na {clinica} está agendada para {data}. Confirme sua presença: {link}';
        $this->reminderMessageTemplate = $user->reminder_message_template ?? 'Lembrete: {nome}, sua consulta na {clinica} está marcada para {data}. Se precisar reagendar, entre em contato.';
    }

    public function save(): void
    {
        $this->validate([
            'clinicName' => 'nullable|max:100',
            'phone'      => 'nullable|max:20',
            'crm'        => 'nullable|max:30',
            'specialty'  => 'nullable|max:60',
            'confirmMessageTemplate' => 'nullable|max:1000',
            'reminderMessageTemplate' => 'nullable|max:1000',
        ]);

        auth()->user()->update([
            'clinic_name'              => $this->clinicName,
            'phone'                    => $this->phone,
            'crm'                      => $this->crm,
            'specialty'                => $this->specialty,
            'auto_confirm'             => $this->autoConfirm,
            'auto_reminder'            => $this->autoReminder,
            'notify_by_email'          => $this->notifyByEmail,
            'notify_by_whatsapp'       => $this->notifyByWhatsapp,
            'public_booking_enabled'   => $this->publicBookingEnabled,
            'confirm_message_template' => $this->confirmMessageTemplate,
            'reminder_message_template' => $this->reminderMessageTemplate,
        ]);

        $this->publicBookingUrl = auth()->user()->fresh()->public_booking_url;

        $this->dispatch('notify', message: 'Configurações salvas!', type: 'success');
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.settings')
            ->layout('layouts.app', ['title' => 'Configurações']);
    }
}
