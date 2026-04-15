<div class="p-4 md:p-6 max-w-2xl mx-auto space-y-4">

    {{-- Flash notification --}}
    <div x-data="{ show: false, message: '', type: 'success' }"
         x-on:notify.window="show = true; message = $event.detail.message; type = $event.detail.type; setTimeout(() => show = false, 3000)"
         x-show="show" x-transition class="fixed top-4 right-4 z-50">
        <div :class="type === 'success' ? 'bg-green-500' : 'bg-red-500'"
             class="text-white px-4 py-3 rounded-xl shadow-lg text-sm font-semibold" x-text="message"></div>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Configurações</h1>
        <p class="text-sm text-gray-500 mt-0.5">Dados da clínica e automações</p>
    </div>

    <form wire:submit="save" class="space-y-4">

        {{-- Clinic Info --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
            <h2 class="text-sm font-bold text-gray-900">Dados da Clínica</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nome da Clínica</label>
                    <input type="text" wire:model="clinicName" placeholder="Ex: Clínica Dr. Silva"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Telefone</label>
                    <input type="text" wire:model="phone" placeholder="(11) 3333-4444"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">CRM</label>
                    <input type="text" wire:model="crm" placeholder="CRM/SP 123456"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Especialidade</label>
                    <input type="text" wire:model="specialty" placeholder="Ex: Clínica Geral, Cardiologia..."
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        {{-- Automation --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
            <h2 class="text-sm font-bold text-gray-900">Automações</h2>

            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-sm font-semibold text-gray-800">Confirmação automática</p>
                    <p class="text-xs text-gray-500 mt-0.5">Enviar mensagem ao criar nova consulta</p>
                </div>
                <button type="button" wire:click="$toggle('autoConfirm')"
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $autoConfirm ? 'bg-blue-500' : 'bg-gray-300' }}">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $autoConfirm ? 'translate-x-6' : 'translate-x-1' }}"></span>
                </button>
            </div>

            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-sm font-semibold text-gray-800">Lembrete 24h antes</p>
                    <p class="text-xs text-gray-500 mt-0.5">Enviar lembrete um dia antes da consulta</p>
                </div>
                <button type="button" wire:click="$toggle('autoReminder')"
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $autoReminder ? 'bg-blue-500' : 'bg-gray-300' }}">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $autoReminder ? 'translate-x-6' : 'translate-x-1' }}"></span>
                </button>
            </div>

            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-sm font-semibold text-gray-800">Enviar por e-mail</p>
                    <p class="text-xs text-gray-500 mt-0.5">Usa o e-mail cadastrado do paciente para confirmação e lembrete</p>
                </div>
                <button type="button" wire:click="$toggle('notifyByEmail')"
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $notifyByEmail ? 'bg-blue-500' : 'bg-gray-300' }}">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $notifyByEmail ? 'translate-x-6' : 'translate-x-1' }}"></span>
                </button>
            </div>

            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-sm font-semibold text-gray-800">Enviar por WhatsApp</p>
                    <p class="text-xs text-gray-500 mt-0.5">Usa o telefone cadastrado do paciente para confirmação e lembrete</p>
                </div>
                <button type="button" wire:click="$toggle('notifyByWhatsapp')"
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $notifyByWhatsapp ? 'bg-blue-500' : 'bg-gray-300' }}">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $notifyByWhatsapp ? 'translate-x-6' : 'translate-x-1' }}"></span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Template da mensagem de confirmação</label>
                <p class="text-xs text-gray-500 mb-2">Variáveis disponíveis: <code class="bg-gray-100 px-1 rounded">{nome}</code> <code class="bg-gray-100 px-1 rounded">{clinica}</code> <code class="bg-gray-100 px-1 rounded">{data}</code> <code class="bg-gray-100 px-1 rounded">{link}</code> <code class="bg-gray-100 px-1 rounded">{pre_consulta_link}</code></p>
                <textarea wire:model="confirmMessageTemplate" rows="3"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Template da mensagem de lembrete</label>
                <p class="text-xs text-gray-500 mb-2">Variáveis disponíveis: <code class="bg-gray-100 px-1 rounded">{nome}</code> <code class="bg-gray-100 px-1 rounded">{clinica}</code> <code class="bg-gray-100 px-1 rounded">{data}</code></p>
                <textarea wire:model="reminderMessageTemplate" rows="3"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
            <h2 class="text-sm font-bold text-gray-900">Link Público</h2>

            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-sm font-semibold text-gray-800">Agendamento público</p>
                    <p class="text-xs text-gray-500 mt-0.5">Permite que pacientes se cadastrem e solicitem um horário sem login</p>
                </div>
                <button type="button" wire:click="$toggle('publicBookingEnabled')"
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $publicBookingEnabled ? 'bg-blue-500' : 'bg-gray-300' }}">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $publicBookingEnabled ? 'translate-x-6' : 'translate-x-1' }}"></span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Seu link público</label>
                <div class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-700 break-all">
                    {{ $publicBookingUrl }}
                </div>
                <p class="text-xs text-gray-500 mt-2">Compartilhe esse link na bio, no WhatsApp ou nas campanhas da clínica.</p>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-blue-600 text-white px-4 py-3 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
            Salvar Configurações
        </button>
    </form>
</div>
