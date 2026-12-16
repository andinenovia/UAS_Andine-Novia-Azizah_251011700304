<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pertandingan | ArenaMatch</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #F8F6FA;
            color: #29243A;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: #29243A;
            padding: 17px 7%;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
        }

        .navbar-brand span { color: #E84393; }

        .nav-link {
            color: white !important;
            margin-left: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-link:hover { color: #F7A2C8 !important; }

        .page-header {
            background:
                radial-gradient(circle at 85% 20%, rgba(232,67,147,.5), transparent 30%),
                linear-gradient(120deg, #29243A, #54234D, #C21870);
            color: white;
            padding: 65px 8%;
        }

        .page-header small {
            color: #FFB6D7;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .page-header h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 65px;
            font-weight: 800;
            margin: 12px 0;
            text-transform: uppercase;
        }

        .page-header p {
            color: #E7DDEB;
            font-size: 14px;
        }

        .schedule-section {
            padding: 55px 8% 80px;
        }

        .search-panel {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(41,36,58,.07);
            margin-bottom: 35px;
        }

        .form-control {
            padding: 13px;
            border-color: #eee5ef;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #E84393;
            box-shadow: 0 0 0 .2rem rgba(232,67,147,.12);
        }

        .btn-pink {
            background: linear-gradient(90deg, #E84393, #C21870);
            color: white;
            border: none;
            padding: 12px 24px;
            font-weight: 600;
        }

        .btn-pink:hover {
            color: white;
            background: #C21870;
        }

        .section-label {
            color: #E84393;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .section-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .match-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 6px 25px rgba(41,36,58,.07);
            transition: .3s;
            border: 1px solid #f0eaf2;
            cursor: pointer;
        }

        .match-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(41,36,58,.13);
        }

        .match-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: linear-gradient(135deg, #E84393, #29243A);
        }

        .image-placeholder {
            height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #E84393, #29243A);
            color: white;
            font-size: 65px;
        }

        .match-content { padding: 22px; }

        .event-id {
            display: inline-block;
            background: #FFF0F7;
            color: #C21870;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .match-content h5 {
            font-size: 17px;
            font-weight: 700;
            margin: 15px 0;
        }

        .match-info {
            font-size: 12px;
            color: #777;
            margin-bottom: 10px;
        }

        .match-info strong { color: #29243A; }

        .empty-state {
            background: white;
            padding: 55px 20px;
            border-radius: 15px;
            text-align: center;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 45px;
            justify-content: center;
            gap: 7px;
        }

        .pagination .page-link {
            color: #C21870;
            border: 1px solid #f0d5e4;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(90deg, #E84393, #C21870);
            border-color: #C21870;
            color: white;
        }

        .pagination .page-link:hover {
            background: #FFF0F7;
            color: #C21870;
        }

        .pagination .page-item.disabled .page-link {
            color: #aaa;
            background: #f8f6fa;
        }

        footer {
            background: #211D30;
            color: #D9D1E0;
            text-align: center;
            padding: 25px;
            font-size: 12px;
        }

        @media(max-width: 768px) {
            .page-header h1 { font-size: 48px; }
            .schedule-section { padding: 40px 5%; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">ARENA<span>MATCH.</span></a>

        <button class="navbar-toggler bg-light" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('home') }}">BERANDA</a>
                <a class="nav-link" href="{{ route('pertandingan.index') }}">JADWAL PERTANDINGAN</a>
                <a class="nav-link" href="{{ route('tentang') }}">TENTANG KAMI</a>
                <a class="nav-link" href="{{ route('admin.login') }}">ADMIN</a>
            </div>
        </div>
    </div>
</nav>

<section class="page-header">
    <small>ARENA MATCH / MATCH SCHEDULE</small>
    <h1>THE MATCH<br>STARTS HERE.</h1>
    <p>Temukan jadwal dan informasi pertandingan olahraga pilihanmu.</p>
</section>

<section class="schedule-section">

    <div class="search-panel">
        <form action="{{ route('pertandingan.index') }}" method="GET">
            <div class="row g-2">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama event, ID event, atau tempat..."
                        value="{{ $search ?? '' }}">
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-pink">CARI EVENT</button>
                </div>
            </div>
        </form>
    </div>

    <div class="mb-4">
        <span class="section-label">UPCOMING & AVAILABLE EVENTS</span>
        <h2 class="section-title">JADWAL PERTANDINGAN</h2>
    </div>

    <div class="row g-4">

        @forelse ($pertandingans as $pertandingan)

            <div class="col-md-6 col-lg-4">

                <a href="{{ route('pertandingan.show', $pertandingan->id) }}"
                   class="text-decoration-none text-dark d-block h-100">

                    <div class="match-card">

                        @if ($pertandingan->gambar && file_exists(public_path('gambar/' . basename($pertandingan->gambar))))
                            <img class="match-image"
                                src="{{ asset('gambar/' . basename($pertandingan->gambar)) }}"
                                alt="{{ $pertandingan->nama_event }}">
                        @else
                            <div class="image-placeholder">🏆</div>
                        @endif

                        <div class="match-content">

                            <span class="event-id">
                                {{ $pertandingan->id_event }}
                            </span>

                            <h5>{{ $pertandingan->nama_event }}</h5>

                            <div class="match-info">
                                📅 <strong>Tanggal:</strong>
                                {{ \Carbon\Carbon::parse($pertandingan->tanggal)->format('d F Y') }}
                            </div>

                            <div class="match-info">
                                📍 <strong>Tempat:</strong>
                                {{ $pertandingan->tempat }}
                            </div>

                            <div class="match-info mb-0">
                                👤 <strong>Penanggung Jawab:</strong>
                                {{ $pertandingan->penanggung_jawab }}
                            </div>

                        </div>
                    </div>

                </a>
            </div>

        @empty

            <div class="col-12">
                <div class="empty-state">
                    <div style="font-size:55px;">🏟️</div>
                    <h5 class="fw-bold mt-3">Pertandingan Belum Ditemukan</h5>
                    <p class="text-secondary small">
                        Coba kata kunci lain atau periksa kembali jadwal pertandingan.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

    {{-- NAVIGASI HALAMAN --}}
    @if ($pertandingans->hasPages())
        <div class="d-flex justify-content-center">
            {{ $pertandingans->links('pagination::bootstrap-5') }}
        </div>
    @endif

</section>

<footer>
    &copy; {{ date('Y') }} ArenaMatch. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
