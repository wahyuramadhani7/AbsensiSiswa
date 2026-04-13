<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    protected $token;
    protected $baseUrl;

    public function __construct()
    {
        $this->token = '8237766549:AAG6A1rp6ZYb1dMWmGfI55lAHXzCUdtr9dI'; // Token kamu
        $this->baseUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function sendMessage($chatId, $message)
    {
        if (empty($chatId)) {
            return false;
        }

        try {
            $response = Http::post("{$this->baseUrl}/sendMessage", [
                'chat_id' => $chatId,
                'text'    => $message,
                'parse_mode' => 'HTML'
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            \Log::error('Telegram Error: ' . $e->getMessage());
            return false;
        }
    }
}