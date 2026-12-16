<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pertandingan->nama_event }} | ArenaMatch</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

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

        .navbar-brand span {
            color: #E84393;
        }

        .nav-link {
            color: white !important;
            margin-left: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #F7A2C8 !important;
        }

        .detail-header {
            background:
                radial-gradient(circle at 85% 20%, rgba(232,67,147,.5), transparent 30%),
                linear-gradient(120deg, #29243A, #54234D, #C21870);
            color: white;
            padding: 55px 8%;
        }

        .detail-header small {
            color: #FFB6D7;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .detail-header h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 52px;
            font-weight: 800;
            margin: 12px 0;
            text-transform: uppercase;
        }

        .detail-section {
            padding: 50px 8% 80px;
        }

        .detail-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(41,36,58,.08);
            border: 1px solid #f0eaf2;
        }

        .event-image {
            width: 100%;
            height: 390px;
            object-fit: cover;
            display: block;
            background: linear-gradient(135deg, #E84393, #29243A);
        }

        .image-placeholder {
            height: 390px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #E84393, #29243A);
            color: white;
            font-size: 100px;
        }

        .detail-content {
            padding: 35px;
        }

        .event-id {
            display: inline-block;
            background: #FFF0F7;
            color: #C21870;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        .event-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 38px;
            font-weight: 800;
            margin: 18px 0 25px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #F0EAF2;
        }

        .info-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #FFF0F7;
            color: #C21870;
            border-radius: 12px;
            font-size: 19px;
        }

        .info-label {
            color: #999;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .info-value {
            color: #29243A;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-back {
            display: inline-block;
            background: linear-gradient(90deg, #E84393, #C21870);
            color: white;
            padding: 12px 24px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-top: 25px;
        }

        .btn-back:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(194,24,112,.2);
        }

        footer {
            background: #211D30;
            color: #D9D1E0;
            text-align: center;
            padding: 25px;
            font-size: 12px;
        }

        @media(max-width: 768px) {
            .detail-header h1 {
                font-size: 40px;
            }

            .event-image,
            .image-placeholder {
                height: 240px;
            }

            .detail-content {
                padding: 23px;
            }

            .event-title {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            ARENA<span>MATCH.</span>
        </a>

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

<section class="detail-header">
    <small>ARENAMATCH / EVENT DETAIL</small>
    <h1>EVENT INFORMATION</h1>
    <p class="mb-0">Informasi lengkap mengenai pertandingan pilihanmu.</p>
</section>

<section class="detail-section">
    <div class="container">

        <div class="detail-card">

            @if($pertandingan->gambar && file_exists(public_path('gambar/' . basename($pertandingan->gambar))))
                <img
                    src="{{ asset('gambar/' . basename($pertandingan->gambar)) }}"
                    alt="{{ $pertandingan->nama_event }}"
                    class="event-image"
                >
            @else
                <div class="image-placeholder">🏆</div>
            @endif

            <div class="detail-content">

                <span class="event-id">
                    <i class="bi bi-ticket-perforated me-1"></i>
                    {{ $pertandingan->id_event }}
                </span>

                <h2 class="event-title">
                    {{ $pertandingan->nama_event }}
                </h2>

                <h6 class="fw-bold mb-3">INFORMASI PERTANDINGAN</h6>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <div>
                        <div class="info-label">Tanggal Pertandingan</div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($pertandingan->tanggal)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <div class="info-label">Tempat Pertandingan</div>
                        <div class="info-value">
                            {{ $pertandingan->tempat }}
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div>
                        <div class="info-label">Penanggung Jawab</div>
                        <div class="info-value">
                            {{ $pertandingan->penanggung_jawab }}
                        </div>
                    </div>
                </div>

                <a href="{{ route('pertandingan.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali ke Jadwal
                </a>

            </div>
        </div>

    </div>
</section>

<footer>
    &copy; {{ date('Y') }} ArenaMatch. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
