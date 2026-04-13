<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Absensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue: #2563EB;
            --blue-dark: #1D4ED8;
            --blue-deeper: #1E40AF;
            --blue-light: #EFF6FF;
            --blue-mid: #DBEAFE;
            --surface: #FFFFFF;
            --bg: #F0F4FF;
            --border: #E2E8F0;
            --border-focus: #93C5FD;
            --text-primary: #0F172A;
            --text-secondary: #64748B;
            --text-muted: #94A3B8;
            --error: #EF4444;
            --success: #10B981;
        }

        body {
            min-height: 100vh;
            background-color: #0F2A5E;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            position: relative;
            overflow: hidden;
        }

        /* SVG background scene */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 100% 60% at 50% 100%, #0a1e4a 0%, transparent 70%),
                radial-gradient(ellipse 60% 40% at 80% 20%, rgba(59,130,246,0.15) 0%, transparent 60%),
                linear-gradient(170deg, #0F2A5E 0%, #0a1e42 60%, #071530 100%);
        }

        .bg-scene {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .wrapper { position: relative; z-index: 1; }

        /* ─── WRAPPER ─── */
        .wrapper {
            width: 100%;
            max-width: 880px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(0,0,0,0.5), 0 4px 20px rgba(0,0,0,0.3), 0 0 0 1px rgba(100,160,255,0.12);
        }

        /* ─── LEFT PANEL ─── */
        .left-panel {
            background: linear-gradient(145deg, #1D4ED8 0%, #2563EB 45%, #3B82F6 100%);
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 280px; height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -40px;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.18);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            backdrop-filter: blur(8px);
        }

        .brand-icon svg { width: 20px; height: 20px; fill: #fff; }

        .brand-name {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.2px;
        }

        .brand-name span {
            display: block;
            font-size: 11px;
            font-weight: 400;
            opacity: 0.7;
            letter-spacing: 0;
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .left-headline {
            font-size: 30px;
            font-weight: 700;
            color: #fff;
            line-height: 1.25;
            letter-spacing: -0.5px;
            margin-bottom: 14px;
        }

        .left-desc {
            font-size: 14px;
            color: rgba(255,255,255,0.7);
            line-height: 1.65;
            margin-bottom: 28px;
        }

        .feature-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: rgba(255,255,255,0.85);
        }

        .feature-dot {
            width: 22px; height: 22px;
            border-radius: 50%;
            background: rgba(255,255,255,0.18);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .feature-dot svg { width: 12px; height: 12px; fill: #fff; }

        .left-footer {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 6px;
        }

        .step-dot {
            width: 8px; height: 8px;
            border-radius: 4px;
            background: rgba(255,255,255,0.3);
            transition: all 0.3s;
        }

        .step-dot.active { background: #fff; width: 20px; }

        /* ─── RIGHT PANEL ─── */
        .right-panel {
            background: var(--surface);
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .panel-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--blue);
            margin-bottom: 6px;
        }

        .panel-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .panel-sub {
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 28px;
        }

        /* ─── TABS ─── */
        .tab-bar {
            display: flex;
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 28px;
            gap: 4px;
        }

        .tab-btn {
            flex: 1;
            height: 34px;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            background: transparent;
            color: var(--text-muted);
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.2s;
        }

        .tab-btn.active {
            background: #fff;
            color: var(--text-primary);
            box-shadow: 0 1px 6px rgba(15,23,42,0.1);
        }

        /* ─── FORM ─── */
        .form-section { display: none; }
        .form-section.active { display: block; }

        .field-group { margin-bottom: 16px; }

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 7px;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px; height: 16px;
            fill: var(--text-muted);
            pointer-events: none;
        }

        .field-input {
            width: 100%;
            height: 44px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 0 14px 0 38px;
            font-size: 13.5px;
            color: var(--text-primary);
            background: #FAFBFF;
            outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.15s;
        }

        .field-input:focus {
            border-color: var(--blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
        }

        .field-input::placeholder { color: var(--text-muted); }

        .error-msg {
            font-size: 11.5px;
            color: var(--error);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ─── BOTTOM ROW ─── */
        .bottom-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 8px 0 20px;
        }

        .remember-row { display: flex; align-items: center; gap: 7px; }

        .remember-row input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--blue);
            cursor: pointer;
        }

        .remember-row label { font-size: 12.5px; color: var(--text-secondary); cursor: pointer; }

        .forgot-link {
            font-size: 12.5px;
            color: var(--blue);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.15s;
        }

        .forgot-link:hover { color: var(--blue-dark); text-decoration: underline; }

        /* ─── SUBMIT BTN ─── */
        .btn-submit {
            width: 100%;
            height: 46px;
            background: var(--blue);
            color: #fff;
            border: none;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.2px;
            position: relative;
            overflow: hidden;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 4px 14px rgba(37,99,235,0.35);
        }

        .btn-submit:hover {
            background: var(--blue-dark);
            box-shadow: 0 6px 20px rgba(37,99,235,0.4);
        }

        .btn-submit:active { transform: scale(0.985); }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 640px) {
            .wrapper { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 36px 28px; }
        }
    </style>
</head>
<body>

{{-- ════ BACKGROUND SCENE ════ --}}
<svg class="bg-scene" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
  <!-- Stars -->
  <circle cx="80" cy="60" r="1.2" fill="white" opacity="0.5"/>
  <circle cx="200" cy="30" r="0.8" fill="white" opacity="0.4"/>
  <circle cx="350" cy="80" r="1" fill="white" opacity="0.3"/>
  <circle cx="500" cy="20" r="1.4" fill="white" opacity="0.5"/>
  <circle cx="680" cy="50" r="0.9" fill="white" opacity="0.4"/>
  <circle cx="820" cy="25" r="1.1" fill="white" opacity="0.35"/>
  <circle cx="960" cy="70" r="0.8" fill="white" opacity="0.45"/>
  <circle cx="1100" cy="35" r="1.3" fill="white" opacity="0.4"/>
  <circle cx="1280" cy="55" r="1" fill="white" opacity="0.3"/>
  <circle cx="1380" cy="20" r="0.9" fill="white" opacity="0.5"/>
  <circle cx="140" cy="150" r="0.7" fill="white" opacity="0.25"/>
  <circle cx="440" cy="130" r="1" fill="white" opacity="0.3"/>
  <circle cx="760" cy="110" r="0.8" fill="white" opacity="0.25"/>
  <circle cx="1050" cy="140" r="1.1" fill="white" opacity="0.3"/>
  <circle cx="1320" cy="120" r="0.9" fill="white" opacity="0.25"/>

  <!-- Moon -->
  <circle cx="1320" cy="90" r="36" fill="#FFF8E1" opacity="0.9"/>
  <circle cx="1340" cy="78" r="30" fill="#0d2257" opacity="1"/>

  <!-- Clouds (faint) -->
  <ellipse cx="200" cy="120" rx="70" ry="22" fill="rgba(255,255,255,0.04)"/>
  <ellipse cx="240" cy="112" rx="50" ry="18" fill="rgba(255,255,255,0.04)"/>
  <ellipse cx="1100" cy="100" rx="90" ry="25" fill="rgba(255,255,255,0.03)"/>
  <ellipse cx="1150" cy="90" rx="60" ry="20" fill="rgba(255,255,255,0.03)"/>

  <!-- Ground -->
  <rect x="0" y="750" width="1440" height="150" fill="#071226"/>
  <!-- Ground top edge glow -->
  <ellipse cx="720" cy="750" rx="900" ry="18" fill="rgba(37,99,235,0.18)"/>

  <!-- ── MAIN SCHOOL BUILDING (center) ── -->
  <!-- Main body -->
  <rect x="480" y="420" width="480" height="330" fill="#0d2257" rx="2"/>
  <!-- Roof / pediment -->
  <polygon points="460,420 720,320 980,420" fill="#0a1c4a"/>
  <!-- Pediment triangle outline -->
  <polygon points="460,420 720,320 980,420" fill="none" stroke="rgba(100,160,255,0.3)" stroke-width="1.5"/>
  <!-- Flag pole -->
  <line x1="720" y1="320" x2="720" y2="240" stroke="rgba(180,200,255,0.5)" stroke-width="2"/>
  <!-- Flag -->
  <rect x="720" y="240" width="38" height="24" fill="#2563EB" opacity="0.85"/>
  <line x1="720" y1="240" x2="758" y2="252" stroke="none"/>

  <!-- Columns -->
  <rect x="540" y="420" width="18" height="200" fill="rgba(100,150,255,0.12)"/>
  <rect x="590" y="420" width="18" height="200" fill="rgba(100,150,255,0.12)"/>
  <rect x="830" y="420" width="18" height="200" fill="rgba(100,150,255,0.12)"/>
  <rect x="882" y="420" width="18" height="200" fill="rgba(100,150,255,0.12)"/>

  <!-- Main entrance door -->
  <rect x="680" y="600" width="80" height="150" fill="#050f2a" rx="4"/>
  <rect x="683" y="603" width="74" height="144" fill="rgba(37,99,235,0.08)" rx="3"/>
  <!-- Door arch -->
  <path d="M680,620 Q720,590 760,620" fill="none" stroke="rgba(100,160,255,0.4)" stroke-width="1.5"/>
  <!-- Door handle -->
  <circle cx="724" cy="680" r="3" fill="rgba(255,210,80,0.7)"/>

  <!-- Windows row 1 (upper) -->
  <rect x="520" y="450" width="55" height="70" fill="rgba(180,220,255,0.08)" rx="3" stroke="rgba(100,160,255,0.25)" stroke-width="1"/>
  <line x1="547" y1="450" x2="547" y2="520" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <line x1="520" y1="485" x2="575" y2="485" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <!-- window glow -->
  <rect x="520" y="450" width="55" height="70" fill="rgba(255,220,100,0.04)" rx="3"/>

  <rect x="617" y="450" width="55" height="70" fill="rgba(180,220,255,0.08)" rx="3" stroke="rgba(100,160,255,0.25)" stroke-width="1"/>
  <line x1="644" y1="450" x2="644" y2="520" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <line x1="617" y1="485" x2="672" y2="485" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>

  <rect x="768" y="450" width="55" height="70" fill="rgba(180,220,255,0.08)" rx="3" stroke="rgba(100,160,255,0.25)" stroke-width="1"/>
  <line x1="795" y1="450" x2="795" y2="520" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <line x1="768" y1="485" x2="823" y2="485" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>

  <rect x="865" y="450" width="55" height="70" fill="rgba(180,220,255,0.08)" rx="3" stroke="rgba(100,160,255,0.25)" stroke-width="1"/>
  <line x1="892" y1="450" x2="892" y2="520" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <line x1="865" y1="485" x2="920" y2="485" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>

  <!-- Windows row 2 (lower) -->
  <rect x="520" y="555" width="55" height="65" fill="rgba(255,220,100,0.07)" rx="3" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <line x1="547" y1="555" x2="547" y2="620" stroke="rgba(100,160,255,0.15)" stroke-width="1"/>
  <rect x="865" y="555" width="55" height="65" fill="rgba(255,220,100,0.07)" rx="3" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <line x1="892" y1="555" x2="892" y2="620" stroke="rgba(100,160,255,0.15)" stroke-width="1"/>

  <!-- School sign -->
  <rect x="620" y="540" width="200" height="36" fill="rgba(37,99,235,0.3)" rx="4" stroke="rgba(100,160,255,0.35)" stroke-width="1"/>
  <text x="720" y="563" text-anchor="middle" font-size="11" fill="rgba(200,220,255,0.75)" font-family="serif" font-weight="bold" letter-spacing="1">S M A N E G E R I</text>

  <!-- Steps -->
  <rect x="640" y="750" width="160" height="12" fill="rgba(100,150,255,0.12)" rx="1"/>
  <rect x="655" y="738" width="130" height="12" fill="rgba(100,150,255,0.1)" rx="1"/>
  <rect x="668" y="726" width="104" height="14" fill="rgba(100,150,255,0.08)" rx="1"/>

  <!-- ── LEFT BUILDING (smaller) ── -->
  <rect x="220" y="530" width="220" height="220" fill="#091a3e" rx="2"/>
  <polygon points="200,530 330,460 460,530" fill="#071530" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <!-- windows -->
  <rect x="240" y="560" width="40" height="50" fill="rgba(180,220,255,0.07)" rx="2" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <rect x="310" y="560" width="40" height="50" fill="rgba(255,220,100,0.06)" rx="2" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <rect x="380" y="560" width="40" height="50" fill="rgba(180,220,255,0.07)" rx="2" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <!-- door -->
  <rect x="305" y="660" width="50" height="90" fill="#040d1f" rx="3"/>

  <!-- ── RIGHT BUILDING (smaller) ── -->
  <rect x="1000" y="510" width="220" height="240" fill="#091a3e" rx="2"/>
  <polygon points="980,510 1110,435 1240,510" fill="#071530" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <rect x="1020" y="545" width="40" height="50" fill="rgba(255,220,100,0.07)" rx="2" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <rect x="1090" y="545" width="40" height="50" fill="rgba(180,220,255,0.07)" rx="2" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <rect x="1160" y="545" width="40" height="50" fill="rgba(255,220,100,0.07)" rx="2" stroke="rgba(100,160,255,0.2)" stroke-width="1"/>
  <rect x="1085" y="650" width="50" height="100" fill="#040d1f" rx="3"/>

  <!-- ── TREES ── -->
  <!-- Tree left 1 -->
  <rect x="168" y="690" width="8" height="60" fill="#1a3a1a" opacity="0.8"/>
  <ellipse cx="172" cy="680" rx="28" ry="38" fill="#0d2b0d" opacity="0.75"/>
  <ellipse cx="172" cy="660" rx="20" ry="28" fill="#143814" opacity="0.8"/>
  <!-- Tree left 2 -->
  <rect x="118" y="710" width="7" height="40" fill="#1a3a1a" opacity="0.7"/>
  <ellipse cx="122" cy="700" rx="22" ry="30" fill="#0d2b0d" opacity="0.7"/>
  <!-- Tree right 1 -->
  <rect x="1264" y="690" width="8" height="60" fill="#1a3a1a" opacity="0.8"/>
  <ellipse cx="1268" cy="680" rx="28" ry="38" fill="#0d2b0d" opacity="0.75"/>
  <ellipse cx="1268" cy="660" rx="20" ry="28" fill="#143814" opacity="0.8"/>
  <!-- Tree right 2 -->
  <rect x="1314" y="710" width="7" height="40" fill="#1a3a1a" opacity="0.7"/>
  <ellipse cx="1318" cy="700" rx="22" ry="30" fill="#0d2b0d" opacity="0.7"/>
  <!-- Tree near school left -->
  <rect x="462" y="700" width="7" height="50" fill="#1a3a1a" opacity="0.8"/>
  <ellipse cx="466" cy="688" rx="22" ry="32" fill="#0d2b0d" opacity="0.75"/>
  <!-- Tree near school right -->
  <rect x="972" y="700" width="7" height="50" fill="#1a3a1a" opacity="0.8"/>
  <ellipse cx="976" cy="688" rx="22" ry="32" fill="#0d2b0d" opacity="0.75"/>

  <!-- ── FLOATING SCHOOL ELEMENTS (decorative) ── -->
  <!-- Book left -->
  <g transform="translate(60,300) rotate(-12)" opacity="0.18">
    <rect x="0" y="0" width="48" height="62" rx="3" fill="#3B82F6"/>
    <rect x="6" y="6" width="36" height="50" rx="2" fill="#1D4ED8"/>
    <line x1="12" y1="16" x2="36" y2="16" stroke="rgba(255,255,255,0.5)" stroke-width="2"/>
    <line x1="12" y1="24" x2="36" y2="24" stroke="rgba(255,255,255,0.4)" stroke-width="1.5"/>
    <line x1="12" y1="32" x2="28" y2="32" stroke="rgba(255,255,255,0.3)" stroke-width="1.5"/>
  </g>
  <!-- Pencil right -->
  <g transform="translate(1340,280) rotate(20)" opacity="0.15">
    <rect x="0" y="0" width="12" height="70" rx="2" fill="#FBBF24"/>
    <polygon points="0,70 12,70 6,86" fill="#F59E0B"/>
    <rect x="0" y="0" width="12" height="10" fill="#9CA3AF"/>
    <line x1="6" y1="10" x2="6" y2="70" stroke="rgba(0,0,0,0.1)" stroke-width="1"/>
  </g>
  <!-- Mortarboard cap -->
  <g transform="translate(100,450) rotate(-8)" opacity="0.14">
    <ellipse cx="24" cy="8" rx="26" ry="7" fill="#2563EB"/>
    <rect x="8" y="8" width="32" height="16" rx="2" fill="#1D4ED8"/>
    <line x1="24" y1="0" x2="36" y2="24" stroke="#FBBF24" stroke-width="1.5"/>
    <circle cx="36" cy="26" r="3" fill="#FBBF24"/>
  </g>

  <!-- ── STREET LAMPS ── -->
  <g opacity="0.5">
    <line x1="400" y1="750" x2="400" y2="640" stroke="rgba(180,200,255,0.35)" stroke-width="3"/>
    <path d="M400,640 Q400,620 420,620" fill="none" stroke="rgba(180,200,255,0.35)" stroke-width="3"/>
    <circle cx="420" cy="620" r="5" fill="rgba(255,240,150,0.6)"/>
    <ellipse cx="420" cy="628" rx="12" ry="4" fill="rgba(255,240,150,0.08)"/>
  </g>
  <g opacity="0.5">
    <line x1="1040" y1="750" x2="1040" y2="640" stroke="rgba(180,200,255,0.35)" stroke-width="3"/>
    <path d="M1040,640 Q1040,620 1020,620" fill="none" stroke="rgba(180,200,255,0.35)" stroke-width="3"/>
    <circle cx="1020" cy="620" r="5" fill="rgba(255,240,150,0.6)"/>
    <ellipse cx="1020" cy="628" rx="12" ry="4" fill="rgba(255,240,150,0.08)"/>
  </g>

  <!-- Ground path / road -->
  <rect x="550" y="750" width="340" height="6" fill="rgba(100,150,255,0.1)" rx="3"/>
</svg>

<div class="wrapper">

    {{-- ════ LEFT PANEL ════ --}}
    <div class="left-panel">
        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
            </div>
            <div class="brand-name">
                Sistem Absensi
                <span>Manajemen Kehadiran Digital</span>
            </div>
        </div>

        <div class="left-content">
            <h2 class="left-headline">Pantau kehadiran<br>lebih cerdas.</h2>
            <p class="left-desc">Platform digital untuk mencatat dan memantau absensi secara real-time, akurat, dan efisien.</p>
            <ul class="feature-list">
                <li class="feature-item">
                    <div class="feature-dot">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    </div>
                    Rekap absensi otomatis harian
                </li>
                <li class="feature-item">
                    <div class="feature-dot">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    </div>
                    Laporan lengkap & dapat diekspor
                </li>
                <li class="feature-item">
                    <div class="feature-dot">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    </div>
                    Akses aman berbasis peran pengguna
                </li>
            </ul>
        </div>

        <div class="left-footer">
            <div class="step-dot active"></div>
            <div class="step-dot"></div>
            <div class="step-dot"></div>
        </div>
    </div>

    {{-- ════ RIGHT PANEL ════ --}}
    <div class="right-panel">
        <p class="panel-label">Sistem Absensi</p>
        <h1 class="panel-title" id="panel-title">
            {{ request()->routeIs('register') ? 'Buat Akun' : 'Selamat Datang' }}
        </h1>
        <p class="panel-sub" id="panel-sub">
            {{ request()->routeIs('register') ? 'Isi data berikut untuk mendaftar' : 'Masuk untuk melanjutkan ke dashboard' }}
        </p>

        <div class="tab-bar">
            <button class="tab-btn {{ request()->routeIs('login') ? 'active' : '' }}"
                onclick="switchTab('login')">Masuk</button>
            <button class="tab-btn {{ request()->routeIs('register') ? 'active' : '' }}"
                onclick="switchTab('register')">Daftar</button>
        </div>

        {{-- LOGIN --}}
        <div class="form-section {{ request()->routeIs('login') ? 'active' : '' }}" id="form-login">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field-group">
                    <label class="field-label">Email</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        <input class="field-input" type="email" name="email"
                            value="{{ old('email') }}" placeholder="contoh@sekolah.sch.id" required autofocus />
                    </div>
                    @error('email') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                        <input class="field-input" type="password" name="password"
                            placeholder="••••••••" required />
                    </div>
                    @error('password') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="bottom-row">
                    <div class="remember-row">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Ingat saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa kata sandi?</a>
                    @endif
                </div>
                <button type="submit" class="btn-submit">Masuk →</button>
            </form>
        </div>

        {{-- REGISTER --}}
        <div class="form-section {{ request()->routeIs('register') ? 'active' : '' }}" id="form-register">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="field-group">
                    <label class="field-label">Nama Lengkap</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <input class="field-input" type="text" name="name"
                            value="{{ old('name') }}" placeholder="Nama lengkap" required />
                    </div>
                    @error('name') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Email</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        <input class="field-input" type="email" name="email"
                            value="{{ old('email') }}" placeholder="contoh@sekolah.sch.id" required />
                    </div>
                    @error('email') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                        <input class="field-input" type="password" name="password"
                            placeholder="••••••••" required />
                    </div>
                    @error('password') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                        <input class="field-input" type="password" name="password_confirmation"
                            placeholder="••••••••" required />
                    </div>
                </div>
                <button type="submit" class="btn-submit" style="margin-top: 4px;">Daftar →</button>
            </form>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    document.getElementById('form-login').classList.toggle('active', tab === 'login');
    document.getElementById('form-register').classList.toggle('active', tab === 'register');

    document.querySelectorAll('.tab-btn').forEach((btn, i) => {
        btn.classList.toggle('active', (i === 0 && tab === 'login') || (i === 1 && tab === 'register'));
    });

    const titles = {
        login: { title: 'Selamat Datang', sub: 'Masuk untuk melanjutkan ke dashboard' },
        register: { title: 'Buat Akun', sub: 'Isi data berikut untuk mendaftar' }
    };
    document.getElementById('panel-title').textContent = titles[tab].title;
    document.getElementById('panel-sub').textContent = titles[tab].sub;
}
</script>
</body>
</html>