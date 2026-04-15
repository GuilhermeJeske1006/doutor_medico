<?php

namespace App\Services\Notifications;

use App\Models\Appointment;

class AppointmentMessageRenderer
{
    public function confirmation(Appointment $appointment): array
    {
        $appointment = $appointment->loadMissing(['patient', 'user', 'preConsultation']);
        $confirmUrl = route('confirm.show', $appointment->confirmation_token);
        $preConsultationUrl = $appointment->preConsultation
            ? route('pre-consultation.show', $appointment->preConsultation->token)
            : null;

        $data = $this->baseData($appointment) + [
            '{link}' => $confirmUrl,
            '{pre_consulta_link}' => $preConsultationUrl ?? '',
        ];

        $template = $appointment->user->confirm_message_template
            ?: 'Olá {nome}! Sua consulta na {clinica} está agendada para {data}. Confirme sua presença: {link}';

        return [
            'subject' => 'Confirmação de consulta - '.$data['{clinica}'],
            'text' => $this->render($template, $data),
            'confirm_url' => $confirmUrl,
            'pre_consultation_url' => $preConsultationUrl,
            'meta_parameters' => [
                $data['{nome}'],
                $data['{clinica}'],
                $data['{data}'],
                $confirmUrl,
            ],
        ];
    }

    public function requestReceived(Appointment $appointment): array
    {
        $appointment = $appointment->loadMissing(['patient', 'user']);
        $data = $this->baseData($appointment);

        return [
            'subject' => 'Recebemos sua solicitacao - '.$data['{clinica}'],
            'text' => $this->render(
                'Olá {nome}! Recebemos sua solicitação de consulta para {data}. Em breve a clínica vai aprovar ou sugerir um novo horário.',
                $data,
            ),
        ];
    }

    public function preConsultation(Appointment $appointment): array
    {
        $appointment = $appointment->loadMissing(['patient', 'user', 'preConsultation']);

        if (!$appointment->preConsultation) {
            return [];
        }

        $preConsultationUrl = route('pre-consultation.show', $appointment->preConsultation->token);
        $data = $this->baseData($appointment) + [
            '{pre_consulta_link}' => $preConsultationUrl,
        ];

        $text = "Olá {nome}! Para sua consulta na {clinica} em {data}, pedimos que preencha nosso formulário de pré-consulta antes do atendimento: {pre_consulta_link}";

        return [
            'subject'              => 'Formulário de pré-consulta - ' . $data['{clinica}'],
            'text'                 => $this->render($text, $data),
            'pre_consultation_url' => $preConsultationUrl,
            'meta_parameters'      => [
                $data['{nome}'],
                $data['{clinica}'],
                $data['{data}'],
                $preConsultationUrl,
            ],
        ];
    }

    public function reminder(Appointment $appointment): array
    {
        $appointment = $appointment->loadMissing(['patient', 'user']);
        $data = $this->baseData($appointment);

        $template = $appointment->user->reminder_message_template
            ?: 'Lembrete: {nome}, sua consulta na {clinica} está marcada para {data}. Se precisar reagendar, entre em contato.';

        return [
            'subject' => 'Lembrete de consulta - '.$data['{clinica}'],
            'text' => $this->render($template, $data),
            'meta_parameters' => [
                $data['{nome}'],
                $data['{clinica}'],
                $data['{data}'],
            ],
        ];
    }

    public function adminAlert(Appointment $appointment, string $type): array
    {
        $appointment = $appointment->loadMissing(['patient', 'user']);
        $clinicName = $appointment->user->clinic_name ?: $appointment->user->name;

        return match ($type) {
            'patient_confirmed' => [
                'subject' => 'Paciente confirmou a consulta - '.$clinicName,
                'title' => 'Paciente confirmou o horario',
                'message' => "{$appointment->patient->name} confirmou a consulta marcada para {$appointment->date_time->format('d/m/Y \\à\\s H:i')}.",
            ],
            default => [
                'subject' => 'Nova solicitacao de consulta - '.$clinicName,
                'title' => 'Nova solicitacao recebida',
                'message' => "{$appointment->patient->name} solicitou consulta para {$appointment->date_time->format('d/m/Y \\à\\s H:i')}.",
            ],
        };
    }

    private function baseData(Appointment $appointment): array
    {
        $appointment = $appointment->loadMissing(['patient', 'user']);
        $clinicName = $appointment->user->clinic_name ?: $appointment->user->name;

        return [
            '{nome}' => $appointment->patient->name,
            '{clinica}' => $clinicName,
            '{data}' => $appointment->date_time->format('d/m/Y \à\s H:i'),
            '{telefone_clinica}' => $appointment->user->phone ?? '',
        ];
    }

    private function render(string $template, array $data): string
    {
        return strtr($template, $data);
    }
}
