<div class="p-4 md:p-6 space-y-4">

    {{-- Flash notification --}}
    <div x-data="{ show: false, message: '', type: 'success' }"
         x-on:notify.window="show = true; message = $event.detail.message; type = $event.detail.type; setTimeout(() => show = false, 3000)"
         x-show="show" x-transition class="fixed top-4 right-4 z-50">
        <div :class="type === 'success' ? 'bg-green-500' : 'bg-blue-500'"
             class="text-white px-4 py-3 rounded-xl shadow-lg text-sm font-semibold">
            <span x-text="message"></span>
        </div>
    </div>

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pacientes</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $patients->total() }} pacientes cadastrados</p>
        </div>
        <button wire:click="openCreateForm"
            class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Novo Paciente
        </button>
    </div>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
        <div class="flex-1 relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar por nome, telefone, e-mail..."
                class="w-full border border-gray-200 rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <select wire:model.live="filterSource" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            <option value="">Todas as origens</option>
            <option value="indicacao">Indicação</option>
            <option value="instagram">Instagram</option>
            <option value="google">Google</option>
            <option value="facebook">Facebook</option>
            <option value="whatsapp">WhatsApp</option>
            <option value="outro">Outro</option>
        </select>
    </div>

    {{-- Patient Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
        @forelse($patients as $patient)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-700 text-sm font-bold">{{ strtoupper(substr($patient->name, 0, 2)) }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900 leading-tight">{{ $patient->name }}</p>
                        @php
                            $sourceColors = [
                                'indicacao' => 'bg-green-100 text-green-700',
                                'instagram' => 'bg-pink-100 text-pink-700',
                                'google'    => 'bg-blue-100 text-blue-700',
                                'facebook'  => 'bg-indigo-100 text-indigo-700',
                                'whatsapp'  => 'bg-emerald-100 text-emerald-700',
                                'outro'     => 'bg-gray-100 text-gray-600',
                            ];
                            $sourceLabels = [
                                'indicacao' => 'Indicação',
                                'instagram' => 'Instagram',
                                'google'    => 'Google',
                                'facebook'  => 'Facebook',
                                'whatsapp'  => 'WhatsApp',
                                'outro'     => 'Outro',
                            ];
                        @endphp
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $sourceColors[$patient->lead_source] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $sourceLabels[$patient->lead_source] ?? 'Outro' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <a href="{{ route('patients.show', $patient->id) }}"
                        class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </a>
                    <button wire:click="editPatient({{ $patient->id }})"
                        class="p-1.5 text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </button>
                    <button wire:click="deletePatient({{ $patient->id }})"
                        onclick="return confirm('Remover {{ addslashes($patient->name) }}?')"
                        class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="space-y-1.5">
                @if($patient->phone)
                <div class="flex items-center gap-2 text-xs text-gray-600">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    {{ $patient->phone }}
                </div>
                @endif
                @if($patient->email)
                <div class="flex items-center gap-2 text-xs text-gray-600">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    {{ $patient->email }}
                </div>
                @endif
                @if($patient->birth_date)
                <div class="flex items-center gap-2 text-xs text-gray-600">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $patient->birth_date->format('d/m/Y') }} ({{ $patient->birth_date->age }} anos)
                </div>
                @endif
            </div>

            <div class="mt-3 pt-3 border-t border-gray-50 flex items-center justify-between">
                <span class="text-xs text-gray-500">
                    {{ $patient->appointments_count }} consulta{{ $patient->appointments_count !== 1 ? 's' : '' }}
                </span>
                <a href="{{ route('agenda', ['patient' => $patient->id]) }}"
                    class="text-xs text-blue-600 font-semibold hover:underline">Agendar →</a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-2xl border border-dashed border-gray-200 p-12 text-center">
            <p class="text-gray-500 text-sm font-medium">Nenhum paciente encontrado.</p>
            <button wire:click="openCreateForm" class="mt-2 text-blue-600 text-sm font-semibold hover:underline">
                Cadastrar primeiro paciente →
            </button>
        </div>
        @endforelse
    </div>

    {{ $patients->links() }}

    {{-- PATIENT FORM MODAL --}}
    @if($showForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 z-10 my-4">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold text-gray-900">{{ $editingId ? 'Editar Paciente' : 'Novo Paciente' }}</h2>
                <button wire:click="$set('showForm', false)" class="text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit="savePatient" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nome Completo *</label>
                        <input type="text" wire:model="name" placeholder="Nome do paciente"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Telefone</label>
                        <input type="text" wire:model="phone" placeholder="(11) 99999-0000"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">E-mail</label>
                        <input type="email" wire:model="email" placeholder="email@exemplo.com"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Data de Nascimento</label>
                        <input type="date" wire:model="birthDate"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">CPF</label>
                        <input type="text" wire:model="cpf" placeholder="000.000.000-00"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Como nos conheceu?</label>
                        <select wire:model="leadSource" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                            <option value="indicacao">Indicação</option>
                            <option value="instagram">Instagram</option>
                            <option value="google">Google</option>
                            <option value="facebook">Facebook</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Endereço</label>
                        <input type="text" wire:model="address" placeholder="Endereço completo"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Observações</label>
                        <textarea wire:model="notes" rows="3" placeholder="Alergias, condições especiais, notas..."
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" wire:click="$set('showForm', false)"
                        class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">
                        {{ $editingId ? 'Salvar' : 'Cadastrar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
