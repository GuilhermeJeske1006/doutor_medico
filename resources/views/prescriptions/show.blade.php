<x-app-layout>
    <x-slot name="title">Receita #{{ $prescription->id }}</x-slot>

    <div class="p-4 md:p-6 max-w-2xl mx-auto space-y-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('prescriptions.index') }}" class="p-2 rounded-xl hover:bg-gray-100 text-gray-500">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-gray-900">Receita #{{ $prescription->id }}</h1>
                <p class="text-sm text-gray-500">{{ $prescription->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <a href="{{ route('prescriptions.pdf', $prescription->id) }}" target="_blank"
                class="inline-flex items-center gap-2 bg-red-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-red-600 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Baixar PDF
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                <div>
                    <p class="font-bold text-gray-900">{{ $prescription->user->clinic_name ?? $prescription->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $prescription->user->specialty ?? '' }}</p>
                    @if($prescription->crm)
                    <p class="text-xs text-gray-400">{{ $prescription->crm }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-gray-700">Paciente</p>
                    <p class="text-gray-900">{{ $prescription->patient->name }}</p>
                    @if($prescription->appointment)
                    <p class="text-xs text-gray-500">Consulta: {{ $prescription->appointment->date_time->format('d/m/Y') }}</p>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Prescrição</p>
                <div class="bg-gray-50 rounded-xl p-4">
                    <pre class="text-sm text-gray-800 whitespace-pre-wrap font-sans leading-relaxed">{{ $prescription->content }}</pre>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-500">Emitido por {{ $prescription->doctor_name ?? $prescription->user->name }}</p>
                @if($prescription->crm)
                <p class="text-xs text-gray-400">{{ $prescription->crm }}</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
