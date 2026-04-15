<x-mail::message>
# Solicitação recebida

{{ $messageData['text'] }}

Você receberá uma nova mensagem assim que a clínica aprovar o horário.

Obrigado,<br>
{{ $appointment->user->clinic_name ?? $appointment->user->name }}
</x-mail::message>
