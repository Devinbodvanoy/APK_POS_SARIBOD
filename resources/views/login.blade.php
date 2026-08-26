@extends('layouts.app')

@section('title', 'Login - POS System')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --green-gradient: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
        --primary-green: #10b981;
        --dark-green: #059669;
    }

    body {
        background-color: #f1f5f9;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Container Login Center */
    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        background: #ffffff;
        border-radius: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        width: 100%;
        max-width: 420px;
        overflow: hidden;
    }

    /* Header Card Hijau */
    .login-header {
        background: var(--green-gradient);
        padding: 36px 28px 28px 28px;
        text-align: center;
        color: #ffffff;
        position: relative;
    }

    .login-header .icon-box {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        font-size: 24px;
    }

    /* Form Body */
    .login-body {
        padding: 32px 28px;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 0.88rem;
        margin-bottom: 8px;
    }

    .input-group-custom {
        position: relative;
    }

    .input-group-custom .form-control {
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        padding: 12px 16px 12px 42px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    .input-group-custom .form-control:focus {
        border-color: var(--primary-green);
        box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.15);
    }

    .input-group-custom .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 5;
        font-size: 1rem;
    }

    /* Tombol Login */
    .btn-login {
        background: var(--dark-green);
        color: #ffffff;
        border-radius: 12px;
        padding: 12px;
        font-weight: 600;
        font-size: 1rem;
        border: none;
        width: 100%;
        transition: all 0.3s;
        box-shadow: 0 8px 20px -4px rgba(5, 150, 105, 0.4);
    }

    .btn-login:hover {
        background: #047857;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .error-feedback {
        color: #ef4444;
        font-size: 0.8rem;
        margin-top: 6px;
        display: block;
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="icon-box">
                <i class="fas fa-cash-register"></i>
            </div>
            <h4 class="fw-bold mb-1">Selamat Datang</h4>
            <p class="mb-0 opacity-88 small">Masuk ke sistem Point of Sale</p>
        </div>

        <div class="login-body">
            <form action="{{ route('auth') }}" method="POST">
                @csrf

                <div class="mb-3.5 mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group-custom">
                        <i class="fas fa-envelope input-icon"></i>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            autofocus>
                    </div>
                    @error('email')
                    <span class="error-feedback"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group-custom">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            required>
                    </div>
                    @error('password')
                    <span class="error-feedback"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i> Masuk Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

@endsection