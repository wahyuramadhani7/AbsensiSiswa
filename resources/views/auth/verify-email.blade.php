<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: #F9FAFB;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .container { width: 100%; max-width: 420px; }
        .brand-label {
            font-size: 11px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: #2563EB;
            display: flex; align-items: center; gap: 8px; margin-bottom: 8px;
        }
        .brand-label::before {
            content: ''; width: 16px; height: 2px;
            background: #2563EB; border-radius: 2px; display: inline-block;
        }
        .page-title {
            font-size: 34px; font-weight: 700; letter-spacing: -1px;
            color: #111827; margin-bottom: 28px;
        }
        .page-title span { color: #2563EB; }
        .card {
            background: #fff; border: 1px solid #E8EBF0;
            border-radius: 16px; padding: 32px 28px;
            position: relative; overflow: hidden;
        }
        .card::before {
            content: ''; position: absolute; top: 0; left: 0;
            width: 100%; height: 3px; background: #2563EB;
            border-radius: 16px 16px 0 0;
        }
        .icon-wrap {
            width: 56px; height: 56px; background: #EFF6FF;
            border-radius: 14px; display: flex; align-items: center;
            justify-content: center; margin-bottom: 20px;
        }
        .icon-wrap svg { width: 26px; height: 26px; color: #2563EB; }
        .card-title {
            font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 8px;
        }
        .card-desc {
            font-size: 13px; color: #6B7280; line-height: 1.6; margin-bottom: 24px;
        }
        .card-desc strong { color: #111827; }
        .btn-resend {
            width: 100%; height: 46px; background: #2563EB; color: #fff;
            border: none; border-radius: 10px; font-size: 14px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 8px;
            transition: background 0.15s, transform 0.1s;
        }
        .btn-resend:hover { background: #1D4ED8; }
        .btn-resend:active { transform: scale(0.99); }
        .logout-link {
            display: block; text-align: center; margin-top: 14px;
            font-size: 13px; color: #6B7280; text-decoration: none;
        }
        .logout-link:hover { color: #EF4444; text-decoration: underline; }
        .alert-success {
            background: #DCFCE7; color: #166534; border-radius: 10px;
            padding: 10px 14px; font-size: 13px; margin-bottom: 18px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="brand-label">Sistem Absensi</div>
    <h1 class="page-title">Verifikasi<span>.</span></h1>

    <div class="card">
        <div class="icon-wrap">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert-success">Link verifikasi baru telah dikirim ke email Anda.</div>
        @endif

        <div class="card-title">Cek Email Anda</div>
        <div class="card-desc">
            Kami telah mengirim link aktivasi ke <strong>{{ Auth::user()->email }}</strong>.
            Klik link tersebut untuk mengaktifkan akun Anda.
        </div>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-resend">Kirim Ulang Email →</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-link" style="background:none;border:none;width:100%;cursor:pointer;">
                Keluar dari akun ini
            </button>
        </form>
    </div>
</div>
</body>
</html>