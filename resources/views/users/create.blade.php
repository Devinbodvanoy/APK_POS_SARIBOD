@extends('layouts.app')

@section('title', 'Tambah User Baru')

@section('content')

@include('layouts.navbar')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --green-gradient: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
        --green-accent: #059669;
        --bg-light: #f8fafc;
        --card-border: #e2e8f0;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-light);
    }

    .page-header {
        background: var(--green-gradient);
        border-radius: 20px;
        padding: 32px;
        color: #ffffff;
        box-shadow: 0 12px 30px -5px rgba(16, 185, 129, 0.3);
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }

    .page-header::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        pointer-events: none;
    }

    .form-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid var(--card-border);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        max-width: 720px;
        margin: 0 auto;
        overflow: hidden;
    }

    .form-body {
        padding: 40px;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
        font-size: 0.88rem;
    }

    .input-group {
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.25s ease;
    }

    .input-group-text {
        background-color: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-right: none;
        color: #10b981;
        padding-left: 16px;
        padding-right: 16px;
        font-size: 1rem;
    }

    .form-control,
    .form-select {
        border: 1px solid #e2e8f0;
        border-left: none;
        padding: 12px 16px;
        background-color: #f8fafc;
        font-size: 0.95rem;
        color: #1e293b;
        transition: all 0.25s ease;
    }

    .form-control:focus,
    .form-select:focus {
        background-color: #ffffff;
        border-color: #10b981;
        box-shadow: none;
    }

    .input-group:focus-within {
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        border-radius: 12px;
    }

    .input-group:focus-within .input-group-text,
    .input-group:focus-within .form-control,
    .input-group:focus-within .form-select {
        border-color: #10b981;
    }

    .btn-save-gradient {
        background: var(--green-gradient);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 14px 24px;
        font-weight: 700;
        font-size: 1rem;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.25);
    }

    .btn-save-gradient:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
    }

    .btn-save-gradient:active {
        transform: translateY(0);
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        text-decoration: none;
        backdrop-filter: blur(5px);
        transition: all 0.2s ease;
    }

    .btn-back:hover {
        background: #ffffff;
        color: #059669;
        border-color: #ffffff;
    }

    .divider-text {
        display: flex;
        align-items: center;
        text-align: center;
        color: #94a3b8;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 24px 0;
    }

    .divider-text::before,
    .divider-text::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e2e8f0;
    }

    .divider-text:not(:empty)::before {
        margin-right: 1em;
    }

    .divider-text:not(:empty)::after {
        margin-left: 1em;
    }
</style>

<div class="container py-4">
    <div class="page-header d-flex flex-column flex-md-row align-items-center justify-content-between text-center text-md-start">
        <div class="mb-3 mb-md-0 z-1">
            <h2 class="mb-1 fw-bold">Tambah User Baru</h2>
            <p class="mb-0 opacity-88">Daftarkan pengguna baru dan atur hak aksesnya untuk sistem POS</p>
        </div>
        {{-- Diperbaiki menjadi admin.users.index --}}
        <a href="{{ route('admin.users.index') }}" class="btn-back z-1">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="form-card">
        <div class="form-body">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Contoh: Ahmad Rizky"
                                value="{{ old('name') }}"
                                required>
                        </div>
                        @error('name')
                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@domain.com"
                                value="{{ old('email') }}"
                                required>
                        </div>
                        @error('email')
                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Peran Pengguna (Role)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                            <select name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
                                <option value="" selected disabled>Pilih Peran Akses...</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @error('role_id')
                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="divider-text">Keamanan Akun</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                required>
                        </div>
                        @error('password')
                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                            <input type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password"
                                required>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn-save-gradient">
                            <i class="fas fa-plus-circle me-2"></i> Simpan & Buat Akun
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection