<x-app-layout>
    <x-slot name="title">Receituário</x-slot>

    <div class="p-4 md:p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Receituário</h1>
                <p class="text-sm text-gray-500">{{ $prescriptions->total() }} receitas emitidas</p>
            </div>
            <a href="{{ route('prescriptions.create') }}"
                class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nova Receita
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            @forelse($prescriptions as $prescription)
            <div class="px-5 py-4 flex items-center justify-between border-b border-gray-50 hover:bg-gray-50 transition-colors last:border-b-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">{{ $prescription->patient->name }}</p>
                        <p class="text-xs text-gray-500">{{ $prescription->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('prescriptions.show', $prescription->id) }}"
                        class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">
                        Ver
                    </a>
                    <a href="{{ route('prescriptions.pdf', $prescription->id) }}" target="_blank"
                        class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-semibold hover:bg-blue-100 transition-colors">
                        PDF
                    </a>
                </div>
            </div>
            @empty
            <div class="p-12 text-center">
                <p class="text-gray-500 text-sm">Nenhuma receita emitida.</p>
                <a href="{{ route('prescriptions.create') }}" class="mt-2 inline-block text-blue-600 text-sm font-semibold hover:underline">
                    Emitir primeira receita →
                </a>
            </div>
            @endforelse
        </div>

        {{ $prescriptions->links() }}
    </div>
</x-app-layout>
