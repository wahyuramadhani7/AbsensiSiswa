@extends('layouts.app')

@section('content')

<style>
    /* ── DASHBOARD ── */
    .dash-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 32px;
        padding-bottom: 28px;
        border-bottom: 1px solid #E8EBF0;
    }

    .greeting-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #2563EB;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .greeting-label::before {
        content: '';
        width: 16px;
        height: 2px;
        background: #2563EB;
        border-radius: 2px;
        display: inline-block;
    }

    .dash-header h1 {
        font-size: clamp(24px, 4vw, 38px);
        font-weight: 700;
        letter-spacing: -1px;
        color: #111827;
        line-height: 1.1;
        margin: 0;
    }

    .dash-header h1 span { color: #2563EB; }

    .header-meta { text-align: right; }

    .js-clock {
        font-size: 28px;
        font-weight: 700;
        color: #111827;
        letter-spacing: -0.5px;
        display: block;
    }

    .js-date-label {
        font-size: 13px;
        color: #6B7280;
        margin-top: 2px;
        display: block;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
        background: #DCFCE7;
        color: #166534;
        margin-top: 8px;
    }

    .status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #22C55E;
        display: inline-block;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50%       { opacity: 0.4; }
    }

    /* ── MENU GRID ── */
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }

    @media (max-width: 900px) { .menu-grid { grid-template-columns: repeat(2, 1fr); } }

    .menu-card {
        background: #ffffff;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        padding: 22px 20px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        text-decoration: none;
        transition: all 0.18s;
        position: relative;
        overflow: hidden;
    }

    .menu-card::after {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 3px;
        border-radius: 14px 14px 0 0;
    }

    .menu-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.07);
        border-color: #CBD5E1;
        text-decoration: none;
    }

    .card-daftar::after { background: #2563EB; }
    .card-tambah::after { background: #10B981; }
    .card-scan::after   { background: #8B5CF6; }
    .card-rekap::after  { background: #F43F5E; }

    .card-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .card-daftar .card-icon { background: #EFF6FF; color: #2563EB; }
    .card-tambah .card-icon { background: #ECFDF5; color: #10B981; }
    .card-scan   .card-icon { background: #EDE9FE; color: #8B5CF6; }
    .card-rekap  .card-icon { background: #FFF1F2; color: #F43F5E; }

    .card-title {
        font-size: 15px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 5px;
    }

    .card-desc {
        font-size: 12px;
        color: #6B7280;
        line-height: 1.5;
    }

    .card-body-area { flex: 1; }

    .card-footer-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 4px;
    }

    .card-tag {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #9CA3AF;
    }

    .card-arrow {
        font-size: 13px;
        color: #D1D5DB;
        transition: transform 0.18s, color 0.18s;
    }

    .menu-card:hover .card-arrow        { transform: translateX(3px); }
    .card-daftar:hover .card-arrow      { color: #2563EB; }
    .card-tambah:hover .card-arrow      { color: #10B981; }
    .card-scan:hover   .card-arrow      { color: #8B5CF6; }
    .card-rekap:hover  .card-arrow      { color: #F43F5E; }

    /* ── INFO BAR ── */
    .info-bar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .info-tile {
        background: #ffffff;
        border: 1px solid #E8EBF0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .tile-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .tile-icon-blue  { background: #EFF6FF; color: #2563EB; }
    .tile-icon-gray  { background: #F9FAFB; color: #6B7280; }
    .tile-icon-green { background: #ECFDF5; color: #10B981; }

    .tile-label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #9CA3AF;
        margin-bottom: 3px;
    }

    .tile-value {
        font-size: 18px;
        font-weight: 700;
        color: #111827;
    }

    .tile-value.green { color: #10B981; }

    /* ── MOBILE RESPONSIVE ── */
    @media (max-width: 640px) {

        /* Header stack vertikal */
        .dash-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 20px;
        }

        .header-meta {
            text-align: left;
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .js-clock { font-size: 22px; }

        .status-badge { margin-top: 0; }

        /* Kartu jadi 1 kolom layout horizontal */
        .menu-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .menu-card {
            flex-direction: row;
            align-items: center;
            padding: 16px;
            gap: 14px;
            border-radius: 12px;
        }

        /* Accent strip jadi kiri bukan atas */
        .menu-card::after {
            width: 3px;
            height: 100%;
            top: 0; left: 0;
            border-radius: 12px 0 0 12px;
        }

        .card-body-area { flex: 1; min-width: 0; }

        /* Sembunyikan deskripsi biar ringkas */
        .card-desc { display: none; }

        .card-title { margin-bottom: 3px; font-size: 14px; }
        .card-tag   { font-size: 9px; }

        .card-footer-row { margin-top: 2px; }

        /* Info bar jadi 1 kolom */
        .info-bar {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .info-tile { padding: 12px 16px; }

        .tile-value { font-size: 16px; }
    }
</style>

<div class="dash-header">
    <div>
        <div class="greeting-label">Selamat Datang</div>
        <h1>{{ Auth::user()->name ?? 'Guru' }}<span>.</span></h1>
    </div>

    <div class="header-meta">
        <div>
            <strong class="js-clock" id="js-clock">--:--</strong>
            <span class="js-date-label" id="js-date">Memuat tanggal...</span>
        </div>
        <span class="status-badge">Sistem Aktif</span>
    </div>
</div>

<!-- Menu Utama -->
<div class="menu-grid">

    <a href="{{ route('students.index') }}" class="menu-card card-daftar">
        <div class="card-icon"><i class="fas fa-users"></i></div>
        <div class="card-body-area">
            <div class="card-title">Daftar Siswa</div>
            <div class="card-desc">Kelola seluruh data siswa yang terdaftar dalam sistem.</div>
            <div class="card-footer-row">
                <span class="card-tag">Data Siswa</span>
                <i class="fas fa-arrow-right card-arrow"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('students.create') }}" class="menu-card card-tambah">
        <div class="card-icon"><i class="fas fa-user-plus"></i></div>
        <div class="card-body-area">
            <div class="card-title">Tambah Siswa</div>
            <div class="card-desc">Daftarkan siswa baru ke dalam sistem absensi.</div>
            <div class="card-footer-row">
                <span class="card-tag">Input Baru</span>
                <i class="fas fa-arrow-right card-arrow"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('attendance.scan') }}" class="menu-card card-scan">
        <div class="card-icon"><i class="fas fa-qrcode"></i></div>
        <div class="card-body-area">
            <div class="card-title">Scan Absensi</div>
            <div class="card-desc">Catat kehadiran siswa dengan QR Code secara real-time.</div>
            <div class="card-footer-row">
                <span class="card-tag">Hadir Hari Ini</span>
                <i class="fas fa-arrow-right card-arrow"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('attendance.index') }}" class="menu-card card-rekap">
        <div class="card-icon"><i class="fas fa-chart-bar"></i></div>
        <div class="card-body-area">
            <div class="card-title">Rekap Absensi</div>
            <div class="card-desc">Lihat laporan dan statistik kehadiran seluruh siswa.</div>
            <div class="card-footer-row">
                <span class="card-tag">Laporan</span>
                <i class="fas fa-arrow-right card-arrow"></i>
            </div>
        </div>
    </a>

</div>

<!-- Info Bar -->
<div class="info-bar">
    <div class="info-tile">
        <div class="tile-icon tile-icon-blue"><i class="fas fa-calendar-day"></i></div>
        <div>
            <div class="tile-label">Sesi Hari Ini</div>
            <div class="tile-value">Pagi</div>
        </div>
    </div>
    <div class="info-tile">
        <div class="tile-icon tile-icon-gray"><i class="fas fa-shield-alt"></i></div>
        <div>
            <div class="tile-label">Peran</div>
            <div class="tile-value">Guru</div>
        </div>
    </div>
    <div class="info-tile">
        <div class="tile-icon tile-icon-green"><i class="fas fa-server"></i></div>
        <div>
            <div class="tile-label">Status Server</div>
            <div class="tile-value green">Online</div>
        </div>
    </div>
</div>

<script>
    const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

    function tick() {
        const now = new Date();
        const hh  = String(now.getHours()).padStart(2, '0');
        const mm  = String(now.getMinutes()).padStart(2, '0');
        document.getElementById('js-clock').textContent = hh + ':' + mm;
        document.getElementById('js-date').textContent  =
            days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
    }

    tick();
    setInterval(tick, 30000);
</script>

@endsection