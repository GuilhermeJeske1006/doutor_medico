<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agendar Consulta — {{ $user->clinic_name ?? $user->name }}</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .input-field {
            width: 100%;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            color: #1e293b;
            background: #f8fafc;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
            outline: none;
        }
        .input-field:focus {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14,165,233,0.15);
            background: #ffffff;
        }
        .sidebar-bg {
            background: linear-gradient(160deg, #0f172a 0%, #1e3a5f 60%, #0c4a6e 100%);
        }
    </style>
</head>
<body class="h-screen overflow-hidden bg-slate-50 flex flex-col lg:flex-row">

    {{-- ── LEFT PANEL ──────────────────────────────────────────── --}}
    <aside class="sidebar-bg lg:w-[42%] xl:w-[38%] flex-shrink-0 flex flex-col justify-between
                  px-8 py-10 lg:px-12 lg:py-14 text-white
                  lg:h-full overflow-y-auto
                  max-lg:py-8 max-lg:max-h-64">

        <div>
            {{-- Badge --}}
            <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-500/20 px-3.5 py-1 text-xs font-semibold uppercase tracking-widest text-sky-300 ring-1 ring-sky-500/30">
                <svg class="h-3 w-3 fill-sky-400" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4"/></svg>
                Agendamento Online
            </span>

            <h1 class="mt-6 text-3xl lg:text-4xl xl:text-5xl font-extrabold leading-tight tracking-tight">
                {{ $user->clinic_name ?? $user->name }}
            </h1>
            <p class="mt-4 text-sm lg:text-base leading-relaxed text-slate-300 max-w-sm">
                Preencha seus dados para solicitar um horário. Assim que confirmada, você receberá as instruções pelo canal informado.
            </p>

            {{-- Info card --}}
            <div class="mt-8 lg:mt-10 rounded-2xl bg-white/8 ring-1 ring-white/10 divide-y divide-white/10">
                <div class="px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Profissional</p>
                    <p class="mt-1 text-base font-semibold text-white">{{ $user->name }}</p>
                </div>
                @if($user->specialty)
                <div class="px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Especialidade</p>
                    <p class="mt-1 text-sm text-slate-200">{{ $user->specialty }}</p>
                </div>
                @endif
                @if($user->phone)
                <div class="px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Contato</p>
                    <p class="mt-1 text-sm text-slate-200">{{ $user->phone }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Bottom trust --}}
        <div class="hidden lg:flex items-center gap-3 mt-12 text-slate-500 text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.657 1.343-3 3-3s3 1.343 3 3v1H9v-1c0-1.657 1.343-3 3-3s3 1.343 3 3z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11V9a7 7 0 0114 0v2"/><rect width="14" height="10" x="5" y="11" rx="2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg>
            Seus dados são protegidos e usados apenas para o agendamento.
        </div>
    </aside>

    {{-- ── RIGHT PANEL (form) ──────────────────────────────────── --}}
    <main class="flex-1 overflow-y-auto bg-white flex items-start justify-center px-6 py-10 lg:px-12 lg:py-14">
        <div class="w-full max-w-xl">

            <div class="mb-8">
                <h2 class="text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight">Solicitar consulta</h2>
                <p class="mt-1.5 text-sm text-slate-500">Leva menos de 1 minuto para preencher.</p>
            </div>

            @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <strong class="font-semibold">Corrija os erros abaixo:</strong>
                <ul class="mt-1 list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('public.booking.store', $user->public_booking_slug) }}" class="space-y-5">
                @csrf

                {{-- Nome --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nome completo <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Seu nome completo"
                        class="input-field @error('name') border-red-400 @enderror">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- WhatsApp + E-mail --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="(00) 00000-0000"
                            class="input-field @error('phone') border-red-400 @enderror">
                        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">E-mail</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="voce@email.com"
                            class="input-field @error('email') border-red-400 @enderror">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Nascimento + Data/hora --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Data de nascimento</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                            class="input-field @error('birth_date') border-red-400 @enderror">
                        @error('birth_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Data e hora desejadas <span class="text-red-500">*</span></label>
                        <input type="datetime-local" name="date_time" value="{{ old('date_time', $suggestedDate) }}" required
                            class="input-field @error('date_time') border-red-400 @enderror">
                        @error('date_time') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Observações --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Observações</label>
                    <textarea name="notes" rows="4" placeholder="Motivo da consulta, preferências de horário ou outras informações relevantes."
                        class="input-field resize-none @error('notes') border-red-400 @enderror">{{ old('notes') }}</textarea>
                    @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full rounded-xl bg-sky-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm
                           transition hover:bg-sky-700 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2">
                    Solicitar agendamento
                </button>

                <p class="text-center text-xs text-slate-400 leading-5">
                    Seus dados são usados apenas para cadastrar seu atendimento e permitir o contato da clínica.
                </p>
            </form>
        </div>
    </main>

</body>
</html>
