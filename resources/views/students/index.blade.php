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
    }

    .page-header-left { display: flex; align-items: center; gap: 14px; }

    .page-header-icon {
        width: 44px;
        height: 44px;
        background: #EFF6FF;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #2563EB;
        flex-shrink: 0;
    }

    .page-header-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #2563EB;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .page-header-label::before {
        content: '';
        width: 16px;
        height: 2px;
        background: #2563EB;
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

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #2563EB;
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
        flex-shrink: 0;
    }

    .btn-add:hover {
        background: #1D4ED8;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37,99,235,0.25);
        text-decoration: none;
    }

    /* Alert */
    .alert-success-custom {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #065F46;
        margin-bottom: 20px;
    }

    .alert-success-custom i { color: #10B981; font-size: 15px; }

    /* Table Card */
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
        background: #EFF6FF;
        color: #2563EB;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 20px;
    }

    /* Table */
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

    /* Student name cell */
    .student-name {
        font-weight: 600;
        color: #111827;
    }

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
        margin-right: 9px;
        flex-shrink: 0;
    }

    .name-cell { display: flex; align-items: center; }

    /* Badges */
    .badge-kelas {
        background: #EDE9FE;
        color: #6D28D9;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 20px;
    }

    .badge-wa {
        background: #ECFDF5;
        color: #065F46;
        font-size: 11px;
        font-weight: 500;
        padding: 3px 9px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .badge-wa i { font-size: 10px; }

    .text-empty {
        color: #D1D5DB;
        font-size: 12px;
        font-style: italic;
    }

    .card-code {
        font-family: 'Courier New', monospace;
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        background: #F3F4F6;
        padding: 3px 8px;
        border-radius: 5px;
        letter-spacing: 0.5px;
    }

    /* Action buttons */
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        padding: 5px 11px;
        border-radius: 7px;
        transition: all 0.15s;
        white-space: nowrap;
    }

    .btn-edit {
        background: #EFF6FF;
        color: #1E40AF;
        border: 1px solid #BFDBFE;
    }

    .btn-edit:hover {
        background: #DBEAFE;
        color: #1E3A8A;
    }

    .btn-idcard {
        background: #ECFDF5;
        color: #065F46;
        border: 1px solid #A7F3D0;
    }

    .btn-idcard:hover {
        background: #D1FAE5;
        color: #064E3B;
    }

    .btn-delete {
        background: #FEE2E2;
        color: #B91C1C;
        border: 1px solid #FECACA;
        margin-left: 6px;
    }

    .btn-delete:hover {
        background: #FECACA;
        color: #991B1B;
        border-color: #F87171;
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

    .empty-state p {
        font-size: 14px;
        color: #6B7280;
        margin: 0 0 16px;
    }

    /* Pagination */
    .pagination-wrap {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrap .pagination {
        margin: 0;
    }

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
        background: #2563EB;
        border-color: #2563EB;
        color: #fff;
    }

    .pagination-wrap .page-link:hover {
        background: #F3F4F6;
        color: #111827;
        border-color: #E8EBF0;
    }

    /* Mobile */
    @media (max-width: 640px) {
        .page-header { flex-direction: column; align-items: flex-start; }
        .page-header h1 { font-size: 22px; }
        .btn-add { width: 100%; justify-content: center; }

        .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        .data-table thead th,
        .data-table tbody td { padding: 10px 12px; }

        .pagination-wrap { justify-content: center; }
    }
</style>

<!-- Header -->
<div class="page-header">
    <div class="page-header-left">
        <div class="page-header-icon">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <div class="page-header-label">Data Siswa</div>
            <h1>Daftar Siswa</h1>
        </div>
    </div>
    <a href="{{ route('students.create') }}" class="btn-add">
        <i class="fas fa-user-plus"></i>
        Tambah Siswa Baru
    </a>
</div>

<!-- Alert -->
@if(session('success'))
    <div class="alert-success-custom">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

<!-- Table Card -->
<div class="table-card">
    <div class="table-card-header">
        <div class="table-card-header-left">
            <i class="fas fa-list"></i>
            Semua Siswa
        </div>
        <span class="total-badge">{{ $students->total() }} siswa</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>WA Orang Tua</th>
                    <th>Card Code</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                <tr>
                    <td>
                        <div class="name-cell">
                            <div class="student-avatar">
                                {{ strtoupper(substr($s->name, 0, 1)) }}
                            </div>
                            <span class="student-name">{{ $s->name }}</span>
                        </div>
                    </td>
                    <td>{{ $s->nis }}</td>
                    <td><span class="badge-kelas">{{ $s->kelas }}</span></td>
                    <td>
                        @if($s->parent_phone)
                            <span class="badge-wa">
                                <i class="fab fa-whatsapp"></i>
                                {{ $s->parent_phone }}
                            </span>
                        @else
                            <span class="text-empty">Belum diisi</span>
                        @endif
                    </td>
                    <td><span class="card-code">{{ $s->card_code }}</span></td>
                    <td>
                        <!-- Tombol Edit -->
                        <a href="{{ route('students.edit', $s) }}" 
                           class="action-btn btn-edit">
                            <i class="fas fa-edit"></i>
                            Edit
                        </a>

                        <!-- Tombol ID Card -->
                        <a href="{{ route('students.idcard', $s) }}" 
                           class="action-btn btn-idcard" target="_blank">
                            <i class="fas fa-id-card"></i>
                            ID Card
                        </a>
                        
                        <!-- Tombol Hapus -->
                        <form action="{{ route('students.destroy', $s) }}" 
                              method="POST" 
                              style="display: inline;"
                              onsubmit="return confirmDelete(event, '{{ $s->name }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn btn-delete">
                                <i class="fas fa-trash"></i>
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <p>Belum ada siswa terdaftar.</p>
                            <a href="{{ route('students.create') }}" class="btn-add" style="display:inline-flex;">
                                <i class="fas fa-user-plus"></i>
                                Tambah Siswa Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($students->hasPages())
    <div class="pagination-wrap">
        {{ $students->links() }}
    </div>
@endif

@endsection

@push('scripts')
<script>
function confirmDelete(e, studentName) {
    e.preventDefault();
    
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        html: `Siswa <strong>${studentName}</strong> akan dihapus secara permanen.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#B91C1C',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            e.target.submit();
        }
    });
}
</script>
@endpush