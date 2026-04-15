<div class="p-4 md:p-6 space-y-4">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('patients.index') }}" class="p-2 rounded-xl hover:bg-gray-100 transition-colors text-gray-500">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $patient->name }}</h1>
            <p class="text-sm text-gray-500">Perfil do Paciente</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Patient Info Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <span class="text-blue-700 text-xl font-bold">{{ strtoupper(substr($patient->name, 0, 2)) }}</span>
                </div>
                <div>
                    <p class="font-bold text-gray-900">{{ $patient->name }}</p>
                    @if($patient->birth_date)
                    <p class="text-sm text-gray-500">{{ $patient->birth_date->age }} anos</p>
                    @endif
                </div>
            </div>

            <div class="space-y-3 text-sm">
                @if($patient->phone)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gray-50 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <span class="text-gray-700">{{ $patient->phone }}</span>
                </div>
                @endif

                @if($patient->email)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gray-50 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-gray-700">{{ $patient->email }}</span>
                </div>
                @endif

                @if($patient->cpf)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gray-50 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                        </svg>
                    </div>
                    <span class="text-gray-700">{{ $patient->cpf }}</span>
                </div>
                @endif

                @if($patient->birth_date)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gray-50 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-gray-700">{{ $patient->birth_date->format('d/m/Y') }}</span>
                </div>
                @endif
            </div>

            @if($patient->notes)
            <div class="bg-amber-50 rounded-xl p-3 border border-amber-100">
                <p class="text-xs font-semibold text-amber-700 mb-1">Observações</p>
                <p class="text-xs text-amber-800">{{ $patient->notes }}</p>
            </div>
            @endif

            <button wire:click="scheduleAppointment"
                class="w-full bg-blue-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">
                Agendar Consulta
            </button>
        </div>

        {{-- Timeline / History --}}
        <div class="lg:col-span-2 space-y-3">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-50">
                    <h3 class="text-sm font-bold text-gray-900">Histórico de Consultas</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $patient->appointments->count() }} consulta(s) no total</p>
                </div>

                @if($patient->appointments->count() === 0)
                <div class="p-8 text-center">
                    <p class="text-sm text-gray-500">Nenhuma consulta registrada.</p>
                </div>
                @else
                <div class="divide-y divide-gray-50">
                    @foreach($patient->appointments as $appointment)
                    @php
                        $statusColors = [
                            'requested'   => 'bg-orange-100 text-orange-800',
                            'scheduled'   => 'bg-yellow-100 text-yellow-800',
                            'confirmed'   => 'bg-blue-100 text-blue-800',
                            'attended'    => 'bg-green-100 text-green-800',
                            'missed'      => 'bg-red-100 text-red-800',
                            'negotiating' => 'bg-purple-100 text-purple-800',
                        ];
                        $statusLabels = [
                            'requested'   => 'Solicitado',
                            'scheduled'   => 'Agendado',
                            'confirmed'   => 'Confirmado',
                            'attended'    => 'Compareceu',
                            'missed'      => 'Faltou',
                            'negotiating' => 'Negociando',
                        ];
                    @endphp
                    <div class="px-5 py-3 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="text-center w-16">
                                <p class="text-xs font-bold text-gray-700">{{ $appointment->date_time->format('d/m') }}</p>
                                <p class="text-xs text-gray-500">{{ $appointment->date_time->format('H:i') }}</p>
                                <p class="text-xs text-gray-400">{{ $appointment->date_time->format('Y') }}</p>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$appointment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                                </span>
                                @if($appointment->notes)
                                <p class="text-xs text-gray-500 mt-0.5 truncate max-w-xs">{{ $appointment->notes }}</p>
                                @endif
                                @if($appointment->price)
                                <p class="text-xs text-gray-500">R$ {{ number_format($appointment->price, 2, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($appointment->prescriptions->count() > 0)
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                                {{ $appointment->prescriptions->count() }} receita(s)
                            </span>
                            @endif
                            @if($appointment->payment_status === 'paid')
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Pago</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
