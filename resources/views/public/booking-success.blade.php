<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agendamento solicitado</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-xl rounded-[30px] bg-white p-8 shadow-2xl border border-slate-200">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="mt-6 text-center">
            <h1 class="text-3xl font-bold text-slate-900">Pedido enviado com sucesso</h1>
            <p class="mt-2 text-sm text-slate-500">
                {{ $patient->name }}, seu cadastro foi criado e sua solicitação de consulta já entrou na agenda da clínica.
            </p>
        </div>

        <div class="mt-8 rounded-3xl bg-slate-50 p-5 space-y-3">
            <div class="flex items-center justify-between gap-4">
                <span class="text-sm font-semibold text-slate-600">Clínica</span>
                <span class="text-sm text-slate-900">{{ $user->clinic_name ?? $user->name }}</span>
            </div>
            <div class="flex items-center justify-between gap-4">
                <span class="text-sm font-semibold text-slate-600">Data solicitada</span>
                <span class="text-sm text-slate-900">{{ $appointment->date_time->format('d/m/Y \à\s H:i') }}</span>
            </div>
            <div class="flex items-center justify-between gap-4">
                <span class="text-sm font-semibold text-slate-600">Status inicial</span>
                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">Agendado</span>
            </div>
        </div>

        <p class="mt-6 text-center text-sm text-slate-500">
            Se a clínica estiver com automações ativas, você poderá receber confirmação por e-mail ou WhatsApp.
        </p>
    </div>
</body>
</html>
