<x-mail::message>
# {{ $messageData['title'] }}

{{ $messageData['message'] }}

Paciente: {{ $appointment->patient->name }}  
Telefone: {{ $appointment->patient->phone ?: 'Nao informado' }}  
Horario: {{ $appointment->date_time->format('d/m/Y \à\s H:i') }}

<x-mail::button :url="route('agenda')">
Abrir agenda
</x-mail::button>

Obrigado,<br>
{{ config('app.name') }}
</x-mail::message>
