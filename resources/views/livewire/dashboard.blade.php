<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ now()->format('l, d \d\e F \d\e Y') }}</p>
        </div>
        <a href="{{ route('agenda') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nova Consulta
        </a>
    </div>

    {{-- METRIC CARDS --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <button wire:click="filterAgenda('requested')"
            class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md hover:border-orange-200 transition-all text-left group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center group-hover:bg-orange-200 transition-colors">
                    <svg class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400 font-medium">Aguardando</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['requested'] }}</p>
            <p class="text-xs text-gray-500 mt-1 font-medium">Solicitações</p>
        </button>

        <button wire:click="filterAgenda('')"
            class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md hover:border-yellow-200 transition-all text-left group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center group-hover:bg-yellow-200 transition-colors">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400 font-medium">Este mês</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            <p class="text-xs text-gray-500 mt-1 font-medium">Agendamentos</p>
        </button>

        <button wire:click="filterAgenda('attended')"
            class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md hover:border-green-200 transition-all text-left group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center group-hover:bg-green-200 transition-colors">
                    <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-bold {{ $stats['attendance_rate'] >= 80 ? 'text-green-600' : ($stats['attendance_rate'] >= 60 ? 'text-yellow-600' : 'text-red-600') }}">
                    {{ $stats['attendance_rate'] }}%
                </span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['attended'] }}</p>
            <p class="text-xs text-gray-500 mt-1 font-medium">Comparecimentos</p>
        </button>

        <button wire:click="filterAgenda('missed')"
            class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md hover:border-red-200 transition-all text-left group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center group-hover:bg-red-200 transition-colors">
                    <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400 font-medium">Faltas</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['missed'] }}</p>
            <p class="text-xs text-gray-500 mt-1 font-medium">Não compareceram</p>
        </button>

        <button wire:click="filterAgenda('negotiating')"
            class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md hover:border-purple-200 transition-all text-left group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                    <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400 font-medium">Em aberto</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['negotiating'] }}</p>
            <p class="text-xs text-gray-500 mt-1 font-medium">Negociando</p>
        </button>
    </div>

    {{-- ALERTS + CHART ROW --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Alerts --}}
        <div class="space-y-4">
            @if(count($alerts['pending_requests']) > 0)
            <div class="bg-orange-50 border border-orange-200 rounded-2xl p-4">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-orange-800">{{ count($alerts['pending_requests']) }} aguardando aprovação</p>
                </div>
                <div class="space-y-2">
                    @foreach(array_slice($alerts['pending_requests'], 0, 3) as $apt)
                    <div class="flex items-center justify-between bg-white rounded-lg px-3 py-2 border border-orange-100">
                        <div>
                            <p class="text-xs font-semibold text-gray-800">{{ $apt['patient']['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($apt['date_time'])->format('d/m H:i') }}</p>
                        </div>
                        <a href="{{ route('agenda', ['status' => 'requested']) }}" class="text-xs text-orange-600 font-semibold hover:underline">Aprovar</a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if(count($alerts['unconfirmed']) > 0)
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-amber-800">{{ count($alerts['unconfirmed']) }} sem confirmação hoje</p>
                </div>
                <div class="space-y-2">
                    @foreach(array_slice($alerts['unconfirmed'], 0, 3) as $apt)
                    <div class="flex items-center justify-between bg-white rounded-lg px-3 py-2 border border-amber-100">
                        <div>
                            <p class="text-xs font-semibold text-gray-800">{{ $apt['patient']['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($apt['date_time'])->format('H:i') }}</p>
                        </div>
                        <a href="{{ route('agenda') }}" class="text-xs text-amber-600 font-semibold hover:underline">Ver</a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if(count($alerts['today_missed']) > 0)
            <div class="bg-red-50 border border-red-200 rounded-2xl p-4">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-red-800">{{ count($alerts['today_missed']) }} falta(s) hoje</p>
                </div>
                <div class="space-y-2">
                    @foreach(array_slice($alerts['today_missed'], 0, 3) as $apt)
                    <div class="flex items-center justify-between bg-white rounded-lg px-3 py-2 border border-red-100">
                        <div>
                            <p class="text-xs font-semibold text-gray-800">{{ $apt['patient']['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($apt['date_time'])->format('H:i') }}</p>
                        </div>
                        <a href="{{ route('agenda') }}" class="text-xs text-red-600 font-semibold hover:underline">Remarcar</a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if(count($alerts['recent_confirmed']) > 0)
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-blue-800">{{ count($alerts['recent_confirmed']) }} confirmações recentes</p>
                </div>
                <div class="space-y-2">
                    @foreach(array_slice($alerts['recent_confirmed'], 0, 3) as $apt)
                    <div class="flex items-center justify-between bg-white rounded-lg px-3 py-2 border border-blue-100">
                        <div>
                            <p class="text-xs font-semibold text-gray-800">{{ $apt['patient']['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($apt['confirmed_at'])->format('d/m H:i') }}</p>
                        </div>
                        <a href="{{ route('agenda', ['status' => 'confirmed']) }}" class="text-xs text-blue-600 font-semibold hover:underline">Ver</a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if(count($alerts['pending_requests']) === 0 && count($alerts['unconfirmed']) === 0 && count($alerts['recent_confirmed']) === 0 && count($alerts['today_missed']) === 0)
            <div class="bg-green-50 border border-green-200 rounded-2xl p-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-green-800">Tudo em ordem hoje!</p>
                </div>
                <p class="text-xs text-green-700 mt-2">Nenhuma falta ou confirmação pendente.</p>
            </div>
            @endif

            {{-- Quick stats --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm">
                <p class="text-xs font-semibold text-gray-500 mb-3 uppercase tracking-wide">Resumo Geral</p>
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">Total de Pacientes</span>
                        <span class="text-sm font-bold text-gray-900">{{ $totalPatients }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">Solicitações</span>
                        <span class="text-sm font-bold text-orange-600">{{ $stats['requested'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">Confirmados (mês)</span>
                        <span class="text-sm font-bold text-blue-600">{{ $stats['confirmed'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">Agendados</span>
                        <span class="text-sm font-bold text-yellow-600">{{ $stats['scheduled'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">Taxa de comparecimento</span>
                        <span class="text-sm font-bold {{ $stats['attendance_rate'] >= 80 ? 'text-green-600' : 'text-red-600' }}">{{ $stats['attendance_rate'] }}%</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chart --}}
        <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Consultas — Últimos 30 dias</h3>
                    <p class="text-xs text-gray-500">Histórico de agendamentos</p>
                </div>
            </div>
            <div class="h-48">
                <canvas id="appointmentsChart"></canvas>
            </div>
        </div>
    </div>

    {{-- TODAY'S APPOINTMENTS --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-900">Consultas de Hoje</h3>
            <a href="{{ route('agenda') }}" class="text-xs text-blue-600 font-semibold hover:underline">Ver agenda completa →</a>
        </div>

        @if(count($todayAppointments) === 0)
        <div class="px-5 py-8 text-center">
            <p class="text-sm text-gray-500">Nenhuma consulta agendada para hoje.</p>
            <a href="{{ route('agenda') }}" class="mt-2 inline-block text-sm text-blue-600 font-semibold hover:underline">Agendar consulta</a>
        </div>
        @else
        <div class="divide-y divide-gray-50">
            @foreach($todayAppointments as $apt)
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
                $color = $statusColors[$apt['status']] ?? 'bg-gray-100 text-gray-800';
                $label = $statusLabels[$apt['status']] ?? $apt['status'];
            @endphp
            <div class="px-5 py-3 flex items-center justify-between hover:bg-gray-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-12 text-center">
                        <span class="text-sm font-bold text-gray-700">{{ \Carbon\Carbon::parse($apt['date_time'])->format('H:i') }}</span>
                    </div>
                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                        <span class="text-xs font-bold text-gray-600">{{ strtoupper(substr($apt['patient']['name'], 0, 2)) }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $apt['patient']['name'] }}</p>
                        <p class="text-xs text-gray-500">{{ $apt['patient']['phone'] ?? '' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $color }}">
                        {{ $label }}
                    </span>
                    <a href="{{ route('agenda') }}" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('appointmentsChart');
    if (!ctx) return;

    const chartData = @json($chartData);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.date),
            datasets: [{
                label: 'Consultas',
                data: chartData.map(d => d.count),
                backgroundColor: 'rgba(59, 130, 246, 0.15)',
                borderColor: 'rgba(59, 130, 246, 0.8)',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} consulta${ctx.parsed.y !== 1 ? 's' : ''}`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10 }, maxRotation: 45 }
                },
                y: {
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { size: 10 }, stepSize: 1 },
                    beginAtZero: true,
                }
            }
        }
    });
});
</script>
@endpush
