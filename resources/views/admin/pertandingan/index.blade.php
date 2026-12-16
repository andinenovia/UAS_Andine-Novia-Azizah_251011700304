@extends('admin.layout')

@section('title', 'Data Jadwal Pertandingan')

@section('content')

<style>
    .event-header {
        background: linear-gradient(110deg, #29243A, #49304F, #C21870);
        padding: 28px;
        border-radius: 17px;
        color: white;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        box-shadow: 0 8px 25px rgba(41,36,58,.12);
    }

    .event-header h2 {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .event-header p {
        color: #eadce8;
        font-size: 12px;
        margin: 0;
    }

    .btn-add {
        background: white;
        color: #C21870;
        border: none;
        border-radius: 9px;
        padding: 11px 17px;
        font-weight: 600;
        text-decoration: none;
        font-size: 12px;
    }

    .btn-add:hover {
        background: #fff0f7;
        color: #C21870;
    }

    .btn-report {
        background: rgba(255,255,255,.12);
        color: white;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 9px;
        padding: 11px 17px;
        font-weight: 600;
        text-decoration: none;
        font-size: 12px;
    }

    .btn-report:hover {
        background: rgba(255,255,255,.23);
        color: white;
    }

    .table-card {
        background: white;
        padding: 25px;
        border-radius: 17px;
        border: 1px solid #f0ebf3;
        box-shadow: 0 5px 20px rgba(41,36,58,.04);
    }

    .table-title {
        font-weight: 700;
        color: #29243A;
    }

    .table-subtitle {
        font-size: 12px;
        color: #898391;
    }

    .event-table {
        margin-top: 20px;
        font-size: 12px;
        white-space: nowrap;
    }

    .event-table thead th {
        background: #F8F3F8;
        color: #62576B;
        font-weight: 600;
        padding: 15px 12px;
        border-bottom: 2px solid #eee5ef;
    }

    .event-table tbody td {
        padding: 13px 12px;
        color: #51495B;
        border-color: #f1edf3;
    }

    .event-table tbody tr:hover {
        background: #FFFAFD;
    }

    .event-id {
        background: #fff0f7;
        color: #C21870;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .event-image {
        width: 65px;
        height: 48px;
        object-fit: cover;
        border-radius: 9px;
    }

    .no-image {
        width: 65px;
        height: 48px;
        border-radius: 9px;
        background: #f5eff6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #C21870;
        font-size: 20px;
    }

    .btn-edit {
        background: #fff4df;
        color: #c17b0b;
        border: none;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-edit:hover {
        background: #ffe8bd;
        color: #a56800;
    }

    .btn-delete {
        background: #fff0f0;
        color: #d63c50;
        border: none;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-delete:hover {
        background: #ffdddd;
        color: #b42336;
    }

    .empty-state {
        padding: 45px 15px !important;
        color: #898391 !important;
    }

    .empty-state i {
        font-size: 35px;
        color: #E84393;
        display: block;
        margin-bottom: 10px;
    }

    @media(max-width: 768px) {
        .event-header {
            align-items: flex-start;
        }

        .event-header h2 {
            font-size: 29px;
        }
    }
</style>

{{-- HEADER --}}
<div class="event-header">
    <div>
        <span class="badge rounded-pill mb-2"
              style="background:rgba(255,255,255,.15);color:white;">
            <i class="bi bi-calendar-event"></i> MANAGEMENT EVENT
        </span>

        <h2>DATA JADWAL PERTANDINGAN</h2>
        <p>Kelola seluruh informasi pertandingan ArenaMatch.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.pertandingan.create') }}" class="btn-add">
            <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
        </a>

        <a href="{{ route('admin.laporan.pdf') }}" class="btn-report">
            <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
        </a>
    </div>
</div>

{{-- TABEL --}}
<div class="table-card">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div>
        <h5 class="table-title mb-1">
            <i class="bi bi-list-ul me-2" style="color:#E84393;"></i>
            Daftar Pertandingan
        </h5>

        <p class="table-subtitle mb-0">
            Informasi seluruh jadwal yang tersimpan dalam sistem.
        </p>
    </div>

    <div class="table-responsive">
        <table class="table event-table align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Event</th>
                    <th>Gambar</th>
                    <th>Nama Event</th>
                    <th>Tanggal</th>
                    <th>Tempat</th>
                    <th>Penanggung Jawab</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pertandingans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <span class="event-id">
                                {{ $item->id_event }}
                            </span>
                        </td>

                        <td>
                            @if($item->gambar && file_exists(public_path('gambar/' . basename($item->gambar))))
                                <img src="{{ asset('gambar/' . basename($item->gambar)) }}"
                                    class="event-image"
                                    alt="Gambar event">
                            @else
                                <div class="no-image">
                                    <i class="bi bi-trophy"></i>
                                </div>
                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $item->nama_event }}
                        </td>

                        <td>
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            {{ $item->tanggal->format('d-m-Y') }}
                        </td>

                        <td>
                            <i class="bi bi-geo-alt me-1 text-muted"></i>
                            {{ $item->tempat }}
                        </td>

                        <td>{{ $item->penanggung_jawab }}</td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.pertandingan.edit', $item->id) }}"
                                   class="btn-edit text-decoration-none">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('admin.pertandingan.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <strong>Belum Ada Jadwal Pertandingan</strong>
                            <div>Silakan tambahkan jadwal pertandingan baru.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
