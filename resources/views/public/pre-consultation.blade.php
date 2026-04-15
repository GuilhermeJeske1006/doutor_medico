<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pré-Consulta</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen py-8 px-4">
    <div class="max-w-lg mx-auto space-y-6">
        <div class="text-center">
            <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Pré-Consulta</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $preConsultation->appointment->user->clinic_name ?? $preConsultation->appointment->user->name }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <p class="text-sm font-semibold text-gray-700">Paciente: <span class="font-normal text-gray-600">{{ $preConsultation->appointment->patient->name }}</span></p>
            <p class="text-sm font-semibold text-gray-700 mt-1">Data: <span class="font-normal text-gray-600">{{ $preConsultation->appointment->date_time->format('d/m/Y \à\s H:i') }}</span></p>
        </div>

        <form method="POST" action="{{ route('pre-consultation.submit', $preConsultation->token) }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Qual é o motivo da consulta? *</label>
                <textarea name="queixa_principal" required rows="3" placeholder="Descreva sua queixa principal..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('queixa_principal') }}</textarea>
                @error('queixa_principal') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Quais medicamentos você usa atualmente?</label>
                <textarea name="medicamentos" rows="2" placeholder="Ex: Losartana 50mg, Metformina 500mg... ou Nenhum"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('medicamentos') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Possui alguma alergia?</label>
                <input type="text" name="alergias" placeholder="Ex: Penicilina, AAS... ou Nenhuma"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('alergias') }}">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Histórico médico relevante</label>
                <textarea name="historico" rows="2" placeholder="Cirurgias, doenças crônicas, internações..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('historico') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Observações adicionais</label>
                <textarea name="observacoes" rows="2" placeholder="Alguma informação extra que queira compartilhar..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('observacoes') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-3 rounded-xl font-bold text-sm hover:bg-blue-700 transition-colors">
                Enviar Formulário
            </button>
        </form>
    </div>
</body>
</html>
