@extends('admin.layout')

@section('title', 'Kelola Admin')

@section('content')

<style>
    .admin-page {
        padding: 10px;
    }

    .admin-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 25px rgba(41,36,58,.06);
    }

    .admin-title {
        font-weight: 800;
        color: #29243A;
    }

    .btn-add {
        background: linear-gradient(90deg, #E84393, #C21870);
        color: white;
        border: none;
        padding: 11px 18px;
        border-radius: 9px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-add:hover {
        color: white;
        background: #C21870;
    }

    .admin-table thead th {
        background: #FFF0F7;
        color: #C21870;
        font-size: 12px;
        padding: 15px;
        white-space: nowrap;
    }

    .admin-table tbody td {
        padding: 15px;
        font-size: 13px;
        vertical-align: middle;
    }

    .admin-badge {
        background: #FFF0F7;
        color: #C21870;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .btn-edit {
        background: #29243A;
        color: white;
        border: none;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        border: none;
    }

    .btn-edit, .btn-delete {
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 11px;
        text-decoration: none;
    }
</style>

<div class="admin-page">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="admin-title mb-1">Kelola Admin</h3>
            <p class="text-muted mb-0 small">
                Kelola akun administrator ArenaMatch.
            </p>
        </div>

        <a href="{{ route('admin.admins.create') }}" class="btn-add">
            + Tambah Admin
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="admin-card">

        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Admin</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($admins as $admin)
                        <tr>
                            <td>{{ $admins->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $admin->name }}</td>
                            <td>{{ $admin->username }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>
                                <span class="admin-badge">ADMIN</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.admins.edit', $admin->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    @if($admin->id != session('admin_id'))
                                        <form action="{{ route('admin.admins.destroy', $admin->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data admin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-4">
            {{ $admins->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

@endsection
