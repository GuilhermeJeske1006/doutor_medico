<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulário Enviado</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm text-center">
        <div class="bg-white rounded-3xl shadow-xl p-8">
            <div class="w-20 h-20 bg-blue-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Obrigado!</h1>
            <p class="text-gray-500 mt-2 text-sm">Seu formulário de pré-consulta foi enviado com sucesso. O médico terá acesso às informações antes da sua consulta.</p>
            <p class="text-xs text-gray-400 mt-4">{{ $preConsultation->appointment->user->clinic_name ?? $preConsultation->appointment->user->name }}</p>
        </div>
    </div>
</body>
</html>
