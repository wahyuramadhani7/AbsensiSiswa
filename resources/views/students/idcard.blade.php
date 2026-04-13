<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - {{ $student->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        :root {
            --accent:     #2563EB;
            --accent-dim: #EFF6FF;
            --green:      #10B981;
            --border:     #E8EBF0;
            --bg:         #F5F7FA;
            --text:       #111827;
            --text-2:     #6B7280;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 40px 16px;
        }

        /* ── TOP BAR ── */
        .top-bar {
            width: 100%;
            max-width: 520px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .top-bar-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .logo-mark {
            width: 30px;
            height: 30px;
            background: var(--accent);
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-mark svg {
            width: 15px;
            height: 15px;
            fill: #fff;
        }

        .logo-text {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.2px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 6px 14px;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-2);
            text-decoration: none;
            transition: all 0.15s;
            cursor: pointer;
        }

        .btn-back:hover {
            background: #F3F4F6;
            color: var(--text);
        }

        /* ── ID CARD ── */
        .id-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        }

        /* Card header strip */
        .card-header-strip {
            background: var(--accent);
            padding: 22px 24px 20px;
            text-align: center;
            position: relative;
        }

        .card-header-strip::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0; right: 0;
            height: 20px;
            background: #fff;
            border-radius: 20px 20px 0 0;
        }

        .school-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.7);
            margin-bottom: 6px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
        }

        /* Avatar */
        .avatar-wrap {
            display: flex;
            justify-content: center;
            margin: 20px 0 14px;
        }

        .avatar-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: var(--accent-dim);
            border: 3px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
            color: var(--accent);
        }

        /* Student info */
        .student-name {
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.3px;
            padding: 0 24px;
            margin-bottom: 4px;
        }

        .student-sub {
            text-align: center;
            font-size: 13px;
            color: var(--text-2);
            margin-bottom: 20px;
        }

        /* Info rows */
        .info-rows {
            margin: 0 20px 20px;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        .info-row {
            display: flex;
            align-items: center;
            padding: 11px 16px;
            border-bottom: 1px solid #F3F4F6;
            gap: 12px;
        }

        .info-row:last-child { border-bottom: none; }

        .info-row-icon {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .icon-blue  { background: #EFF6FF; color: #2563EB; }
        .icon-violet{ background: #EDE9FE; color: #8B5CF6; }
        .icon-green { background: #ECFDF5; color: #10B981; }

        .info-row-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #9CA3AF;
            margin-bottom: 1px;
        }

        .info-row-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        /* Barcode section */
        .barcode-section {
            margin: 0 20px 20px;
            background: #FAFAFA;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 18px 16px 14px;
            text-align: center;
        }

        .barcode-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #9CA3AF;
            margin-bottom: 12px;
        }

        .barcode-section canvas {
            max-width: 100%;
        }

        /* Card footer */
        .card-footer-strip {
            background: #FAFAFA;
            border-top: 1px solid var(--border);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .footer-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.4; }
        }

        .footer-text {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-2);
        }

        /* ── ACTIONS ── */
        .actions {
            width: 100%;
            max-width: 420px;
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-print {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 9px;
            padding: 12px 20px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-print:hover {
            background: #1D4ED8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37,99,235,0.25);
        }

        .btn-print svg { width: 16px; height: 16px; fill: #fff; }

        /* ── PRINT STYLES ── */
        @media print {
            body {
                background: #fff;
                padding: 0;
                justify-content: center;
            }

            .top-bar,
            .actions { display: none; }

            .id-card {
                box-shadow: none;
                border: 1px solid #ccc;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Top bar -->
    <div class="top-bar">
        <div class="top-bar-logo">
            <div class="logo-mark">
                <svg viewBox="0 0 24 24"><path d="M12 3L2 8l10 5 10-5-10-5zM2 16l10 5 10-5M2 12l10 5 10-5"/></svg>
            </div>
            <span class="logo-text">ABSENSI</span>
        </div>
        <button class="btn-back" onclick="history.back()">
            ← Kembali
        </button>
    </div>

    <!-- ID Card -->
    <div class="id-card">

        <div class="card-header-strip">
            <div class="school-label">Kartu Identitas Resmi</div>
            <div class="card-title">KARTU PELAJAR</div>
        </div>

        <div class="avatar-wrap">
            <div class="avatar-circle">
                {{ strtoupper(substr($student->name, 0, 1)) }}
            </div>
        </div>

        <div class="student-name">{{ $student->name }}</div>
        <div class="student-sub">Siswa Aktif</div>

        <div class="info-rows">
            <div class="info-row">
                <div class="info-row-icon icon-blue">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 3H8a2 2 0 00-2 2v2h12V5a2 2 0 00-2-2z"/></svg>
                </div>
                <div>
                    <div class="info-row-label">NIS</div>
                    <div class="info-row-value">{{ $student->nis }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-row-icon icon-violet">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                </div>
                <div>
                    <div class="info-row-label">Kelas</div>
                    <div class="info-row-value">{{ $student->kelas }}</div>
                </div>
            </div>
            @if($student->parent_phone)
            <div class="info-row">
                <div class="info-row-icon icon-green">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 01.14 1.18 2 2 0 012.11 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.27 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>
                </div>
                <div>
                    <div class="info-row-label">WA Orang Tua</div>
                    <div class="info-row-value">{{ $student->parent_phone }}</div>
                </div>
            </div>
            @endif
        </div>

        <div class="barcode-section">
            <div class="barcode-label">Scan untuk Absensi</div>
            <canvas id="barcode"></canvas>
        </div>

        <div class="card-footer-strip">
            <div class="footer-dot"></div>
            <span class="footer-text">Kartu ini berlaku sebagai identitas resmi siswa</span>
        </div>

    </div>

    <!-- Actions -->
    <div class="actions">
        <button class="btn-print" onclick="window.print()">
            <svg viewBox="0 0 24 24"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6z"/></svg>
            Cetak ID Card
        </button>
    </div>

    <script>
        JsBarcode("#barcode", "{{ $student->card_code }}", {
            format: "CODE128",
            lineColor: "#111827",
            width: 2.5,
            height: 80,
            displayValue: true,
            fontSize: 14,
            font: "Inter",
            textMargin: 6,
            background: "transparent"
        });
    </script>

</body>
</html>