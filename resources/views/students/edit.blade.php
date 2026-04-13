@extends('layouts.app')

@section('content')

<style>
    .form-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 28px;
        padding-bottom: 24px;
        border-bottom: 1px solid #E8EBF0;
    }

    .form-header-icon {
        width: 44px;
        height: 44px;
        background: #ECFDF5;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #10B981;
        flex-shrink: 0;
    }

    .form-header-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #10B981;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-header-label::before {
        content: '';
        width: 16px;
        height: 2px;
        background: #10B981;
        border-radius: 2px;
        display: inline-block;
    }

    .form-header h1 {
        font-size: 26px;
        font-weight: 700;
        letter-spacing: -0.5px;
        color: #111827;
        margin: 0;
    }

    .form-card {
        background: #ffffff;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        overflow: hidden;
    }

    .form-card-header {
        padding: 16px 24px;
        border-bottom: 1px solid #E8EBF0;
        display: flex;
        align-items: center;
        gap: 8px;
        background: #FAFAFA;
    }

    .form-card-header span {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
    }

    .form-card-header i {
        font-size: 13px;
        color: #9CA3AF;
    }

    .form-card-body {
        padding: 28px 24px;
    }

    .field-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .field-group.full { grid-template-columns: 1fr; }

    .field-wrap { display: flex; flex-direction: column; gap: 6px; }

    .field-label {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .field-label .optional {
        font-size: 10px;
        font-weight: 500;
        color: #9CA3AF;
        background: #F3F4F6;
        padding: 2px 7px;
        border-radius: 10px;
    }

    .field-input {
        height: 42px;
        border: 1px solid #E8EBF0;
        border-radius: 8px;
        padding: 0 14px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #111827;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
        width: 100%;
        outline: none;
    }

    .field-input::placeholder { color: #9CA3AF; }

    .field-input:focus {
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
    }

    .field-hint {
        font-size: 11px;
        color: #9CA3AF;
        line-height: 1.4;
    }

    .field-hint i { margin-right: 3px; }

    .form-divider {
        height: 1px;
        background: #F3F4F6;
        margin: 4px 0 24px;
    }

    .section-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #9CA3AF;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #F3F4F6;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        border-top: 1px solid #E8EBF0;
        background: #FAFAFA;
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #10B981;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 22px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-submit:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16,185,129,0.25);
    }

    .btn-submit i { font-size: 13px; }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: none;
        border: 1px solid #E8EBF0;
        border-radius: 8px;
        padding: 10px 18px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #6B7280;
        text-decoration: none;
        transition: all 0.15s;
    }

    .btn-back:hover {
        background: #F3F4F6;
        color: #111827;
        text-decoration: none;
    }

    /* Mobile */
    @media (max-width: 640px) {
        .form-header { flex-direction: column; align-items: flex-start; gap: 10px; }
        .form-header h1 { font-size: 22px; }
        .field-group { grid-template-columns: 1fr; gap: 14px; }
        .form-card-body { padding: 20px 16px; }
        .form-actions { padding: 16px; flex-direction: column; align-items: stretch; }
        .btn-submit, .btn-back { justify-content: center; }
    }
</style>

<!-- Header -->
<div class="form-header">
    <div class="form-header-icon">
        <i class="fas fa-user-edit"></i>
    </div>
    <div>
        <div class="form-header-label">Edit Data</div>
        <h1>Edit Siswa</h1>
    </div>
</div>

<!-- Form Card -->
<div class="form-card">
    <div class="form-card-header">
        <i class="fas fa-id-card"></i>
        <span>Data Siswa</span>
    </div>

    <form method="POST" action="{{ route('students.update', $student->id) }}">
        @csrf
        @method('PUT')

        <div class="form-card-body">

            <!-- Identitas -->
            <div class="section-label">Identitas</div>
            <div class="field-group">
                <div class="field-wrap">
                    <label class="field-label">Nama Siswa</label>
                    <input type="text" name="name" class="field-input"
                           value="{{ old('name', $student->name) }}"
                           placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="field-wrap">
                    <label class="field-label">NIS</label>
                    <input type="text" name="nis" class="field-input"
                           value="{{ old('nis', $student->nis) }}"
                           placeholder="Nomor Induk Siswa" required>
                </div>
            </div>

            <div class="field-group">
                <div class="field-wrap">
                    <label class="field-label">Kelas</label>
                    <input type="text" name="kelas" class="field-input"
                           value="{{ old('kelas', $student->kelas) }}"
                           placeholder="Contoh: 10A" required>
                </div>
            </div>

            <div class="form-divider"></div>

            <!-- Kontak Orang Tua -->
            <div class="section-label">Kontak Orang Tua</div>
            <div class="field-group">
                <div class="field-wrap">
                    <label class="field-label">Nomor WhatsApp</label>
                    <input type="text" name="parent_phone" class="field-input"
                           value="{{ old('parent_phone', $student->parent_phone) }}"
                           placeholder="6281234567890" maxlength="15">
                    <span class="field-hint">
                        <i class="fas fa-info-circle"></i>
                        Tanpa tanda + atau spasi. Contoh: 6281234567890
                    </span>
                </div>
                <div class="field-wrap">
                    <label class="field-label">
                        Telegram Chat ID
                        <span class="optional">Opsional</span>
                    </label>
                    <input type="text" name="telegram_chat_id" class="field-input"
                           value="{{ old('telegram_chat_id', $student->telegram_chat_id) }}"
                           placeholder="Contoh: 123456789">
                    <span class="field-hint">
                        <i class="fas fa-info-circle"></i>
                        Chat ke bot → ketik /start → copy Chat ID
                    </span>
                </div>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                Simpan Perubahan
            </button>
            <a href="{{ route('students.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Batal
            </a>
        </div>
    </form>
</div>

@endsection