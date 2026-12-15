<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pertandingan | ArenaMatch</title>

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

        .preview-image {
            width: 130px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('pertandingan.index') }}">
            ARENA MATCH
        </a>
        <span class="text-white">Edit Pertandingan</span>
    </div>
</nav>

<div class="container">

    <div class="form-card">
        <h3 class="fw-bold mb-2">Edit Event Pertandingan</h3>
        <p class="text-muted mb-4">
            Perbarui informasi pertandingan berikut.
        </p>

        <form action="{{ route('pertandingan.update', $pertandingan->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">ID Event</label>
                <input type="text" name="id_event"
                       class="form-control"
                       value="{{ old('id_event', $pertandingan->id_event) }}"
                       required>
                @error('id_event')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Event</label>
                <input type="text" name="nama_event"
                       class="form-control"
                       value="{{ old('nama_event', $pertandingan->nama_event) }}"
                       required>
                @error('nama_event')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Gambar Event</label>

                @if($pertandingan->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $pertandingan->gambar) }}"
                             class="preview-image"
                             alt="Gambar pertandingan">
                    </div>
                @endif

                <input type="file" name="gambar"
                       class="form-control"
                       accept="image/png,image/jpeg">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>

                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Pertandingan</label>
                <input type="date" name="tanggal"
                       class="form-control"
                       value="{{ old('tanggal', $pertandingan->tanggal->format('Y-m-d')) }}"
                       required>
                @error('tanggal')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tempat</label>
                <input type="text" name="tempat"
                       class="form-control"
                       value="{{ old('tempat', $pertandingan->tempat) }}"
                       required>
                @error('tempat')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Penanggung Jawab</label>
                <input type="text" name="penanggung_jawab"
                       class="form-control"
                       value="{{ old('penanggung_jawab', $pertandingan->penanggung_jawab) }}"
                       required>
                @error('penanggung_jawab')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink px-4">
                    Simpan Perubahan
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
