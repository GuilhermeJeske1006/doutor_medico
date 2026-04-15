<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmar Consulta</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div class="bg-blue-600 px-6 py-8 text-center">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white">Confirmação de Consulta</h1>
                <p class="text-blue-100 mt-1 text-sm">{{ $appointment->user->clinic_name ?? $appointment->user->name }}</p>
            </div>

            <div class="p-6 space-y-4">
                <div class="bg-gray-50 rounded-2xl p-4 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            <span class="text-blue-700 font-bold text-sm">{{ strtoupper(substr($appointment->patient->name, 0, 2)) }}</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">{{ $appointment->patient->name }}</p>
                            <p class="text-xs text-gray-500">Paciente</p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-3 space-y-2">
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="font-semibold text-gray-800">{{ $appointment->date_time->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-semibold text-gray-800">{{ $appointment->date_time->format('H:i') }}h</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="text-gray-600">{{ $appointment->user->name }}</span>
                        </div>
                    </div>
                </div>

                @if($appointment->status === 'requested')
                <div class="bg-orange-50 border border-orange-200 rounded-2xl p-4 text-center">
                    <p class="text-orange-700 font-semibold">Aguardando aprovação da clínica</p>
                    <p class="text-orange-600 text-sm mt-1">Assim que o horário for aprovado ou ajustado, você receberá um novo pedido de confirmação.</p>
                </div>
                @elseif($appointment->status === 'attended' || $appointment->status === 'missed')
                <div class="bg-gray-100 rounded-2xl p-4 text-center">
                    <p class="text-gray-600 text-sm font-medium">Esta consulta já foi finalizada.</p>
                </div>
                @elseif($appointment->status === 'confirmed')
                <div class="bg-green-50 border border-green-200 rounded-2xl p-4 text-center">
                    <p class="text-green-700 font-semibold">✓ Consulta já confirmada!</p>
                    <p class="text-green-600 text-sm mt-1">Você confirmou em {{ $appointment->confirmed_at?->format('d/m/Y \à\s H:i') }}</p>
                </div>
                @elseif($appointment->status === 'negotiating')
                <div class="bg-violet-50 border border-violet-200 rounded-2xl p-4 text-center">
                    <p class="text-violet-700 font-semibold">A clínica está ajustando seu horário</p>
                    <p class="text-violet-600 text-sm mt-1">Você receberá uma nova mensagem assim que houver um novo horário disponível.</p>
                </div>
                @else
                <p class="text-sm text-gray-600 text-center">Você confirma sua presença para esta consulta?</p>

                <div class="grid grid-cols-2 gap-3">
                    <form method="POST" action="{{ route('confirm.confirm', $appointment->confirmation_token) }}">
                        @csrf
                        <button type="submit" class="w-full bg-green-500 text-white px-4 py-3 rounded-xl font-bold text-sm hover:bg-green-600 transition-colors">
                            ✓ Confirmar
                        </button>
                    </form>
                    <form method="POST" action="{{ route('confirm.reschedule', $appointment->confirmation_token) }}">
                        @csrf
                        <button type="submit" class="w-full bg-amber-100 text-amber-700 px-4 py-3 rounded-xl font-bold text-sm hover:bg-amber-200 transition-colors">
                            ↻ Remarcar
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
