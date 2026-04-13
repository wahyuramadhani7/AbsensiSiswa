<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Sistem Absensi</title>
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
        .tab-row {
            display: flex; margin-bottom: 24px;
            background: #F3F4F6; border-radius: 10px; padding: 4px;
        }
        .tab-btn {
            flex: 1; height: 36px; border: none; border-radius: 8px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            background: transparent; color: #9CA3AF; transition: all 0.18s;
        }
        .tab-btn.active {
            background: #fff; color: #111827;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        .field-group { margin-bottom: 16px; }
        .field-label {
            display: block; font-size: 11px; font-weight: 600;
            letter-spacing: 1.2px; text-transform: uppercase;
            color: #9CA3AF; margin-bottom: 7px;
        }
        .field-input {
            width: 100%; height: 44px; border: 1px solid #E8EBF0;
            border-radius: 10px; padding: 0 14px; font-size: 14px;
            color: #111827; background: #fff; outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .field-input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .field-input::placeholder { color: #D1D5DB; }
        .btn-submit {
            width: 100%; height: 46px; background: #2563EB; color: #fff;
            border: none; border-radius: 10px; font-size: 14px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 8px; margin-top: 22px;
            transition: background 0.15s, transform 0.1s;
        }
        .btn-submit:hover { background: #1D4ED8; }
        .btn-submit:active { transform: scale(0.99); }
        .error-msg { color: #EF4444; font-size: 12px; margin-top: 5px; }
    </style>
</head>
<body>
<div class="container">
    <div class="brand-label">Sistem Absensi</div>
    <h1 class="page-title">Daftar<span>.</span></h1>

    <div class="card">
        <div class="tab-row">
            <button class="tab-btn" onclick="window.location='{{ route('login') }}'">Masuk</button>
            <button class="tab-btn active">Daftar</button>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="field-group">
                <label class="field-label" for="name">Nama Lengkap</label>
                <input class="field-input" id="name" type="text" name="name"
                    value="{{ old('name') }}" placeholder="Nama lengkap"
                    required autofocus autocomplete="name" />
                @error('name') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="field-group">
                <label class="field-label" for="email">Email</label>
                <input class="field-input" id="email" type="email" name="email"
                    value="{{ old('email') }}" placeholder="contoh@sekolah.sch.id"
                    required autocomplete="username" />
                @error('email') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="field-group">
                <label class="field-label" for="password">Password</label>
                <input class="field-input" id="password" type="password" name="password"
                    placeholder="••••••••" required autocomplete="new-password" />
                @error('password') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="field-group">
                <label class="field-label" for="password_confirmation">Konfirmasi Password</label>
                <input class="field-input" id="password_confirmation" type="password"
                    name="password_confirmation"
                    placeholder="••••••••" required autocomplete="new-password" />
                @error('password_confirmation') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Daftar →</button>
        </form>
    </div>
</div>
</body>
</html>