<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | ArenaMatch</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(232,67,147,.45), transparent 30%),
                radial-gradient(circle at 85% 80%, rgba(194,24,112,.5), transparent 30%),
                linear-gradient(135deg, #29243A, #44304F, #C21870);
            overflow: hidden;
        }

        .decoration {
            position: fixed;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .circle-one {
            width: 380px;
            height: 380px;
            top: -150px;
            right: -100px;
        }

        .circle-two {
            width: 280px;
            height: 280px;
            bottom: -120px;
            left: -80px;
        }

        .login-card {
            width: 100%;
            max-width: 460px;
            padding: 45px;
            position: relative;
            z-index: 2;
            background: rgba(255,255,255,.97);
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 25px;
            box-shadow: 0 25px 70px rgba(0,0,0,.3);
        }

        .logo {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 42px;
            font-weight: 800;
            letter-spacing: 2px;
            background: linear-gradient(90deg, #E84393, #C21870, #29243A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border-radius: 20px;
            color: white;
            font-size: 30px;
            background: linear-gradient(135deg, #E84393, #C21870);
            box-shadow: 0 8px 20px rgba(232,67,147,.3);
        }

        .subtitle {
            color: #85808d;
            font-size: 13px;
        }

        .form-label {
            color: #29243A;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            padding: 13px 15px;
            border: 1px solid #e8e3ec;
            border-radius: 12px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #E84393;
            box-shadow: 0 0 0 4px rgba(232,67,147,.12);
        }

        .btn-pink {
            padding: 13px;
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            background: linear-gradient(100deg, #E84393, #C21870);
            transition: .3s;
        }

        .btn-pink:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(194,24,112,.3);
        }

        .back-link {
            color: #77717f;
            font-size: 12px;
            transition: .2s;
        }

        .back-link:hover {
            color: #E84393;
        }

        .footer-text {
            margin-top: 25px;
            color: #aaa3b0;
            font-size: 10px;
            letter-spacing: 1px;
        }

        @media(max-width: 480px) {
            .login-card {
                padding: 30px 24px;
            }

            .logo {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

<div class="decoration circle-one"></div>
<div class="decoration circle-two"></div>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="logo-icon">🏆</div>
        <h1 class="logo mb-1">ARENA MATCH</h1>
        <h5 class="fw-bold mt-3">ADMINISTRATOR LOGIN</h5>
        <p class="subtitle">Masuk untuk mengelola jadwal pertandingan.</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text"
                   name="username"
                   class="form-control"
                   placeholder="Masukkan username"
                   value="{{ old('username') }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan password"
                   required>
        </div>

        <button type="submit" class="btn btn-pink w-100">
            MASUK KE DASHBOARD →
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('home') }}" class="text-decoration-none back-link">
            ← Kembali ke halaman publik
        </a>
    </div>

    <div class="text-center footer-text">
        © 2026 ARENA MATCH
    </div>

</div>

</body>
</html>
