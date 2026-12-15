
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | ArenaMatch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #F8F6FA;
            color: #29243A;
        }

        .navbar {
            background: #29243A;
            padding: 17px 7%;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .navbar-brand span { color: #E84393; }

        .nav-link {
            color: #eee !important;
            margin-left: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-link:hover { color: #F7A2C8 !important; }

        .hero {
            min-height: 570px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            background:
                radial-gradient(circle at 85% 30%, rgba(232,67,147,.55), transparent 28%),
                linear-gradient(120deg, #29243A 5%, #54234D 55%, #C21870 100%);
            color: white;
            padding: 75px 8%;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            border: 65px solid rgba(255,255,255,.06);
            border-radius: 50%;
            right: -90px;
            top: 55px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
        }

        .eyebrow {
            display: inline-block;
            padding: 8px 16px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 30px;
            color: #FFD4E8;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .hero h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(55px, 8vw, 88px);
            line-height: .98;
            font-weight: 800;
            margin: 25px 0;
            text-transform: uppercase;
        }

        .hero h1 span { color: #FF83BC; }

        .hero p {
            max-width: 520px;
            color: #E7DDEB;
            line-height: 1.9;
            font-size: 14px;
        }

        .btn-main {
            display: inline-block;
            margin-top: 22px;
            padding: 14px 25px;
            border-radius: 8px;
            background: linear-gradient(90deg, #E84393, #C21870);
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 25px rgba(232,67,147,.3);
        }

        .btn-main:hover {
            color: white;
            transform: translateY(-3px);
        }

        .hero-visual {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .sport-circle {
            width: 310px;
            height: 310px;
            border-radius: 50%;
            background: linear-gradient(145deg, #F7A2C8, #E84393, #76265F);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 145px;
            box-shadow: 0 20px 70px rgba(0,0,0,.25);
            border: 10px solid rgba(255,255,255,.15);
        }

        .floating-label {
            position: absolute;
            bottom: 15px;
            left: -15px;
            background: white;
            color: #29243A;
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(0,0,0,.15);
        }

        .stats {
            padding: 0 8%;
            margin-top: -35px;
            position: relative;
            z-index: 5;
        }

        .stat-box {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 8px 30px rgba(41,36,58,.08);
            height: 100%;
            border-bottom: 4px solid #E84393;
        }

        .stat-box h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 38px;
            color: #E84393;
            font-weight: 800;
            margin: 0;
        }

        .stat-box p {
            color: #777;
            font-size: 12px;
            margin: 5px 0 0;
        }

        .intro {
            padding: 90px 8% 75px;
        }

        .section-tag {
            color: #E84393;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 2px;
        }

        .intro h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 48px;
            font-weight: 800;
        }

        .intro-card {
            background: #29243A;
            color: white;
            padding: 30px;
            border-radius: 16px;
            height: 100%;
        }

        .intro-card .symbol {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .intro-card p {
            color: #D9D1E0;
            font-size: 13px;
            line-height: 1.8;
        }

        footer {
            background: #211D30;
            color: #D9D1E0;
            text-align: center;
            padding: 25px;
            font-size: 12px;
        }

        @media(max-width: 991px) {
            .hero-visual { margin-top: 55px; }
            .sport-circle { width: 230px; height: 230px; font-size: 105px; }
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

<section class="hero">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-7 hero-content">
                <span class="eyebrow">YOUR SPORTS INFORMATION CENTER</span>

                <h1>
                    FEEL THE<br>
                    <span>GAME.</span><br>
                    LIVE THE MOMENT.
                </h1>

                <p>
                    Jangan lewatkan pertandingan favoritmu.
                    Temukan informasi jadwal, lokasi, dan berbagai
                    event olahraga hanya dalam satu platform.
                </p>

                <a href="{{ route('pertandingan.index') }}" class="btn-main">
                    JELAJAHI JADWAL &nbsp; →
                </a>
            </div>

            <div class="col-lg-5 hero-visual">
                <div class="sport-circle">🏆</div>
                <div class="floating-label">🏅 EVERY MATCH MATTERS</div>
            </div>
        </div>
    </div>
</section>

<section class="stats">
    <div class="row g-3">
        <div class="col-6 col-lg-4">
            <div class="stat-box">
                <h2>SPORT</h2>
                <p>Informasi event olahraga</p>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-box">
                <h2>EVENT</h2>
                <p>Beragam jadwal pertandingan</p>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="stat-box">
                <h2>ARENA</h2>
                <p>Satu tempat untuk informasi pertandingan</p>
            </div>
        </div>
    </div>
</section>

<section class="intro">
    <div class="text-center mb-5">
        <span class="section-tag">WHY ARENA MATCH?</span>
        <h2>MORE THAN JUST A SCHEDULE</h2>
        <p class="text-secondary">Temukan kemudahan mendapatkan informasi pertandingan.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="intro-card">
                <div class="symbol">📅</div>
                <h5>Jadwal Terstruktur</h5>
                <p>Informasi tanggal dan tempat pertandingan tersaji dengan jelas.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="intro-card">
                <div class="symbol">🏆</div>
                <h5>Informasi Event</h5>
                <p>Kenali berbagai event olahraga melalui satu platform.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="intro-card">
                <div class="symbol">🔎</div>
                <h5>Pencarian Mudah</h5>
                <p>Temukan jadwal pertandingan berdasarkan informasi yang tersedia.</p>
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
