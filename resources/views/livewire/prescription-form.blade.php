<div class="p-4 md:p-6 max-w-2xl mx-auto space-y-4">

    {{-- Flash notification --}}
    <div x-data="{ show: false, message: '', type: 'success' }"
         x-on:notify.window="show = true; message = $event.detail.message; type = $event.detail.type; setTimeout(() => show = false, 3000)"
         x-show="show" x-transition class="fixed top-4 right-4 z-50">
        <div :class="type === 'success' ? 'bg-green-500' : 'bg-red-500'"
             class="text-white px-4 py-3 rounded-xl shadow-lg text-sm font-semibold" x-text="message"></div>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('prescriptions.index') }}" class="p-2 rounded-xl hover:bg-gray-100 text-gray-500 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Nova Receita</h1>
            @if($appointment)
            <p class="text-sm text-gray-500">Para {{ $appointment->patient->name }} — {{ $appointment->date_time->format('d/m/Y H:i') }}</p>
            @endif
        </div>
    </div>

    <form wire:submit="save" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">

        @if(!$appointmentId)
        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Paciente *</label>
            <select wire:model="patientId" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="">Selecione o paciente</option>
                @foreach($patients as $patient)
                <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                @endforeach
            </select>
            @error('patientId') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Médico Responsável</label>
                <input type="text" wire:model="doctorName"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">CRM</label>
                <input type="text" wire:model="crm" placeholder="CRM/SP 000000"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Conteúdo da Receita *</label>
            <textarea wire:model="content" rows="12"
                placeholder="Prescreva medicamentos, dosagens, orientações...

Exemplo:
1. Losartana 50mg — 1 comprimido 1x ao dia
2. Atenolol 25mg — 1 comprimido 1x ao dia

Orientações: manter dieta com baixo teor de sódio, monitorar pressão arterial diariamente."
                class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none font-mono"></textarea>
            @error('content') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <a href="{{ route('prescriptions.index') }}"
                class="flex-1 text-center px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-colors">
                Cancelar
            </a>
            <button type="submit"
                class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">
                Salvar e Ver Receita
            </button>
        </div>
    </form>
</div>
