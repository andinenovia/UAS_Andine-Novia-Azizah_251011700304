@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

<style>
    .welcome-banner {
        background: linear-gradient(110deg, #29243A 0%, #49304F 50%, #C21870 100%);
        border-radius: 20px;
        padding: 35px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
    }

    .welcome-banner::after {
        content: '🏆';
        position: absolute;
        right: 55px;
        top: 10px;
        font-size: 110px;
        opacity: .15;
        transform: rotate(12deg);
    }

    .welcome-banner h2 {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 38px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .welcome-banner p {
        color: #eadce8;
        font-size: 13px;
    }

    .stat-card {
        background: white;
        border-radius: 17px;
        padding: 25px;
        border: 1px solid #f0ebf3;
        box-shadow: 0 5px 20px rgba(41,36,58,.04);
        height: 100%;
        transition: .25s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(41,36,58,.08);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 23px;
        color: white;
        background: linear-gradient(135deg, #E84393, #C21870);
    }

    .stat-number {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 48px;
        font-weight: 800;
        color: #29243A;
        line-height: 1.2;
    }

    .section-card {
        background: white;
        padding: 25px;
        border-radius: 17px;
        border: 1px solid #f0ebf3;
        box-shadow: 0 5px 20px rgba(41,36,58,.04);
        height: 100%;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px;
        background: #FBF8FC;
        border-radius: 12px;
        text-decoration: none;
        color: #29243A;
        margin-top: 15px;
        transition: .2s;
    }

    .quick-link:hover {
        background: #fff0f7;
        color: #C21870;
        transform: translateX(4px);
    }

    .quick-link i {
        font-size: 23px;
        color: #E84393;
    }

    .quick-link small {
        color: #898391;
    }

    .status-label {
        display: inline-block;
        background: #fff0f7;
        color: #C21870;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }

    @media(max-width: 576px) {
        .welcome-banner {
            padding: 25px;
        }

        .welcome-banner h2 {
            font-size: 30px;
        }

        .welcome-banner::after {
            right: 15px;
            font-size: 70px;
        }
    }
</style>

{{-- WELCOME BANNER --}}
<div class="welcome-banner">
    <span class="status-label mb-3">
        <i class="bi bi-stars"></i> ADMIN PANEL
    </span>

    <h2 class="mt-3">WELCOME BACK, {{ strtoupper(session('admin_name', 'ADMIN')) }}!</h2>

    <p class="mb-0">
        Selamat datang di pusat pengelolaan ArenaMatch.
        Kelola jadwal pertandingan dengan mudah dari sini.
    </p>
</div>

{{-- STATISTIK --}}
<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-2">TOTAL PERTANDINGAN</p>
                    <div class="stat-number">{{ $jumlahPertandingan }}</div>
                    <small class="text-muted">Seluruh jadwal tersimpan</small>
                </div>

                <div class="stat-icon">
                    <i class="bi bi-calendar-event-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-2">STATUS SISTEM</p>
                    <h3 class="fw-bold mt-2 mb-2" style="color:#20A779;">
                        ONLINE
                    </h3>
                    <small class="text-muted">Panel admin ArenaMatch</small>
                </div>

                <div class="stat-icon" style="background:linear-gradient(135deg,#20A779,#13865F);">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- MENU PENGELOLAAN --}}
<div class="row g-4">

    <div class="col-lg-7">
        <div class="section-card">
            <h5 class="fw-bold mb-1">Pengelolaan Jadwal</h5>
            <p class="text-muted small">
                Atur informasi pertandingan yang ditampilkan kepada pengunjung.
            </p>

            <a href="{{ route('admin.pertandingan.index') }}" class="quick-link">
                <i class="bi bi-calendar2-week-fill"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Data Jadwal Pertandingan</div>
                    <small>Tambah, edit, dan hapus jadwal pertandingan</small>
                </div>
                <i class="bi bi-arrow-right"></i>
            </a>

            <a href="{{ route('admin.laporan.pdf') }}" class="quick-link">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Laporan Pertandingan</div>
                    <small>Cetak laporan jadwal dalam format PDF</small>
                </div>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="section-card">
            <h5 class="fw-bold mb-3">Informasi Administrator</h5>

            <div class="text-center py-3">
                <div class="stat-icon mx-auto mb-3" style="width:70px;height:70px;border-radius:50%;font-size:30px;">
                    <i class="bi bi-person-fill"></i>
                </div>

                <h5 class="fw-bold mb-1">
                    {{ session('admin_name', 'Administrator') }}
                </h5>

                <p class="text-muted small mb-3">
                    {{ session('admin_email') }}
                </p>

                <span class="status-label">
                    <i class="bi bi-shield-check"></i> Administrator
                </span>
            </div>
        </div>
    </div>

</div>

@endsection
