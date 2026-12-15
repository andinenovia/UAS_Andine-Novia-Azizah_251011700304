
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami | ArenaMatch</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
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

        .about-hero {
            padding: 80px 8%;
            background:
                radial-gradient(circle at 85% 20%, rgba(232,67,147,.5), transparent 30%),
                linear-gradient(120deg, #29243A, #54234D, #C21870);
            color: white;
        }

        .about-hero small {
            color: #FFB6D7;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .about-hero h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(55px, 8vw, 80px);
            font-weight: 800;
            line-height: 1;
            margin: 20px 0;
        }

        .about-hero h1 span { color: #FF83BC; }

        .about-hero p {
            color: #E7DDEB;
            font-size: 14px;
            line-height: 1.9;
            max-width: 650px;
        }

        .about-content {
            padding: 75px 8%;
        }

        .section-label {
            color: #E84393;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .section-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 45px;
            font-weight: 800;
        }

        .info-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            height: 100%;
            border: 1px solid #eee8f0;
            box-shadow: 0 8px 25px rgba(41,36,58,.06);
            transition: .3s;
        }

        .info-card:hover {
            transform: translateY(-7px);
            border-color: #E84393;
        }

        .info-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: linear-gradient(135deg, #E84393, #C21870);
            color: white;
            font-size: 28px;
            margin-bottom: 22px;
        }

        .info-card h4 {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .info-card p {
            color: #777;
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
        }

        .highlight-section {
            padding: 65px 8%;
            background: #29243A;
            color: white;
        }

        .highlight-section h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 45px;
            font-weight: 800;
        }

        .highlight-section p {
            color: #D9D1E0;
            font-size: 13px;
            line-height: 1.9;
        }

        .highlight-number {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 65px;
            color: #E84393;
            font-weight: 800;
        }

        .highlight-item {
            border-left: 3px solid #E84393;
            padding-left: 20px;
            margin-bottom: 25px;
        }

        .cta {
            margin: 65px 8%;
            padding: 45px 30px;
            text-align: center;
            border-radius: 20px;
            background: linear-gradient(110deg, #E84393, #C21870, #29243A);
            color: white;
        }

        .cta h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 42px;
            font-weight: 800;
        }

        .cta p {
            font-size: 13px;
            color: #FFE2EF;
        }

        .btn-white {
            display: inline-block;
            background: white;
            color: #C21870;
            padding: 13px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-top: 12px;
        }

        footer {
            background: #211D30;
            color: #D9D1E0;
            text-align: center;
            padding: 25px;
            font-size: 12px;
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

<section class="about-hero">
    <small>GET TO KNOW US / ARENA MATCH</small>

    <h1>WE ARE<br><span>ARENA MATCH.</span></h1>

    <p>
        ArenaMatch hadir sebagai platform informasi jadwal pertandingan
        olahraga yang membantu pengunjung menemukan informasi event
        secara mudah, praktis, dan terstruktur.
    </p>
</section>

<section class="about-content">
    <div class="text-center mb-5">
        <span class="section-label">WHO WE ARE</span>
        <h2 class="section-title">MENGENAL ARENA MATCH</h2>
        <p class="text-secondary small">
            Lebih dekat dengan tujuan dan nilai yang kami bawa.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">🏆</div>
                <h4>Siapa Kami?</h4>
                <p>
                    ArenaMatch merupakan website informasi jadwal
                    pertandingan yang dirancang untuk memudahkan
                    pengunjung memperoleh informasi event olahraga.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">🎯</div>
                <h4>Visi Kami</h4>
                <p>
                    Menjadi platform informasi pertandingan yang
                    informatif, mudah diakses, dan bermanfaat bagi
                    para penggemar olahraga.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">⚡</div>
                <h4>Misi Kami</h4>
                <p>
                    Menyajikan informasi event secara terstruktur,
                    memberikan kemudahan pencarian, serta membantu
                    pengunjung mengetahui jadwal pertandingan.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="highlight-section">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <span class="section-label">OUR COMMITMENT</span>
            <h2>INFORMASI PERTANDINGAN DALAM SATU PLATFORM.</h2>
            <p>
                Kami berkomitmen menyediakan informasi pertandingan
                dengan tampilan yang sederhana, terstruktur, dan
                mudah dipahami oleh setiap pengunjung.
            </p>
        </div>

        <div class="col-lg-6">
            <div class="highlight-item">
                <div class="highlight-number">01</div>
                <h5>Informasi Terstruktur</h5>
                <p>Informasi pertandingan disajikan secara jelas.</p>
            </div>

            <div class="highlight-item">
                <div class="highlight-number">02</div>
                <h5>Akses Mudah</h5>
                <p>Pengunjung dapat mencari jadwal dengan praktis.</p>
            </div>

            <div class="highlight-item">
                <div class="highlight-number">03</div>
                <h5>Tampilan Modern</h5>
                <p>Desain website dibuat nyaman untuk digunakan.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta">
    <h2>READY FOR THE NEXT MATCH?</h2>
    <p>Jelajahi jadwal pertandingan dan temukan event favoritmu.</p>

    <a href="{{ route('pertandingan.index') }}" class="btn-white">
        LIHAT JADWAL PERTANDINGAN →
    </a>
</section>

<footer>
    &copy; {{ date('Y') }} ArenaMatch. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
