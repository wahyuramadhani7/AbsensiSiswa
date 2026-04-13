@extends('layouts.app')

@section('content')

<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
        padding-bottom: 24px;
        border-bottom: 1px solid #E8EBF0;
        gap: 16px;
        flex-wrap: wrap;
    }

    .page-header-left { display: flex; align-items: center; gap: 14px; }

    .page-header-icon {
        width: 44px;
        height: 44px;
        background: #FFF1F2;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #F43F5E;
        flex-shrink: 0;
    }

    .page-header-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #F43F5E;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .page-header-label::before {
        content: '';
        width: 16px;
        height: 2px;
        background: #F43F5E;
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

    /* Filter bar */
    .filter-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-input {
        height: 38px;
        border: 1px solid #E8EBF0;
        border-radius: 8px;
        padding: 0 12px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: #111827;
        background: #fff;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .filter-input:focus {
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
    }

    .filter-input::placeholder { color: #9CA3AF; }

    .btn-filter {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 38px;
        background: #F43F5E;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 0 16px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
    }

    .btn-filter:hover {
        background: #E11D48;
        color: #fff;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(244,63,94,0.25);
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 38px;
        background: #fff;
        color: #6B7280;
        border: 1px solid #E8EBF0;
        border-radius: 8px;
        padding: 0 14px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
    }

    .btn-reset:hover {
        background: #F3F4F6;
        color: #111827;
        text-decoration: none;
    }

    /* Tombol Kirim ke Semua */
    .btn-bulk-wa {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #25D366;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
    }

    .btn-bulk-wa:hover {
        background: #20ba5a;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.35);
        text-decoration: none;
    }

    /* Stats row */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .stat-tile {
        background: #fff;
        border: 1px solid #E8EBF0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .si-rose   { background: #FFF1F2; color: #F43F5E; }
    .si-blue   { background: #EFF6FF; color: #2563EB; }
    .si-violet { background: #EDE9FE; color: #8B5CF6; }

    .stat-label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #9CA3AF;
        margin-bottom: 3px;
    }

    .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        line-height: 1;
    }

    /* Table */
    .table-card {
        background: #fff;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        overflow: hidden;
    }

    .table-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-bottom: 1px solid #E8EBF0;
        background: #FAFAFA;
    }

    .table-card-header-left {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
    }

    .table-card-header-left i { color: #9CA3AF; font-size: 13px; }

    .total-badge {
        background: #FFF1F2;
        color: #F43F5E;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 20px;
    }

    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead tr {
        background: #F9FAFB;
        border-bottom: 1px solid #E8EBF0;
    }

    .data-table thead th {
        padding: 11px 16px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #6B7280;
        text-align: left;
        white-space: nowrap;
    }

    .data-table tbody tr {
        border-bottom: 1px solid #F3F4F6;
        transition: background 0.12s;
    }

    .data-table tbody tr:last-child { border-bottom: none; }
    .data-table tbody tr:hover { background: #F9FAFB; }

    .data-table tbody td {
        padding: 13px 16px;
        font-size: 13px;
        color: #374151;
        vertical-align: middle;
    }

    .name-cell { display: flex; align-items: center; gap: 10px; }

    .student-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #DBEAFE;
        color: #2563EB;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .student-name { font-weight: 600; color: #111827; }

    .badge-kelas {
        background: #EDE9FE;
        color: #6D28D9;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 20px;
    }

    .date-cell {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .date-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        flex-shrink: 0;
    }

    .date-text { font-weight: 500; color: #374151; }

    /* Tombol WA per siswa */
    .btn-wa {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #25D366;
        color: #fff;
        border: none;
        border-radius: 7px;
        padding: 6px 12px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
    }

    .btn-wa:hover {
        background: #20ba5a;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37, 211, 102, 0.3);
        text-decoration: none;
    }

    .action-cell {
        text-align: right;
        white-space: nowrap;
    }

    /* Empty state */
    .empty-state {
        padding: 56px 24px;
        text-align: center;
    }

    .empty-icon {
        width: 56px;
        height: 56px;
        background: #F3F4F6;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #9CA3AF;
        margin: 0 auto 16px;
    }

    .empty-state p { font-size: 14px; color: #6B7280; margin: 0; }

    /* Pagination */
    .pagination-wrap {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrap .pagination { margin: 0; }

    .pagination-wrap .page-link {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: #374151;
        border-color: #E8EBF0;
        border-radius: 7px !important;
        margin: 0 2px;
        padding: 6px 12px;
    }

    .pagination-wrap .page-item.active .page-link {
        background: #F43F5E;
        border-color: #F43F5E;
        color: #fff;
    }

    .pagination-wrap .page-link:hover {
        background: #F3F4F6;
        color: #111827;
        border-color: #E8EBF0;
    }

    /* Mobile */
    @media (max-width: 640px) {
        .page-header       { flex-direction: column; align-items: flex-start; }
        .page-header h1    { font-size: 22px; }
        .filter-bar        { width: 100%; }
        .stats-row         { grid-template-columns: 1fr; gap: 8px; }
        .pagination-wrap   { justify-content: center; }
    }
</style>

<!-- Header -->
<div class="page-header">
    <div class="page-header-left">
        <div class="page-header-icon">
            <i class="fas fa-chart-bar"></i>
        </div>
        <div>
            <div class="page-header-label">Laporan</div>
            <h1>Rekap Absensi</h1>
        </div>
    </div>

    <!-- Filter + Tombol Kirim ke Semua -->
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
        <form method="GET" action="{{ route('attendance.index') }}" class="filter-bar" style="margin: 0;">
            <input type="date" name="tanggal" class="filter-input"
                   value="{{ request('tanggal') }}">
            <input type="text" name="kelas" class="filter-input"
                   placeholder="Filter kelas..." style="width:130px;"
                   value="{{ request('kelas') }}">
            <button type="submit" class="btn-filter">
                <i class="fas fa-filter"></i> Filter
            </button>
        </form>

        @if($attendances->count() > 0)
            @php
                $tanggal = request('tanggal') 
                    ? \Carbon\Carbon::parse(request('tanggal'))->translatedFormat('d F Y') 
                    : \Carbon\Carbon::now()->translatedFormat('d F Y');
                
                $bulkMessage = "Assalamu'alaikum%0A%0A";
                $bulkMessage .= "Yth. Orang Tua/Wali Siswa,%0A%0A";
                $bulkMessage .= "Berikut kami informasikan rekap kehadiran siswa pada:%0A";
                $bulkMessage .= "Tanggal: " . $tanggal . "%0A%0A";
                $bulkMessage .= "Terima kasih atas perhatian dan kerjasamanya.%0A";
                $bulkMessage .= "Salam,%0A";
                $bulkMessage .= "Sekolah";
            @endphp

            <a href="https://wa.me/?text={{ $bulkMessage }}" 
               class="btn-bulk-wa" 
               target="_blank"
               title="Buka WhatsApp dan kirim ke semua orang tua">
                <i class="fab fa-whatsapp"></i>
                Kirim WA ke Semua Orang Tua
            </a>
        @endif
    </div>
</div>

<!-- Stats -->
<div class="stats-row">
    <div class="stat-tile">
        <div class="stat-icon si-rose"><i class="fas fa-clipboard-list"></i></div>
        <div>
            <div class="stat-label">Total Absensi</div>
            <div class="stat-value">{{ $attendances->total() }}</div>
        </div>
    </div>
    <div class="stat-tile">
        <div class="stat-icon si-blue"><i class="fas fa-calendar-day"></i></div>
        <div>
            <div class="stat-label">Hari Ini</div>
            <div class="stat-value">
                {{ \App\Models\Attendance::where('attendance_date', today()->toDateString())->count() }}
            </div>
        </div>
    </div>
    <div class="stat-tile">
        <div class="stat-icon si-violet"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-label">Kelas Aktif</div>
            <div class="stat-value">
                {{ $attendances->unique('student.kelas')->count() }}
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="table-card">
    <div class="table-card-header">
        <div class="table-card-header-left">
            <i class="fas fa-list"></i>
            Riwayat Kehadiran
        </div>
        <span class="total-badge">{{ $attendances->total() }} data</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th class="action-cell">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $a)
                <tr>
                    <td>
                        <div class="date-cell">
                            <div class="date-dot"></div>
                            <span class="date-text">
                                {{ \Carbon\Carbon::parse($a->attendance_date)->translatedFormat('d M Y') }}
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="name-cell">
                            <div class="student-avatar">
                                {{ strtoupper(substr($a->student->name ?? 'N/A', 0, 1)) }}
                            </div>
                            <span class="student-name">{{ $a->student->name ?? 'Siswa Tidak Ditemukan' }}</span>
                        </div>
                    </td>
                    <td>{{ $a->student->nis ?? '-' }}</td>
                    <td><span class="badge-kelas">{{ $a->student->kelas ?? '-' }}</span></td>
                    <td class="action-cell">
                        @if($a->student && $a->student->parent_phone)
                            @php
                                $pesan = "Assalamu'alaikum%0A%0A";
                                $pesan .= "Yth. Orang Tua/Wali dari *{$a->student->name}*%0A";
                                $pesan .= "Kelas: {$a->student->kelas}%0A%0A";
                                $pesan .= "Kami informasikan bahwa siswa tersebut **hadir** pada:%0A";
                                $pesan .= "Tanggal: " . \Carbon\Carbon::parse($a->attendance_date)->translatedFormat('d F Y') . "%0A%0A";
                                $pesan .= "Terima kasih atas perhatiannya.%0A";
                                $pesan .= "Salam,%0A";
                                $pesan .= "Sekolah";
                            @endphp

                            <a href="https://wa.me/{{ $a->student->parent_phone }}?text={{ $pesan }}" 
                               class="btn-wa" target="_blank">
                                <i class="fab fa-whatsapp"></i>
                                Kirim WA
                            </a>
                        @endif

                        <form action="{{ route('attendance.destroy', $a->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus absensi {{ addslashes($a->student->name ?? '') }} tanggal {{ $a->attendance_date }}?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <p>Belum ada data absensi{{ request('tanggal') ? ' untuk tanggal ini' : '' }}.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($attendances->hasPages())
    <div class="pagination-wrap">
        {{ $attendances->links() }}
    </div>
@endif

@endsection