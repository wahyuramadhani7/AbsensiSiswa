@extends('layouts.app')

@section('content')

<style>
    .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 28px;
        padding-bottom: 24px;
        border-bottom: 1px solid #E8EBF0;
    }

    .page-header-icon {
        width: 44px;
        height: 44px;
        background: #EDE9FE;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #8B5CF6;
        flex-shrink: 0;
    }

    .page-header-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #8B5CF6;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .page-header-label::before {
        content: '';
        width: 16px;
        height: 2px;
        background: #8B5CF6;
        border-radius: 2px;
        display: inline-block;
    }

    .page-header h1 {
        font-size: 26px;
        font-weight: 700;
        letter-spacing: -0.5px;
        color: #111827;
        margin: 0;
    }

    /* Alerts */
    .alert-custom {
        display: flex;
        align-items: center;
        gap: 10px;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 16px;
    }

    .alert-custom i { font-size: 15px; }

    .alert-success-c {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .alert-success-c i { color: #10B981; }

    .alert-danger-c {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .alert-danger-c i { color: #EF4444; }

    .alert-info-c {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1E40AF;
    }

    .alert-info-c i { color: #2563EB; }

    /* Layout grid */
    .scan-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 16px;
        align-items: start;
    }

    @media (max-width: 768px) {
        .scan-layout { grid-template-columns: 1fr; }
    }

    /* Main scan card */
    .scan-card {
        background: #fff;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        overflow: hidden;
    }

    .scan-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 20px;
        border-bottom: 1px solid #E8EBF0;
        background: #FAFAFA;
    }

    .scan-card-header-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #D1D5DB;
        transition: background 0.3s;
    }

    .scan-card-header-dot.active {
        background: #10B981;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(16,185,129,0.4); }
        50%       { opacity: 0.8; box-shadow: 0 0 0 4px rgba(16,185,129,0); }
    }

    .scan-card-header span {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
    }

    .scan-card-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }

    /* Camera viewfinder frame */
    .camera-frame {
        width: 100%;
        max-width: 480px;
        position: relative;
    }

    .camera-frame #reader {
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid #E8EBF0;
        background: #F9FAFB;
        min-height: 240px;
    }

    /* Corner decorators */
    .camera-frame::before,
    .camera-frame::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border-color: #8B5CF6;
        border-style: solid;
        z-index: 10;
        pointer-events: none;
    }

    .camera-frame::before {
        top: 8px; left: 8px;
        border-width: 3px 0 0 3px;
        border-radius: 4px 0 0 0;
    }

    .camera-frame::after {
        bottom: 8px; right: 8px;
        border-width: 0 3px 3px 0;
        border-radius: 0 0 4px 0;
    }

    /* Scan buttons */
    .scan-buttons { display: flex; gap: 10px; }

    .btn-start {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #8B5CF6;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 11px 28px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-start:hover {
        background: #7C3AED;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(139,92,246,0.3);
    }

    .btn-start:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .btn-stop {
        display: none;
        align-items: center;
        gap: 8px;
        background: #FEF2F2;
        color: #EF4444;
        border: 1px solid #FECACA;
        border-radius: 9px;
        padding: 11px 28px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-stop:hover {
        background: #FEE2E2;
        border-color: #FCA5A5;
    }

    .scan-hint {
        font-size: 12px;
        color: #9CA3AF;
        text-align: center;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .scan-hint i { font-size: 11px; }

    /* Manual card */
    .manual-card {
        background: #fff;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        overflow: hidden;
    }

    .manual-card-header {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 14px 20px;
        border-bottom: 1px solid #E8EBF0;
        background: #FAFAFA;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
    }

    .manual-card-header i { color: #9CA3AF; font-size: 13px; }

    .manual-card-body { padding: 20px; }

    .manual-desc {
        font-size: 12px;
        color: #6B7280;
        margin-bottom: 14px;
        line-height: 1.5;
    }

    .manual-input {
        width: 100%;
        height: 44px;
        border: 1px solid #E8EBF0;
        border-radius: 8px;
        padding: 0 14px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        text-align: center;
        letter-spacing: 1px;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        margin-bottom: 12px;
    }

    .manual-input::placeholder {
        font-weight: 400;
        letter-spacing: 0;
        color: #9CA3AF;
    }

    .manual-input:focus {
        border-color: #8B5CF6;
        box-shadow: 0 0 0 3px rgba(139,92,246,0.1);
    }

    .btn-manual-submit {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #111827;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 11px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-manual-submit:hover {
        background: #1F2937;
        transform: translateY(-1px);
    }

    /* Info tile bawah manual */
    .info-tip {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        background: #EDE9FE;
        border-radius: 9px;
        padding: 11px 13px;
        margin-top: 14px;
    }

    .info-tip i { color: #8B5CF6; font-size: 13px; margin-top: 1px; flex-shrink: 0; }

    .info-tip span { font-size: 12px; color: #5B21B6; line-height: 1.5; }
</style>

<!-- Header -->
<div class="page-header">
    <div class="page-header-icon">
        <i class="fas fa-qrcode"></i>
    </div>
    <div>
        <div class="page-header-label">Hadir Hari Ini</div>
        <h1>Scan Absensi</h1>
    </div>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="alert-custom alert-success-c">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-custom alert-danger-c">
        <i class="fas fa-times-circle"></i>
        {{ session('error') }}
    </div>
@endif

@if(session('info'))
    <div class="alert-custom alert-info-c">
        <i class="fas fa-info-circle"></i>
        {{ session('info') }}
    </div>
@endif

<!-- Layout -->
<div class="scan-layout">

    <!-- Kamera -->
    <div class="scan-card">
        <div class="scan-card-header">
            <div class="scan-card-header-dot" id="statusDot"></div>
            <span id="statusText">Kamera tidak aktif</span>
        </div>
        <div class="scan-card-body">
            <div class="camera-frame">
                <div id="reader"></div>
            </div>

            <div class="scan-buttons">
                <button class="btn-start" id="startBtn">
                    <i class="fas fa-video"></i>
                    Mulai Scan Kamera
                </button>
                <button class="btn-stop" id="stopBtn">
                    <i class="fas fa-stop"></i>
                    Berhenti
                </button>
            </div>

            <div class="scan-hint">
                <i class="fas fa-info-circle"></i>
                Arahkan kamera ke barcode pada ID Card siswa
            </div>
        </div>
    </div>

    <!-- Manual -->
    <div class="manual-card">
        <div class="manual-card-header">
            <i class="fas fa-keyboard"></i>
            Input Manual
        </div>
        <div class="manual-card-body">
            <p class="manual-desc">
                Gunakan input ini jika kamera tidak tersedia atau barcode tidak terbaca.
            </p>
            <form method="POST" action="{{ route('attendance.store') }}">
                @csrf
                <input type="text" name="card_code"
                       class="manual-input"
                       placeholder="STD-000001"
                       autocomplete="off"
                       autofocus>
                <button type="submit" class="btn-manual-submit">
                    <i class="fas fa-check"></i>
                    Catat Absensi
                </button>
            </form>

            <div class="info-tip">
                <i class="fas fa-lightbulb"></i>
                <span>Kode kartu tersedia di halaman ID Card masing-masing siswa.</span>
            </div>
        </div>
    </div>

</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let scanner = null;

    const startBtn  = document.getElementById('startBtn');
    const stopBtn   = document.getElementById('stopBtn');
    const statusDot = document.getElementById('statusDot');
    const statusTxt = document.getElementById('statusText');

    function setActive(active) {
        if (active) {
            statusDot.classList.add('active');
            statusTxt.textContent = 'Kamera aktif — menunggu barcode...';
            startBtn.style.display = 'none';
            stopBtn.style.display  = 'inline-flex';
        } else {
            statusDot.classList.remove('active');
            statusTxt.textContent  = 'Kamera tidak aktif';
            startBtn.style.display = 'inline-flex';
            stopBtn.style.display  = 'none';
            startBtn.disabled      = false;
            startBtn.innerHTML     = '<i class="fas fa-video"></i> Mulai Scan Kamera';
        }
    }

    function onScanSuccess(decodedText) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('attendance.store') }}";

        const token = document.createElement('input');
        token.type  = 'hidden';
        token.name  = '_token';
        token.value = "{{ csrf_token() }}";
        form.appendChild(token);

        const code  = document.createElement('input');
        code.type   = 'hidden';
        code.name   = 'card_code';
        code.value  = decodedText;
        form.appendChild(code);

        document.body.appendChild(form);
        form.submit();
    }

    startBtn.addEventListener('click', function () {
        this.disabled     = true;
        this.innerHTML    = '<i class="fas fa-spinner fa-spin"></i> Menyiapkan...';

        scanner = new Html5Qrcode('reader');

        scanner.start(
            { facingMode: 'environment' },
            { fps: 15, qrbox: { width: 280, height: 160 }, disableFlip: true },
            onScanSuccess
        ).then(() => {
            setActive(true);
        }).catch(err => {
            console.error(err);
            alert('Gagal mengakses kamera. Pastikan izin kamera sudah diberikan.');
            setActive(false);
        });
    });

    stopBtn.addEventListener('click', function () {
        if (scanner) {
            scanner.stop().then(() => {
                scanner = null;
                setActive(false);
            });
        }
    });
</script>

@endsection