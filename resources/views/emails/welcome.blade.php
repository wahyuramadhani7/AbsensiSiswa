@component('mail::message')
# Selamat Datang, {{ $user->name }}!

Akun Anda telah berhasil didaftarkan di **Sistem Absensi**.

Anda sekarang bisa masuk menggunakan email: **{{ $user->email }}**

@component('mail::button', ['url' => url('/login'), 'color' => 'blue'])
Masuk Sekarang
@endcomponent

Terima kasih,
{{ config('app.name') }}
@endcomponent