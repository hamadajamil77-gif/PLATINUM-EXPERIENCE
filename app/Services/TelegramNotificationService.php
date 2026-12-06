<?php

namespace App\Services;

use App\Models\Setting;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TelegramNotificationService
{


    public function send(string $message): bool
    {
        $settings = Setting::first();

        if (
            !$settings ||
            !$settings->telegram_enabled ||
            blank($settings->telegram_bot_token) ||
            blank($settings->telegram_chat_id)
        ) {
            return false;
        }

        try {
            $token = $settings->telegram_bot_token;

            $response = Http::asForm()
                ->timeout(15)
                ->post(
                    "https://api.telegram.org/bot{$token}/sendMessage",
                    [
                        'chat_id' => $settings->telegram_chat_id,
                        'text' => $message,
                    ]
                );

            if (!$response->successful() || !$response->json('ok')) {
                Log::warning('Telegram notification failed.', [
                    'status' => $response->status(),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $exception) {
            // لا نسجل تفاصيل الاستثناء حتى لا يتسرب رمز البوت.
            Log::warning('Telegram notification could not be sent.');

            return false;
        }
    }
}
