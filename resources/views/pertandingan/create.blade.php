<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pertandingan | ArenaMatch</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff0f7;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #e84393;
        }

        .form-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            margin-top: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .btn-pink {
            background: #e84393;
            color: white;
            border: none;
        }

        .btn-pink:hover {
            background: #c72d79;
            color: white;
        }

        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('pertandingan.index') }}">
            ARENA MATCH
        </a>
        <span class="text-white">Tambah Pertandingan</span>
    </div>
</nav>

<div class="container">

    <div class="form-card">
        <h3 class="fw-bold mb-2">Tambah Event Pertandingan</h3>
        <p class="text-muted mb-4">
            Silakan isi informasi pertandingan berikut.
        </p>

        <form action="{{ route('pertandingan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">ID Event</label>
                <input type="text" name="id_event"
                       class="form-control"
                       value="{{ old('id_event') }}"
                       placeholder="Contoh: EVT001" required>
                @error('id_event')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Event</label>
                <input type="text" name="nama_event"
                       class="form-control"
                       value="{{ old('nama_event') }}"
                       placeholder="Masukkan nama pertandingan" required>
                @error('nama_event')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Event</label>
                <input type="file" name="gambar"
                       class="form-control"
                       accept="image/png,image/jpeg">
                <small class="text-muted">Format JPG/PNG, maksimal 2 MB.</small>
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pertandingan</label>
                <input type="date" name="tanggal"
                       class="form-control"
                       value="{{ old('tanggal') }}" required>
                @error('tanggal')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tempat</label>
                <input type="text" name="tempat"
                       class="form-control"
                       value="{{ old('tempat') }}"
                       placeholder="Masukkan lokasi pertandingan" required>
                @error('tempat')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Penanggung Jawab</label>
                <input type="text" name="penanggung_jawab"
                       class="form-control"
                       value="{{ old('penanggung_jawab') }}"
                       placeholder="Nama penanggung jawab" required>
                @error('penanggung_jawab')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink px-4">
                    Simpan Data
                </button>

                <a href="{{ route('pertandingan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>

</body>
</html>
