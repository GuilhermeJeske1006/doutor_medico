<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $action === 'confirmed' ? 'Consulta Confirmada' : 'Remarcação Solicitada' }}</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm text-center">
        <div class="bg-white rounded-3xl shadow-xl p-8">
            @if($action === 'confirmed')
            <div class="w-20 h-20 bg-green-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Confirmado!</h1>
            <p class="text-gray-500 mt-2 text-sm">Sua presença para a consulta do dia <strong>{{ $appointment->date_time->format('d/m/Y') }} às {{ $appointment->date_time->format('H:i') }}h</strong> foi confirmada.</p>
            @else
            <div class="w-20 h-20 bg-amber-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Solicitado!</h1>
            <p class="text-gray-500 mt-2 text-sm">Sua solicitação de remarcação foi recebida. A clínica entrará em contato em breve.</p>
            @endif

            <p class="text-xs text-gray-400 mt-4">{{ $appointment->user->clinic_name ?? $appointment->user->name }}</p>
        </div>
    </div>
</body>
</html>
