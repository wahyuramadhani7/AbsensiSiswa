<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$token = '8237766549:AAG6A1rp6ZYb1dMWmGfI55lAHXzCUdtr9dI';
$url = url('/telegram/webhook');

$response = \Illuminate\Support\Facades\Http::get("https://api.telegram.org/bot{$token}/setWebhook?url={$url}");

echo "<h2>Hasil Set Webhook Telegram</h2>";
echo "<pre>";
print_r($response->json());
echo "</pre>";

if (isset($response->json()['ok']) && $response->json()['ok'] === true) {
    echo "<h3 style='color:green'>✅ Webhook BERHASIL di-set!</h3>";
    echo "<p>Webhook URL: " . $url . "</p>";
} else {
    echo "<h3 style='color:red'>❌ Gagal mengatur Webhook</h3>";
    echo "<p>Error: " . ($response->json()['description'] ?? 'Tidak diketahui') . "</p>";
}