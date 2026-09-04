@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')

@include('layouts.navbar')

<div class="container py-4">

    <div class="card shadow-sm">

        <div class="card-body">

            <h3 class="mb-4">
                <i class="fas fa-user-pen me-2"></i>
                Edit Profile
            </h3>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">

                @csrf

                {{-- FOTO PROFILE --}}
                <div class="mb-4 text-center">

                    <label class="form-label d-block">
                        Foto Profile
                    </label>

                    {{-- Foto saat ini --}}
                    @if(Auth::user()->photo_profile)
                        <img
                            src="{{ asset('storage/' . Auth::user()->photo_profile) }}"
                            alt="Foto Profile"
                            class="rounded-circle mb-3"
                            width="120"
                            height="120"
                            style="object-fit: cover;"
                        >
                    @else
                        <div
                            class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width:120px; height:120px;"
                        >
                            <i class="fas fa-user fa-3x"></i>
                        </div>
                    @endif

                    <input
                        type="file"
                        name="photo_profile"
                        class="form-control"
                        accept="image/jpeg,image/png,image/jpg"
                    >

                    <small class="text-muted">
                        Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                    </small>

                    @error('photo_profile')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- NAMA --}}
                <div class="mb-3">
                    <label class="form-label">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', Auth::user()->name) }}"
                    >

                    @error('name')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                {{-- EMAIL --}}
                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', Auth::user()->email) }}"
                    >

                    @error('email')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                {{-- PASSWORD --}}
                <div class="mb-3">
                    <label class="form-label">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Kosongkan jika tidak ingin mengganti password"
                    >

                    @error('password')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div class="mb-3">
                    <label class="form-label">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                    >
                </div>


                {{-- BUTTON --}}
                <div class="d-flex gap-2">

                    <a
                        href="{{ route('profile') }}"
                        class="btn btn-secondary"
                    >
                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="btn btn-success"
                    >
                        <i class="fas fa-save me-2"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection