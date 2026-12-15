<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ArenaMatch Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #F8F6FA;
            color: #29243A;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        /* TOPBAR */
        .topbar {
            height: 75px;
            background: linear-gradient(100deg, #E84393, #C21870, #44304F);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(41,36,58,.15);
        }

        .brand {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: 2px;
            color: white;
        }

        .topbar-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: .2s;
        }

        .topbar-link:hover {
            color: #ffe0ef;
        }

        .user-dropdown {
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 30px;
            padding: 8px 15px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: calc(100vh - 75px);
            background: #29243A;
            position: fixed;
            left: 0;
            top: 75px;
            bottom: 0;
            overflow-y: auto;
            z-index: 999;
            padding: 15px 12px;
        }

        .sidebar-title {
            padding: 18px 15px;
            color: #bcb5c9;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 16px;
            margin-bottom: 8px;
            color: #d7d2df;
            text-decoration: none;
            border-radius: 12px;
            transition: .25s;
            font-size: 13px;
            font-weight: 500;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: linear-gradient(100deg, #E84393, #C21870);
            color: white;
            box-shadow: 0 5px 15px rgba(232,67,147,.2);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 105px 30px 35px;
            min-height: 100vh;
        }

        .page-header {
            background: white;
            padding: 25px 28px;
            border-radius: 16px;
            margin-bottom: 25px;
            border: 1px solid #f0ebf3;
            box-shadow: 0 5px 20px rgba(41,36,58,.04);
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #f0ebf3;
            box-shadow: 0 5px 20px rgba(41,36,58,.04);
        }

        .btn-pink {
            background: linear-gradient(100deg, #E84393, #C21870);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 18px;
            font-weight: 500;
            transition: .2s;
        }

        .btn-pink:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(194,24,112,.25);
        }

        .dropdown-menu {
            border: none;
            border-radius: 12px;
            padding: 8px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 10px 12px;
        }

        .dropdown-item:hover {
            background: #fff0f7;
            color: #C21870;
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 0 15px;
            }

            .brand {
                font-size: 23px;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                top: 75px;
                padding: 10px;
            }

            .sidebar-title {
                padding: 10px;
            }

            .sidebar a {
                display: inline-flex;
                margin: 3px;
            }

            .main-content {
                margin-left: 0;
                padding: 95px 15px 25px;
            }
        }
    </style>
</head>

<body>

<nav class="topbar">
    <div class="brand">
        <i class="bi bi-trophy-fill"></i> ARENA MATCH
    </div>

    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('admin.dashboard') }}" class="topbar-link d-none d-md-inline">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="dropdown">
            <button class="btn text-white dropdown-toggle user-dropdown"
                    type="button"
                    id="userDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <i class="bi bi-person-circle me-1"></i>
                {{ session('admin_name', 'Administrator') }}
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow"
                aria-labelledby="userDropdown">
                <li>
                    <span class="dropdown-item-text text-muted">
                        <small>{{ session('admin_email') }}</small>
                    </span>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<aside class="sidebar">
    <div class="sidebar-title">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        Dashboard
    </a>

    <a href="{{ route('admin.pertandingan.index') }}"
       class="{{ request()->routeIs('admin.pertandingan.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-event-fill"></i>
        Data Jadwal Pertandingan
    </a>

        <a href="{{ route('admin.admins.index') }}"
       class="{{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i>
        Kelola Admin
    </a>
</aside>

<main class="main-content">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
