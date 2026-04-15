<?php

namespace App\Services\Notifications;

use App\Mail\AppointmentConfirmationMail;
use App\Mail\AppointmentPreConsultationMail;
use App\Mail\AppointmentReminderMail;
use App\Models\Appointment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AppointmentNotificationService
{
    public function __construct(
        private readonly AppointmentMessageRenderer $renderer,
        private readonly WhatsAppService $whatsApp,
    ) {
    }

    public function sendConfirmation(Appointment $appointment): bool
    {
        $payload = $this->renderer->confirmation($appointment);

        return $this->deliver($appointment, 'confirmation', $payload);
    }

    public function sendPreConsultation(Appointment $appointment): bool
    {
        $payload = $this->renderer->preConsultation($appointment);

        if (empty($payload)) {
            return false;
        }

        return $this->deliver($appointment, 'pre_consultation', $payload);
    }

    public function sendReminder(Appointment $appointment): bool
    {
        $payload = $this->renderer->reminder($appointment);

        return $this->deliver($appointment, 'reminder', $payload);
    }

    private function deliver(Appointment $appointment, string $type, array $payload): bool
    {
        $appointment = $appointment->fresh(['patient', 'user', 'preConsultation']);

        if (!$appointment) {
            return false;
        }

        $delivered = false;

        if ($appointment->user->notify_by_email && filled($appointment->patient->email)) {
            $delivered = $this->sendMail($appointment, $type, $payload) || $delivered;
        }

        if ($appointment->user->notify_by_whatsapp && filled($appointment->patient->phone)) {
            $delivered = $this->whatsApp->sendAppointmentMessage(
                $appointment->patient->phone,
                $type,
                $payload['text'],
                $payload['meta_parameters'],
            ) || $delivered;
        }

        if (!$delivered) {
            Log::info('Nenhum canal de notificacao disponivel para a consulta.', [
                'appointment_id' => $appointment->id,
                'type' => $type,
                'patient_email' => $appointment->patient->email,
                'patient_phone' => $appointment->patient->phone,
            ]);
        }

        return $delivered;
    }

    private function sendMail(Appointment $appointment, string $type, array $payload): bool
    {
        try {
            $mailable = match ($type) {
                'confirmation'     => new AppointmentConfirmationMail($appointment, $payload),
                'pre_consultation' => new AppointmentPreConsultationMail($appointment, $payload),
                default            => new AppointmentReminderMail($appointment, $payload),
            };

            Mail::to($appointment->patient->email)->send($mailable);

            return true;
        } catch (Throwable $exception) {
            Log::error('Falha ao enviar e-mail da consulta.', [
                'appointment_id' => $appointment->id,
                'type' => $type,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
