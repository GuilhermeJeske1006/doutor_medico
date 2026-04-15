<div class="flex flex-col min-h-full">

    {{-- Flash notification --}}
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="show = true; message = $event.detail.message; type = $event.detail.type; setTimeout(() => show = false, 3000)"
        x-show="show" x-transition
        class="fixed top-4 right-4 z-50 pointer-events-none"
    >
        <div :class="type === 'success' ? 'bg-green-500' : (type === 'info' ? 'bg-blue-500' : 'bg-red-500')"
             class="text-white px-4 py-3 rounded-xl shadow-xl text-sm font-semibold flex items-center gap-2 pointer-events-auto">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <span x-text="message"></span>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TOOLBAR STICKY                                                --}}
    {{-- ============================================================ --}}
    @php
        $navDate   = \Carbon\Carbon::parse($selectedDate);
        $ptMonths  = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];
        $ptMonthsS = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];

        if ($view === 'month') {
            $toolbarTitle = $ptMonths[$navDate->month - 1] . ' ' . $navDate->year;
            $prevAction   = 'previousMonth';
            $nextAction   = 'nextMonth';
        } elseif ($view === 'week') {
            $wStart = $navDate->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
            $wEnd   = $navDate->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);
            $toolbarTitle = $wStart->month === $wEnd->month
                ? $wStart->day . '–' . $wEnd->day . ' ' . $ptMonthsS[$wEnd->month - 1] . ' ' . $wEnd->year
                : $wStart->day . ' ' . $ptMonthsS[$wStart->month - 1] . ' – ' . $wEnd->day . ' ' . $ptMonthsS[$wEnd->month - 1] . ' ' . $wEnd->year;
            $prevAction = 'previousWeek';
            $nextAction = 'nextWeek';
        } else {
            $toolbarTitle = $navDate->format('d') . ' de ' . $ptMonths[$navDate->month - 1] . ' de ' . $navDate->year;
            $prevAction   = 'previousDay';
            $nextAction   = 'nextDay';
        }
    @endphp

    <div class="sticky top-0 z-20 bg-white border-b border-gray-200 shadow-sm flex-shrink-0">

        <div class="flex items-center justify-between gap-3 px-4 md:px-6 h-14">

            {{-- Left: nav arrows + title + today --}}
            <div class="flex items-center gap-1">
                <button wire:click="{{ $prevAction }}"
                    class="p-2 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button wire:click="{{ $nextAction }}"
                    class="p-2 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
                <span class="ml-2 text-base font-bold text-gray-900 min-w-[180px]">{{ $toolbarTitle }}</span>
                <button wire:click="goToToday"
                    class="hidden sm:inline-flex ml-2 px-3 py-1.5 text-xs font-semibold rounded-lg border border-gray-200 text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-700 transition-colors">
                    Hoje
                </button>
            </div>

            {{-- Right: view toggle + new button --}}
            <div class="flex items-center gap-2">
                <div class="flex bg-gray-100 rounded-lg p-0.5">
                    <button wire:click="setView('month')"
                        class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all {{ $view === 'month' ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700' }}">
                        Mês
                    </button>
                    <button wire:click="setView('week')"
                        class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all {{ $view === 'week' ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700' }}">
                        Semana
                    </button>
                    <button wire:click="setView('day')"
                        class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all {{ $view === 'day' ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700' }}">
                        Dia
                    </button>
                </div>
                <button wire:click="openCreateModal"
                    class="flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-colors shadow-sm">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="hidden sm:inline">Nova Consulta</span>
                </button>
            </div>
        </div>

        {{-- Day view: filters + search --}}
        @if($view === 'day')
        <div class="px-4 md:px-6 pb-3 border-t border-gray-100 pt-2.5 flex flex-col sm:flex-row gap-2">
            <div class="flex flex-wrap gap-1.5 flex-1">
                <button wire:click="$set('filterStatus', '')"
                    class="px-3 py-1 rounded-full text-xs font-semibold transition-colors {{ $filterStatus === '' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Todos
                </button>
                <button wire:click="$set('filterStatus', 'requested')"
                    class="px-3 py-1 rounded-full text-xs font-semibold transition-colors {{ $filterStatus === 'requested' ? 'bg-orange-500 text-white' : 'bg-orange-50 text-orange-700 hover:bg-orange-100' }}">
                    Solicitado
                </button>
                <button wire:click="$set('filterStatus', 'scheduled')"
                    class="px-3 py-1 rounded-full text-xs font-semibold transition-colors {{ $filterStatus === 'scheduled' ? 'bg-yellow-500 text-white' : 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100' }}">
                    Agendado
                </button>
                <button wire:click="$set('filterStatus', 'confirmed')"
                    class="px-3 py-1 rounded-full text-xs font-semibold transition-colors {{ $filterStatus === 'confirmed' ? 'bg-blue-500 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }}">
                    Confirmado
                </button>
                <button wire:click="$set('filterStatus', 'attended')"
                    class="px-3 py-1 rounded-full text-xs font-semibold transition-colors {{ $filterStatus === 'attended' ? 'bg-green-500 text-white' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                    Compareceu
                </button>
                <button wire:click="$set('filterStatus', 'missed')"
                    class="px-3 py-1 rounded-full text-xs font-semibold transition-colors {{ $filterStatus === 'missed' ? 'bg-red-500 text-white' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
                    Faltou
                </button>
                <button wire:click="$set('filterStatus', 'negotiating')"
                    class="px-3 py-1 rounded-full text-xs font-semibold transition-colors {{ $filterStatus === 'negotiating' ? 'bg-purple-500 text-white' : 'bg-purple-50 text-purple-700 hover:bg-purple-100' }}">
                    Negociando
                </button>
            </div>
            <div class="sm:w-56">
                <input type="text" wire:model.live.debounce.300ms="searchPatient"
                    placeholder="Buscar paciente..."
                    class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        @endif
    </div>

    {{-- ============================================================ --}}
    {{-- MONTH VIEW — preenche a tela toda, linhas distribuídas        --}}
    {{-- ============================================================ --}}
    @if($view === 'month')
    {{-- 57px = altura do toolbar (h-14 = 56px + 1px border) --}}
    {{-- 104px = mobile header (~52px) + bottom nav (~52px)  --}}
    <div class="flex flex-col bg-white h-[calc(100dvh-161px)] md:h-[calc(100dvh-57px)]">

        {{-- Cabeçalho dos dias da semana --}}
        <div class="flex-shrink-0 grid grid-cols-7 border-b border-gray-200 bg-gray-50">
            @foreach([['Seg',false],['Ter',false],['Qua',false],['Qui',false],['Sex',false],['Sáb',true],['Dom',true]] as [$dn,$wknd])
            <div class="py-2 text-center text-[11px] font-bold uppercase tracking-widest {{ $wknd ? 'text-gray-300' : 'text-gray-400' }}">
                {{ $dn }}
            </div>
            @endforeach
        </div>

        {{-- Grade de semanas — distribui o espaço restante igualmente --}}
        <div class="flex-1 min-h-0" style="display:grid; grid-template-rows: repeat({{ count($monthCalendar) }}, 1fr)">
            @foreach($monthCalendar as $week)
            <div class="grid grid-cols-7 border-b border-gray-100 last:border-b-0"
                 style="grid-template-columns: repeat(7, 1fr)">
                @foreach($week as $day)
                @php
                    $ds      = $day['date']->format('Y-m-d');
                    $isWknd  = $day['date']->isWeekend();
                    $count   = $day['appointments']->count();
                    $visible = $day['appointments']->take(4);
                    $extra   = max(0, $count - 4);

                    $evtColor = [
                        'requested'   => 'bg-orange-500 text-white',
                        'scheduled'   => 'bg-amber-400 text-white',
                        'confirmed'   => 'bg-blue-500 text-white',
                        'attended'    => 'bg-emerald-500 text-white',
                        'missed'      => 'bg-red-400 text-white',
                        'negotiating' => 'bg-violet-500 text-white',
                    ];
                @endphp
                <div
                    wire:click="selectDay('{{ $ds }}')"
                    class="group relative flex flex-col border-r border-gray-100 last:border-r-0 overflow-hidden cursor-pointer transition-colors px-1.5 pt-1.5 pb-1
                        {{ !$day['isCurrentMonth'] ? 'bg-gray-50/80' : ($isWknd ? 'bg-slate-50/60' : 'bg-white') }}
                        {{ $day['isSelected'] ? 'ring-2 ring-inset ring-blue-400' : 'hover:bg-blue-50/30' }}"
                >
                    {{-- Número do dia + badge de quantidade --}}
                    <div class="flex items-center justify-between mb-1 flex-shrink-0">
                        @if($day['isToday'])
                            <span class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-[11px] font-bold leading-none flex-shrink-0">
                                {{ $day['date']->day }}
                            </span>
                        @else
                            <span class="text-[12px] font-bold {{ !$day['isCurrentMonth'] ? 'text-gray-300' : ($isWknd ? 'text-gray-400' : 'text-gray-600') }}">
                                {{ $day['date']->day }}
                            </span>
                        @endif

                        {{-- Badge com total de consultas --}}
                        @if($count > 0)
                        <span class="text-[10px] font-bold leading-none px-1.5 py-0.5 rounded-full
                            {{ $day['isCurrentMonth'] ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400' }}">
                            {{ $count }}
                        </span>
                        @endif
                    </div>

                    {{-- Eventos --}}
                    <div class="flex-1 min-h-0 overflow-hidden space-y-[2px]">
                        @foreach($visible as $appt)
                        <div class="flex items-center gap-1 px-1.5 py-[2px] rounded text-[10px] font-semibold leading-tight truncate
                            {{ $evtColor[$appt->status] ?? 'bg-gray-400 text-white' }}">
                            <span class="flex-shrink-0 opacity-80">{{ $appt->date_time->format('H:i') }}</span>
                            <span class="truncate">{{ $appt->patient->name }}</span>
                        </div>
                        @endforeach
                        @if($extra > 0)
                        <div class="px-1 text-[10px] font-semibold text-gray-400 leading-tight">
                            + {{ $extra }} mais
                        </div>
                        @endif
                    </div>

                    {{-- Botão adicionar (hover) --}}
                    <button
                        wire:click.stop="openCreateModal('{{ $ds }}')"
                        class="absolute top-1.5 right-1.5 opacity-0 group-hover:opacity-100 w-5 h-5 rounded bg-blue-100 text-blue-600 hover:bg-blue-200 items-center justify-center transition-all hidden md:flex"
                    >
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                    </button>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- WEEK VIEW                                                     --}}
    {{-- ============================================================ --}}
    @elseif($view === 'week')
    @php $ptWkDays = ['Segunda','Terça','Quarta','Quinta','Sexta','Sábado','Domingo']; @endphp
    <div class="flex flex-col bg-white h-[calc(100dvh-161px)] md:h-[calc(100dvh-57px)]">

        {{-- Cabeçalhos dos dias --}}
        <div class="flex-shrink-0 grid grid-cols-7 border-b border-gray-200 bg-gray-50">
            @foreach($weekDays as $i => $day)
            @php $isWknd = $day['date']->isWeekend(); @endphp
            <div
                wire:click="selectDay('{{ $day['date']->format('Y-m-d') }}')"
                class="py-2.5 px-2 text-center cursor-pointer hover:bg-white/80 transition-colors border-r border-gray-100 last:border-r-0 {{ $day['isSelected'] ? 'bg-blue-50' : '' }}"
            >
                <p class="text-[10px] font-bold uppercase tracking-widest {{ $isWknd ? 'text-gray-300' : 'text-gray-400' }}">
                    {{ $ptWkDays[$i] }}
                </p>
                <div class="mt-1 flex items-center justify-center">
                    @if($day['isToday'])
                        <span class="w-9 h-9 bg-blue-600 text-white rounded-full flex items-center justify-center text-xl font-bold shadow-sm">
                            {{ $day['date']->day }}
                        </span>
                    @else
                        <span class="text-xl font-bold {{ $isWknd ? 'text-gray-300' : ($day['isSelected'] ? 'text-blue-600' : 'text-gray-700') }}">
                            {{ $day['date']->day }}
                        </span>
                    @endif
                </div>
                @if($day['appointments']->count() > 0)
                <span class="inline-block mt-1 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">
                    {{ $day['appointments']->count() }}
                </span>
                @else
                <span class="invisible inline-block mt-1 px-1.5 py-0.5 text-[10px]">0</span>
                @endif
            </div>
            @endforeach
        </div>

        {{-- Colunas de eventos --}}
        <div class="flex-1 min-h-0 grid grid-cols-7 divide-x divide-gray-100 overflow-y-auto">
            @foreach($weekDays as $day)
            @php $isWknd = $day['date']->isWeekend(); @endphp
            <div class="p-2 space-y-1.5 {{ $isWknd ? 'bg-slate-50/60' : '' }}">
                @forelse($day['appointments'] as $appt)
                @php
                    $wStrip = ['requested'=>'bg-orange-500','scheduled'=>'bg-amber-400','confirmed'=>'bg-blue-500','attended'=>'bg-emerald-500','missed'=>'bg-red-400','negotiating'=>'bg-violet-500'][$appt->status] ?? 'bg-gray-300';
                    $wCard  = ['requested'=>'bg-orange-50 text-orange-900','scheduled'=>'bg-amber-50 text-amber-900','confirmed'=>'bg-blue-50 text-blue-900','attended'=>'bg-emerald-50 text-emerald-900','missed'=>'bg-red-50 text-red-900','negotiating'=>'bg-violet-50 text-violet-900'][$appt->status] ?? 'bg-gray-50 text-gray-800';
                @endphp
                <div
                    wire:click="selectDay('{{ $appt->date_time->format('Y-m-d') }}')"
                    class="flex overflow-hidden rounded-lg cursor-pointer hover:shadow-md transition-shadow {{ $wCard }}"
                >
                    <div class="w-1 flex-shrink-0 {{ $wStrip }}"></div>
                    <div class="flex-1 px-2 py-1.5 min-w-0">
                        <p class="text-[11px] font-bold leading-tight">{{ $appt->date_time->format('H:i') }}</p>
                        <p class="text-[11px] truncate opacity-75 mt-0.5 leading-tight">{{ $appt->patient->name }}</p>
                    </div>
                </div>
                @empty
                <div class="flex justify-center pt-4">
                    <button
                        wire:click="openCreateModal('{{ $day['date']->format('Y-m-d') }}')"
                        class="w-7 h-7 rounded-full border-2 border-dashed border-gray-200 hover:border-blue-400 hover:text-blue-500 text-gray-300 flex items-center justify-center transition-colors"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </button>
                </div>
                @endforelse
            </div>
            @endforeach
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- DAY VIEW                                                      --}}
    {{-- ============================================================ --}}
    @else
    <div class="flex-1 p-4 md:p-6">
        <div class="space-y-2 max-w-3xl mx-auto">
            @forelse($appointments as $appointment)
            @php
                $strip = ['requested'=>'bg-orange-500','scheduled'=>'bg-amber-400','confirmed'=>'bg-blue-500','attended'=>'bg-emerald-500','missed'=>'bg-red-400','negotiating'=>'bg-violet-500'][$appointment->status] ?? 'bg-gray-300';
                $badge = ['requested'=>'bg-orange-100 text-orange-800 border-orange-200','scheduled'=>'bg-amber-100 text-amber-800 border-amber-200','confirmed'=>'bg-blue-100 text-blue-800 border-blue-200','attended'=>'bg-emerald-100 text-emerald-800 border-emerald-200','missed'=>'bg-red-100 text-red-800 border-red-200','negotiating'=>'bg-violet-100 text-violet-800 border-violet-200'][$appointment->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                $label = ['requested'=>'Solicitado','scheduled'=>'Agendado','confirmed'=>'Confirmado','attended'=>'Compareceu','missed'=>'Faltou','negotiating'=>'Negociando'][$appointment->status] ?? $appointment->status;
            @endphp
            <div class="flex overflow-hidden bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-1.5 flex-shrink-0 {{ $strip }}"></div>

                <div class="flex-shrink-0 w-16 flex flex-col items-center justify-center py-4 border-r border-gray-50">
                    <span class="text-base font-bold text-gray-700 leading-none">{{ $appointment->date_time->format('H:i') }}</span>
                </div>

                <div class="flex-shrink-0 flex items-center px-4">
                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                        <span class="text-sm font-bold text-gray-600">{{ strtoupper(substr($appointment->patient->name, 0, 2)) }}</span>
                    </div>
                </div>

                <div class="flex-1 min-w-0 py-4 pr-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <p class="text-sm font-bold text-gray-900">{{ $appointment->patient->name }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">{{ $label }}</span>
                        @if($appointment->payment_status === 'paid')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Pago</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 mt-1 flex-wrap">
                        @if($appointment->patient->phone)
                        <span class="text-xs text-gray-400">{{ $appointment->patient->phone }}</span>
                        @endif
                        @if($appointment->price)
                        <span class="text-xs text-gray-400">R$ {{ number_format($appointment->price, 2, ',', '.') }}</span>
                        @endif
                        @if($appointment->notes)
                        <span class="text-xs text-gray-400 italic truncate max-w-xs">{{ $appointment->notes }}</span>
                        @endif
                    </div>
                </div>

                <div class="flex-shrink-0 flex items-center gap-1.5 px-4 flex-wrap justify-end">
                    @if($appointment->status === 'requested')
                        <button wire:click="openApprovalModal({{ $appointment->id }})" class="px-3 py-1.5 bg-orange-500 text-white rounded-lg text-xs font-semibold hover:bg-orange-600 transition-colors">Aprovar horario</button>
                        <button wire:click="changeStatus({{ $appointment->id }}, 'negotiating')" class="px-3 py-1.5 bg-violet-50 text-violet-700 rounded-lg text-xs font-semibold hover:bg-violet-100 transition-colors">Sugerir outro</button>
                    @elseif($appointment->status === 'scheduled')
                        <button wire:click="sendConfirmation({{ $appointment->id }})" class="px-3 py-1.5 bg-blue-500 text-white rounded-lg text-xs font-semibold hover:bg-blue-600 transition-colors">Reenviar confirmação</button>
                        <button wire:click="openApprovalModal({{ $appointment->id }})" class="px-3 py-1.5 bg-amber-50 text-amber-700 rounded-lg text-xs font-semibold hover:bg-amber-100 transition-colors">Ajustar horário</button>
                    @elseif($appointment->status === 'confirmed')
                        <button wire:click="changeStatus({{ $appointment->id }}, 'attended')" class="px-3 py-1.5 bg-emerald-500 text-white rounded-lg text-xs font-semibold hover:bg-emerald-600 transition-colors">Compareceu</button>
                        <button wire:click="changeStatus({{ $appointment->id }}, 'missed')" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-semibold hover:bg-red-100 transition-colors">Faltou</button>
                    @elseif($appointment->status === 'attended')
                        <a href="{{ route('prescriptions.create', ['appointment' => $appointment->id]) }}" class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">Receita</a>
                    @elseif($appointment->status === 'missed')
                        <button wire:click="changeStatus({{ $appointment->id }}, 'negotiating')" class="px-3 py-1.5 bg-violet-50 text-violet-700 rounded-lg text-xs font-semibold hover:bg-violet-100 transition-colors">Remarcar</button>
                    @elseif($appointment->status === 'negotiating')
                        <button wire:click="openApprovalModal({{ $appointment->id }})" class="px-3 py-1.5 bg-amber-50 text-amber-700 rounded-lg text-xs font-semibold hover:bg-amber-100 transition-colors">Definir novo horario</button>
                    @endif

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-300 hover:text-gray-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-transition
                            class="absolute right-0 mt-1 w-44 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-20">
                            <a href="{{ route('patients.show', $appointment->patient_id) }}" class="flex items-center gap-2 px-4 py-2 text-xs text-gray-700 hover:bg-gray-50">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Ver paciente
                            </a>
                            <a href="{{ route('pre-consultation.show', $appointment->preConsultation?->token ?? '#') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-gray-700 hover:bg-gray-50">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Ver pré-consulta
                            </a>
                            <div class="border-t border-gray-50 my-1"></div>
                            <button wire:click="sendConfirmation({{ $appointment->id }})" class="w-full flex items-center gap-2 px-4 py-2 text-xs text-gray-700 hover:bg-blue-50">
                                <svg class="w-3.5 h-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                Enviar confirmação
                            </button>
                            <button wire:click="sendPreConsultation({{ $appointment->id }})" class="w-full flex items-center gap-2 px-4 py-2 text-xs text-gray-700 hover:bg-blue-50">
                                <svg class="w-3.5 h-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Enviar pré-consulta
                            </button>
                            <div class="border-t border-gray-50 my-1"></div>
                            <button wire:click="deleteAppointment({{ $appointment->id }})" onclick="return confirm('Remover esta consulta?')" class="w-full flex items-center gap-2 px-4 py-2 text-xs text-red-500 hover:bg-red-50">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Remover
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            @empty
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-gray-600 text-sm font-semibold">Nenhuma consulta para esta data</p>
                <p class="text-gray-400 text-xs mt-1 mb-4">
                    {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}
                </p>
                <button wire:click="openCreateModal"
                    class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Agendar consulta
                </button>
            </div>
            @endforelse
        </div>
    </div>
    @endif

    @if($showApprovalModal)
    <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="$set('showApprovalModal', false)"></div>
        <div class="relative bg-white w-full sm:max-w-md rounded-t-3xl sm:rounded-2xl shadow-2xl p-6 z-10">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Aprovar consulta</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Confirme o horário final antes de pedir a confirmação do paciente.</p>
                </div>
                <button wire:click="$set('showApprovalModal', false)"
                    class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit="approveAppointment" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Data e hora aprovadas *</label>
                    <input type="datetime-local" wire:model="approvalDateTime"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('approvalDateTime') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="button" wire:click="$set('showApprovalModal', false)"
                        class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 bg-orange-500 text-white rounded-xl text-sm font-semibold hover:bg-orange-600 transition-colors shadow-sm">
                        Aprovar e enviar
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- ============================================================ --}}
    {{-- MODAL NOVA CONSULTA                                           --}}
    {{-- ============================================================ --}}
    @if($showCreateModal)
    <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="$set('showCreateModal', false)"></div>
        <div class="relative bg-white w-full sm:max-w-md rounded-t-3xl sm:rounded-2xl shadow-2xl p-6 z-10"
             x-data x-init="$el.scrollIntoView && $el.parentElement.scrollIntoView()">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Nova Consulta</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Preencha os dados abaixo</p>
                </div>
                <button wire:click="$set('showCreateModal', false)"
                    class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit="saveAppointment" class="space-y-4">
                <div class="flex gap-1 p-1 bg-gray-100 rounded-xl">
                    <button type="button" wire:click="$set('isNewPatient', false)"
                        class="flex-1 py-2 rounded-lg text-xs font-semibold transition-all {{ !$isNewPatient ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700' }}">
                        Paciente Existente
                    </button>
                    <button type="button" wire:click="$set('isNewPatient', true)"
                        class="flex-1 py-2 rounded-lg text-xs font-semibold transition-all {{ $isNewPatient ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700' }}">
                        Novo Paciente
                    </button>
                </div>

                @if(!$isNewPatient)
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Paciente *</label>
                    <select wire:model="patientId" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        <option value="">Selecione o paciente</option>
                        @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                        @endforeach
                    </select>
                    @error('patientId') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                @else
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nome do Paciente *</label>
                    <input type="text" wire:model="newPatientName" placeholder="Nome completo"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('newPatientName') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Data e Hora *</label>
                    <input type="datetime-local" wire:model="dateTime"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('dateTime') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Valor (R$)</label>
                    <input type="number" wire:model="price" placeholder="0,00" step="0.01" min="0"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Observações</label>
                    <textarea wire:model="notes" rows="2" placeholder="Notas sobre a consulta..."
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="button" wire:click="$set('showCreateModal', false)"
                        class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
                        Agendar
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>
