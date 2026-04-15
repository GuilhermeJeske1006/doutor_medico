<?php

namespace App\Services\Notifications;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppService
{
    public function sendAppointmentMessage(string $phone, string $type, string $text, array $parameters): bool
    {
        $phone = $this->normalizePhone($phone);
        $driver = config('services.whatsapp.driver', 'log');

        if (!$phone) {
            return false;
        }

        if ($driver === 'log') {
            Log::info('WHATSAPP MESSAGE', [
                'type' => $type,
                'phone' => $phone,
                'message' => $text,
            ]);

            return true;
        }

        if ($driver !== 'meta_cloud') {
            Log::warning('Driver de WhatsApp nao suportado.', [
                'driver' => $driver,
            ]);

            return false;
        }

        $token = config('services.whatsapp.token');
        $phoneNumberId = config('services.whatsapp.phone_number_id');
        $templateName = config("services.whatsapp.templates.{$type}");
        $apiVersion = config('services.whatsapp.api_version', 'v23.0');

        if (!$token || !$phoneNumberId || !$templateName) {
            Log::warning('Configuracao incompleta do WhatsApp Cloud API.', [
                'type' => $type,
                'template' => $templateName,
            ]);

            return false;
        }

        try {
            $response = Http::withToken($token)
                ->timeout((int) config('services.whatsapp.timeout', 10))
                ->post("https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $phone,
                    'type' => 'template',
                    'template' => [
                        'name' => $templateName,
                        'language' => [
                            'code' => config('services.whatsapp.language', 'pt_BR'),
                        ],
                        'components' => [
                            [
                                'type' => 'body',
                                'parameters' => array_map(
                                    fn (string $value) => ['type' => 'text', 'text' => $value],
                                    $parameters
                                ),
                            ],
                        ],
                    ],
                ]);

            if ($response->failed()) {
                Log::error('Falha ao enviar mensagem via WhatsApp Cloud API.', [
                    'type' => $type,
                    'phone' => $phone,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $exception) {
            Log::error('Erro inesperado ao enviar mensagem via WhatsApp.', [
                'type' => $type,
                'phone' => $phone,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    private function normalizePhone(string $phone): ?string
    {
        $normalized = preg_replace('/\D+/', '', $phone);

        if (!$normalized) {
            return null;
        }

        if (str_starts_with($normalized, '0')) {
            $normalized = ltrim($normalized, '0');
        }

        if (!str_starts_with($normalized, '55')) {
            $normalized = '55'.$normalized;
        }

        return strlen($normalized) >= 12 ? $normalized : null;
    }
}
