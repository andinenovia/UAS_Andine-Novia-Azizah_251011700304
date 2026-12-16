@extends('admin.layout')

@section('title', 'Edit Jadwal')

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

    .current-image {
        width: 170px;
        height: 115px;
        object-fit: cover;
        border-radius: 12px;
        border: 3px solid #fff0f7;
        box-shadow: 0 4px 12px rgba(41,36,58,.10);
    }

    .no-image {
        width: 170px;
        height: 115px;
        background: #FBF8FC;
        border: 1px dashed #d9c9dc;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: #C21870;
    }

    .no-image i {
        font-size: 30px;
    }

    .upload-box {
        background: #FBF8FC;
        border: 1px dashed #d9c9dc;
        border-radius: 12px;
        padding: 18px;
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
</style>

<div class="form-header">
    <span class="badge rounded-pill mb-2"
          style="background:rgba(255,255,255,.15);color:white;">
        <i class="bi bi-pencil-square"></i> UPDATE EVENT
    </span>

    <h2>EDIT JADWAL PERTANDINGAN</h2>
    <p>Perbarui informasi pertandingan yang tersimpan di ArenaMatch.</p>
</div>

<div class="form-container">

    <h5 class="form-section-title">
        <i class="bi bi-pencil-square me-2" style="color:#E84393;"></i>
        Perbarui Informasi Pertandingan
    </h5>

    <p class="form-description">
        Ubah informasi yang diperlukan, lalu simpan perubahan.
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>
                <i class="bi bi-exclamation-circle me-1"></i>
                Periksa kembali data yang dimasukkan:
            </strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pertandingan.update', $pertandingan->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-upc-scan input-group-icon"></i> ID Event
            </label>

            <input type="text"
                   name="id_event"
                   class="form-control"
                   value="{{ old('id_event', $pertandingan->id_event) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-image input-group-icon"></i> Gambar Event Saat Ini
            </label>

            <div class="mb-3">
                @if($pertandingan->gambar && file_exists(public_path('gambar/' . basename($pertandingan->gambar))))
                    <img src="{{ asset('gambar/' . basename($pertandingan->gambar)) }}"
                         alt="Gambar event"
                         class="current-image">
                @else
                    <div class="no-image">
                        <i class="bi bi-image"></i>
                        <small>Belum ada gambar</small>
                    </div>
                @endif
            </div>

            <label class="form-label">Ganti Gambar Event</label>

            <div class="upload-box">
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png">

                <div class="form-text mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Kosongkan jika tidak ingin mengganti gambar. Format JPG, JPEG, PNG. Maksimal 2 MB.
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
                   value="{{ old('nama_event', $pertandingan->nama_event) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-calendar-event input-group-icon"></i> Tanggal Pertandingan
            </label>

            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ old('tanggal', $pertandingan->tanggal->format('Y-m-d')) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-geo-alt input-group-icon"></i> Tempat
            </label>

            <input type="text"
                   name="tempat"
                   class="form-control"
                   value="{{ old('tempat', $pertandingan->tempat) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-person-badge input-group-icon"></i> Penanggung Jawab
            </label>

            <input type="text"
                   name="penanggung_jawab"
                   class="form-control"
                   value="{{ old('penanggung_jawab', $pertandingan->penanggung_jawab) }}"
                   required>
        </div>

        <hr style="border-color:#eee5ef;">

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn-save">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>

            <a href="{{ route('admin.pertandingan.index') }}" class="btn-cancel">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

    </form>
</div>

@endsection
