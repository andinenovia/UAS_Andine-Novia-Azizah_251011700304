@extends('admin.layout')

@section('title', 'Tambah Jadwal')

@section('content')

<style>
    .form-header {
        background: linear-gradient(110deg, #29243A, #49304F, #C21870);
        padding: 28px;
        border-radius: 17px;
        color: white;
        margin-bottom: 25px;
    }

    .form-header h2 {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .form-header p {
        color: #eadce8;
        font-size: 12px;
        margin-bottom: 0;
    }

    .form-container {
        max-width: 850px;
        margin: auto;
        background: white;
        padding: 30px;
        border-radius: 17px;
        border: 1px solid #f0ebf3;
        box-shadow: 0 5px 20px rgba(41,36,58,.04);
    }

    .form-section-title {
        font-weight: 700;
        color: #29243A;
        margin-bottom: 5px;
    }

    .form-description {
        color: #898391;
        font-size: 12px;
        margin-bottom: 25px;
    }

    .form-label {
        color: #29243A;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control {
        padding: 12px 14px;
        border: 1px solid #e8e3ec;
        border-radius: 10px;
        font-size: 13px;
    }

    .form-control:focus {
        border-color: #E84393;
        box-shadow: 0 0 0 4px rgba(232,67,147,.10);
    }

    .input-group-icon {
        color: #E84393;
        margin-right: 5px;
    }

    .form-text {
        font-size: 11px;
        color: #898391;
    }

    .btn-save {
        background: linear-gradient(100deg, #E84393, #C21870);
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 22px;
        font-weight: 600;
        font-size: 13px;
    }

    .btn-save:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(194,24,112,.2);
    }

    .btn-cancel {
        background: #f1edf3;
        color: #62576B;
        border: none;
        border-radius: 9px;
        padding: 11px 22px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #e6dfea;
        color: #29243A;
    }

    .upload-box {
        background: #FBF8FC;
        border: 1px dashed #d9c9dc;
        border-radius: 12px;
        padding: 18px;
    }
</style>

{{-- HEADER --}}
<div class="form-header">
    <span class="badge rounded-pill mb-2"
          style="background:rgba(255,255,255,.15);color:white;">
        <i class="bi bi-plus-circle"></i> ADD NEW EVENT
    </span>

    <h2>TAMBAH JADWAL PERTANDINGAN</h2>
    <p>Lengkapi formulir berikut untuk menambahkan event baru ke ArenaMatch.</p>
</div>

{{-- FORM --}}
<div class="form-container">

    <h5 class="form-section-title">
        <i class="bi bi-pencil-square me-2" style="color:#E84393;"></i>
        Informasi Pertandingan
    </h5>

    <p class="form-description">
        Pastikan seluruh informasi yang dimasukkan sudah benar.
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-circle me-1"></i>
                Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pertandingan.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-upc-scan input-group-icon"></i> ID Event
            </label>

            <input type="text"
                   name="id_event"
                   class="form-control"
                   value="{{ old('id_event') }}"
                   placeholder="Contoh: EVT001"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-image input-group-icon"></i> Gambar Event
            </label>

            <div class="upload-box">
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png">

                <div class="form-text mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-trophy input-group-icon"></i> Nama Event
            </label>

            <input type="text"
                   name="nama_event"
                   class="form-control"
                   value="{{ old('nama_event') }}"
                   placeholder="Masukkan nama pertandingan"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-calendar-event input-group-icon"></i> Tanggal Pertandingan
            </label>

            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ old('tanggal') }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-geo-alt input-group-icon"></i> Tempat
            </label>

            <input type="text"
                   name="tempat"
                   class="form-control"
                   value="{{ old('tempat') }}"
                   placeholder="Masukkan lokasi pertandingan"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-person-badge input-group-icon"></i> Penanggung Jawab
            </label>

            <input type="text"
                   name="penanggung_jawab"
                   class="form-control"
                   value="{{ old('penanggung_jawab') }}"
                   placeholder="Masukkan nama penanggung jawab"
                   required>
        </div>

        <hr style="border-color:#eee5ef;">

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn-save">
                <i class="bi bi-save me-1"></i> Simpan Jadwal
            </button>

            <a href="{{ route('admin.pertandingan.index') }}" class="btn-cancel">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

    </form>
</div>

@endsection
