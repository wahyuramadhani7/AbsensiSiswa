<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes (Login, Register, Email Verification, dll)
require __DIR__ . '/auth.php';

// ======================
// ROUTE YANG DILINDUNGI AUTH + VERIFIED
// ======================
Route::middleware(['auth', 'verified'])->group(function () {

    // ====================
    // STUDENT ROUTES
    // ====================
    Route::resource('students', StudentController::class)->except(['show']); 
    // 'show' dikecualikan karena belum ada halaman detail

    // Route khusus untuk ID Card
    Route::get('/students/{student}/idcard', [StudentController::class, 'idcard'])
         ->name('students.idcard');

    // ====================
    // ATTENDANCE ROUTES
    // ====================
    Route::prefix('attendance')->name('attendance.')->group(function () {

        // Scan Absensi
        Route::get('/scan', [AttendanceController::class, 'scanForm'])->name('scan');
        Route::post('/scan', [AttendanceController::class, 'store'])->name('store');

        // Daftar Absensi
        Route::get('/', [AttendanceController::class, 'index'])->name('index');

        // Delete Absensi
        Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])
             ->name('destroy');
    });

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});

// ======================
// ROUTE PUBLIK / TANPA AUTH
// ======================

// Telegram Bot Webhook
// Penting: tanpa middleware 'web' dan CSRF agar Telegram bisa mengakses
Route::post('/telegram/webhook', function (Request $request) {
    $update = $request->all();

    if (isset($update['message'])) {
        $chat_id = $update['message']['chat']['id'];
        $text    = $update['message']['text'] ?? '';

        $token = '8237766549:AAG6A1rp6ZYb1dMWmGfI55lAHXzCUdtr9dI';

        if (strtolower(trim($text)) === '/start') {
            $message = "🤖 *Bot Absensi Siswa*\n\n";
            $message .= "Selamat datang di Bot Absensi!\n\n";
            $message .= "Chat ID Anda adalah:\n";
            $message .= "`{$chat_id}`\n\n";
            $message .= "Silakan berikan Chat ID ini kepada guru untuk dimasukkan ke data siswa Anda.";

            \Illuminate\Support\Facades\Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id'    => $chat_id,
                'text'       => $message,
                'parse_mode' => 'Markdown'
            ]);
        }
    }

    return response()->json(['status' => 'ok']);
})->withoutMiddleware(['web', 'verify.csrf.token']);