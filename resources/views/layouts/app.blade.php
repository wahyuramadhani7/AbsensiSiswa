<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi Siswa - {{ config('app.name', 'Laravel') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink:        #111827;
            --ink-2:      #374151;
            --muted:      #6B7280;
            --border:     #E8EBF0;
            --surface:    #FFFFFF;
            --bg:         #F5F7FA;
            --accent:     #2563EB;
            --accent-dim: #EFF6FF;
            --text:       #111827;
            --text-2:     #6B7280;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-weight: 400;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
        }

        .site-nav .inner {
            display: flex;
            align-items: center;
            height: 60px;
            padding: 0 28px;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            flex-shrink: 0;
            margin-right: 36px;
        }

        .nav-logo .logo-mark {
            width: 32px;
            height: 32px;
            background: var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-logo .logo-mark i {
            color: #fff;
            font-size: 14px;
        }

        .nav-logo .logo-text {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: -0.2px;
            color: var(--text);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2px;
            flex: 1;
        }

        .nav-link-item {
            text-decoration: none;
            color: var(--text-2);
            font-size: 13px;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 7px;
            transition: color 0.15s, background 0.15s;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .nav-link-item:hover {
            color: var(--text);
            background: #F3F4F6;
        }

        .nav-link-item.active {
            color: var(--accent);
            background: var(--accent-dim);
        }

        .nav-link-item i { font-size: 12px; }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .nav-user .avatar {
            width: 32px;
            height: 32px;
            background: #DBEAFE;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: var(--accent);
            flex-shrink: 0;
        }

        .nav-user .name {
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-2);
            white-space: nowrap;
        }

        .nav-separator {
            width: 1px;
            height: 20px;
            background: var(--border);
        }

        .btn-logout {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-2);
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 7px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s;
            white-space: nowrap;
        }

        .btn-logout:hover {
            color: #EF4444;
            border-color: #FECACA;
            background: #FEF2F2;
        }

        .btn-hamburger {
            display: none;
            background: none;
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 6px 10px;
            cursor: pointer;
            color: var(--text-2);
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
            flex-shrink: 0;
        }

        .btn-hamburger:hover {
            background: #F3F4F6;
            color: var(--text);
        }

        /* ── PAGE WRAPPER ── */
        .page-content {
            padding: 36px 28px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ── MOBILE ── */
        @media (max-width: 768px) {
            .site-nav .inner { padding: 0 16px; }

            .nav-links {
                display: none;
                flex-direction: column;
                align-items: stretch;
                position: absolute;
                top: 60px;
                left: 0;
                right: 0;
                background: #fff;
                border-bottom: 1px solid var(--border);
                padding: 8px 12px 12px;
                gap: 2px;
                box-shadow: 0 8px 24px rgba(0,0,0,0.07);
                z-index: 200;
            }

            .nav-links.open { display: flex; }

            .nav-link-item {
                padding: 10px 14px;
                font-size: 14px;
                border-radius: 8px;
            }

            .nav-logo { margin-right: auto; }

            .nav-user .name  { display: none; }
            .nav-separator   { display: none; }

            .btn-logout span  { display: none; }
            .btn-logout {
                padding: 6px 10px;
                border-radius: 7px;
            }

            .btn-hamburger { display: flex; }

            .page-content { padding: 20px 16px; }
        }
    </style>
</head>
<body>

<nav class="site-nav">
    <div class="inner">
        <a class="nav-logo" href="{{ route('dashboard') }}">
            <span class="logo-mark"><i class="fas fa-graduation-cap"></i></span>
            <span class="logo-text">ABSENSI</span>
        </a>

        <div class="nav-links" id="navLinks">
            <a href="{{ route('dashboard') }}"       class="nav-link-item {{ request()->routeIs('dashboard')       ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('students.index') }}"  class="nav-link-item {{ request()->routeIs('students.*')      ? 'active' : '' }}"><i class="fas fa-users"></i> Siswa</a>
            <a href="{{ route('attendance.scan') }}" class="nav-link-item {{ request()->routeIs('attendance.scan') ? 'active' : '' }}"><i class="fas fa-qrcode"></i> Scan</a>
            <a href="{{ route('attendance.index') }}"class="nav-link-item {{ request()->routeIs('attendance.index')? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Rekap</a>
        </div>

        <div class="nav-right">
            <div class="nav-user">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 1)) }}</div>
                <span class="name">{{ Auth::user()->name ?? 'Guru' }}</span>
            </div>

            <div class="nav-separator"></div>

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt" style="font-size:11px;"></i>
                    <span>Logout</span>
                </button>
            </form>

            <button class="btn-hamburger" id="btnHamburger" aria-label="Menu">
                <i class="fas fa-bars" style="font-size:14px;"></i>
            </button>
        </div>
    </div>
</nav>

<div class="page-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const btnH = document.getElementById('btnHamburger');
    const navL = document.getElementById('navLinks');

    if (btnH && navL) {
        btnH.addEventListener('click', (e) => {
            e.stopPropagation();
            navL.classList.toggle('open');
            btnH.querySelector('i').className = navL.classList.contains('open')
                ? 'fas fa-times' : 'fas fa-bars';
            btnH.querySelector('i').style.fontSize = '14px';
        });

        document.addEventListener('click', (e) => {
            if (!btnH.contains(e.target) && !navL.contains(e.target)) {
                navL.classList.remove('open');
                btnH.querySelector('i').className = 'fas fa-bars';
                btnH.querySelector('i').style.fontSize = '14px';
            }
        });
    }
</script>
</body>
</html>