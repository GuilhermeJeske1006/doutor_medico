<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Receita #{{ $prescription->id }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11pt; color: #333; padding: 30px; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 15px; margin-bottom: 20px; }
        .header-title { font-size: 18pt; font-weight: bold; color: #1d4ed8; }
        .header-sub { font-size: 9pt; color: #666; }
        .section-title { font-size: 8pt; text-transform: uppercase; letter-spacing: 1px; color: #888; margin-bottom: 5px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        .info-box { background: #f8f9fa; border-radius: 6px; padding: 12px; }
        .info-label { font-size: 8pt; color: #888; margin-bottom: 2px; }
        .info-value { font-size: 10pt; font-weight: bold; }
        .prescription-box { background: #f8f9fa; border-left: 4px solid #2563eb; border-radius: 6px; padding: 20px; min-height: 200px; margin-bottom: 30px; }
        .prescription-text { white-space: pre-wrap; line-height: 1.7; font-size: 11pt; }
        .footer { border-top: 1px solid #ddd; padding-top: 15px; margin-top: 20px; }
        .signature-line { border-bottom: 1px solid #333; width: 250px; margin: 40px 0 5px; }
        .signature-name { font-size: 9pt; color: #555; }
        .date-info { font-size: 9pt; color: #888; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <p class="header-title">{{ $prescription->user->clinic_name ?? $prescription->user->name }}</p>
        <p class="header-sub">
            {{ $prescription->user->specialty ?? 'Medicina' }}
            @if($prescription->crm) — {{ $prescription->crm }} @endif
        </p>
    </div>

    <div class="info-grid">
        <div class="info-box">
            <p class="info-label">Paciente</p>
            <p class="info-value">{{ $prescription->patient->name }}</p>
            @if($prescription->patient->birth_date)
            <p style="font-size:9pt;color:#666;">{{ $prescription->patient->birth_date->format('d/m/Y') }} ({{ $prescription->patient->birth_date->age }} anos)</p>
            @endif
        </div>
        <div class="info-box">
            <p class="info-label">Data da Receita</p>
            <p class="info-value">{{ $prescription->created_at->format('d/m/Y') }}</p>
            @if($prescription->appointment)
            <p style="font-size:9pt;color:#666;">Consulta: {{ $prescription->appointment->date_time->format('d/m/Y') }}</p>
            @endif
        </div>
    </div>

    <p class="section-title">Prescrição Médica</p>
    <div class="prescription-box">
        <p class="prescription-text">{{ $prescription->content }}</p>
    </div>

    <div class="footer">
        <div class="signature-line"></div>
        <p class="signature-name">{{ $prescription->doctor_name ?? $prescription->user->name }}</p>
        @if($prescription->crm)
        <p class="signature-name" style="font-size:8pt;color:#888;">{{ $prescription->crm }}</p>
        @endif
        <p class="date-info">Emitido em {{ $prescription->created_at->format('d/m/Y \à\s H:i') }}</p>
    </div>
</body>
</html>
