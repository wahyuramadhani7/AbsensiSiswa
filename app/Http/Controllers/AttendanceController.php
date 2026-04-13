<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function scanForm()
    {
        return view('attendance.scan');
    }

      public function store(Request $request)
    {
        $request->validate([
            'card_code' => 'required|string'
        ]);

        $student = Student::where('card_code', $request->card_code)->first();

        if (!$student) {
            return back()->with('error', 'ID Card tidak ditemukan!');
        }

        $today = Carbon::today()->toDateString();

        // Cek double absen
        $sudahAbsen = Attendance::where('student_id', $student->id)
                                ->where('attendance_date', $today)
                                ->exists();

        if ($sudahAbsen) {
            return back()->with('info', 'Siswa ini sudah absen hari ini.');
        }

        // Simpan absensi
        Attendance::create([
            'student_id'      => $student->id,
            'attendance_date' => $today,
        ]);

        // === KIRIM NOTIFIKASI TELEGRAM ===
        $telegramResult = '';

        if ($student->telegram_chat_id) {
    $token = '8237766549:AAG6A1rp6ZYb1dMWmGfI55lAHXzCUdtr9dI';
    $pesan = "✅ *Absensi Berhasil*\n\n";
    $pesan .= "Nama Siswa : *{$student->name}*\n";
    $pesan .= "Kelas      : {$student->kelas}\n";
    $pesan .= "Tanggal    : {$today}\n\n";
    $pesan .= "Mohon untuk memastikan bahwa anak Anda telah sampai di rumah dengan aman.\n\n";
    $pesan .= "_Pesan ini dibuat oleh Wahyu, cinta Lathifa ❤️_";
            try {
                $response = \Illuminate\Support\Facades\Http::timeout(10)
                    ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                        'chat_id'    => $student->telegram_chat_id,
                        'text'       => $pesan,
                        'parse_mode' => 'Markdown'
                    ]);

                if ($response->successful()) {
                    $telegramResult = " (Notifikasi Telegram terkirim)";
                } else {
                    $telegramResult = " (Gagal mengirim Telegram)";
                }
            } catch (\Exception $e) {
                $telegramResult = " (Error Telegram: " . $e->getMessage() . ")";
            }
        }

        return back()->with('success', "Absensi berhasil untuk: {$student->name}" . $telegramResult);
    }
    public function index()
    {
        $attendances = Attendance::with('student')
                                 ->latest('attendance_date')
                                 ->paginate(15);
        return view('attendance.index', compact('attendances'));
    }

    // ==================== TAMBAHAN DELETE ====================
    public function destroy(Attendance $attendance)
    {
        $studentName = $attendance->student->name ?? 'Siswa';

        $attendance->delete();

        return redirect()->route('attendance.index')
                         ->with('success', "Absensi {$studentName} pada tanggal {$attendance->attendance_date} berhasil dihapus!");
    }
}