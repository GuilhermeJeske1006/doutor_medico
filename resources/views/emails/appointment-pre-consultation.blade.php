<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{{ $messageData['subject'] }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background: #f5f7fb; color: #1f2937; margin: 0; padding: 24px;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);">

        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
            <div style="width: 40px; height: 40px; background: #eff6ff; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                <span style="font-size: 20px;">📋</span>
            </div>
            <h1 style="margin: 0; font-size: 20px; color: #1f2937;">Formulário de Pré-consulta</h1>
        </div>

        <p style="margin: 0 0 20px; line-height: 1.6; color: #374151; white-space: pre-line;">{{ $messageData['text'] }}</p>

        <p style="margin: 28px 0;">
            <a href="{{ $messageData['pre_consultation_url'] }}"
               style="display: inline-block; background: #2563eb; color: #ffffff; text-decoration: none; padding: 13px 22px; border-radius: 10px; font-weight: 700; font-size: 15px;">
                Preencher formulário →
            </a>
        </p>

        <div style="background: #f8fafc; border-radius: 10px; padding: 16px; margin: 20px 0;">
            <p style="margin: 0; font-size: 13px; color: #6b7280; line-height: 1.5;">
                <strong style="color: #374151;">Por que preencher?</strong><br>
                O formulário nos ajuda a entender melhor sua saúde antes da consulta, tornando o atendimento mais eficiente e personalizado.
            </p>
        </div>

        <p style="margin: 20px 0 0; font-size: 12px; color: #9ca3af; line-height: 1.5;">
            Este link é pessoal e intransferível. Caso tenha dúvidas, entre em contato com a clínica.
        </p>
    </div>
</body>
</html>
