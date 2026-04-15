<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{{ $messageData['subject'] }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background: #f5f7fb; color: #1f2937; margin: 0; padding: 24px;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);">
        <h1 style="margin: 0 0 16px; font-size: 24px;">Confirmação de consulta</h1>
        <p style="margin: 0 0 16px; white-space: pre-line;">{{ $messageData['text'] }}</p>

        <p style="margin: 24px 0;">
            <a href="{{ $messageData['confirm_url'] }}" style="display: inline-block; background: #2563eb; color: #ffffff; text-decoration: none; padding: 12px 18px; border-radius: 10px; font-weight: 700;">
                Confirmar consulta
            </a>
        </p>

        @if($messageData['pre_consultation_url'])
            <p style="margin: 0 0 16px;">
                <a href="{{ $messageData['pre_consultation_url'] }}" style="color: #2563eb; text-decoration: none; font-weight: 700;">
                    Preencher pré-consulta
                </a>
            </p>
        @endif

        <p style="margin: 24px 0 0; font-size: 13px; color: #6b7280;">
            Se você precisar reagendar, pode usar o mesmo link de confirmação.
        </p>
    </div>
</body>
</html>
