@extends('admin.layout')

@section('title', 'Tambah Admin')

@section('content')
<style>
    .form-card {
        background: #fff;
        border-radius: 15px;
        padding: 28px;
        box-shadow: 0 5px 25px rgba(41, 36, 58, .06);
        max-width: 850px;
    }

    .form-title {
        color: #29243A;
        font-weight: 800;
    }

    .form-label {
        color: #29243A;
        font-weight: 600;
        font-size: 13px;
    }

    .form-control {
        border-radius: 9px;
        padding: 11px 13px;
    }

    .btn-save {
        background: linear-gradient(90deg, #E84393, #C21870);
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        font-weight: 600;
    }

    .btn-back {
        background: #29243A;
        color: white;
        border-radius: 9px;
        padding: 11px 20px;
        text-decoration: none;
    }
</style>

<div class="mb-4">
    <h3 class="form-title mb-1">Tambah Admin</h3>
    <p class="text-muted small mb-0">Tambahkan akun administrator baru ArenaMatch.</p>
</div>

<div class="form-card">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.admins.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Admin</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name') }}" placeholder="Masukkan nama admin" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control"
                   value="{{ old('username') }}" placeholder="Masukkan username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}" placeholder="Masukkan email admin" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control"
                   placeholder="Minimal 8 karakter" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control"
                   placeholder="Ulangi password" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-save">Simpan Admin</button>
            <a href="{{ route('admin.admins.index') }}" class="btn-back">Kembali</a>
        </div>
    </form>
</div>
@endsection
