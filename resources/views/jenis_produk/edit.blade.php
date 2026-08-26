@extends('layouts.app')

@section('title', 'Edit Jenis Produk')

@section('content')

@include('layouts.navbar')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  :root {
    --green-gradient: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
    --primary-green: #10b981;
    --dark-green: #059669;
    --light-green: #ecfdf5;
    --border-color: #e2e8f0;
    --text-main: #1e293b;
    --text-muted: #64748b;
  }

  body {
    background-color: #f8fafc;
    color: var(--text-main);
  }

  .page-header {
    background: var(--green-gradient);
    border-radius: 20px;
    padding: 28px 32px;
    color: #ffffff;
    box-shadow: 0 12px 30px -5px rgba(16, 185, 129, 0.25);
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
  }

  .page-header::after {
    content: '';
    position: absolute;
    top: -40%;
    right: -8%;
    width: 250px;
    height: 250px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    pointer-events: none;
  }

  .form-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    padding: 32px;
  }

  .form-label {
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 8px;
  }

  .form-control {
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    padding: 12px 16px;
    font-size: 0.95rem;
  }

  .form-control:focus {
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
  }

  .btn-submit {
    background: var(--green-gradient);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    padding: 12px 32px;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px -5px rgba(16, 185, 129, 0.4);
  }

  .btn-back {
    background: #ffffff;
    color: var(--dark-green);
    border: 1px solid var(--primary-green);
    border-radius: 12px;
    padding: 12px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .btn-back:hover {
    background: var(--light-green);
  }
</style>

<div class="container py-4">
  <div class="page-header">
    <h3 class="fw-bold mb-1"><i class="fas fa-edit me-2"></i>Edit Jenis Produk</h3>
    <p class="mb-0 opacity-88">Form untuk mengedit data jenis produk</p>
  </div>

  <div class="form-card">
    <form action="{{ route('admin.jenis_produk.update', $jenisProduk) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label for="nama" class="form-label">Nama Jenis Produk</label>
        <input
          type="text"
          class="form-control @error('nama') is-invalid @enderror"
          id="nama"
          name="nama"
          value="{{ old('nama', $jenisProduk->nama) }}"
          placeholder="Contoh: Makanan, Minuman, Elektronik"
          required
        >
        @error('nama')
          <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-4">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea
          class="form-control @error('deskripsi') is-invalid @enderror"
          id="deskripsi"
          name="deskripsi"
          rows="4"
          placeholder="Deskripsi jenis produk (opsional)"
        >{{ old('deskripsi', $jenisProduk->deskripsi) }}</textarea>
        @error('deskripsi')
          <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex gap-3">
        <a href="{{ route('admin.jenis_produk.index') }}" class="btn btn-back">
          <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        <button type="submit" class="btn btn-submit">
          <i class="fas fa-save me-2"></i> Update
        </button>
      </div>
    </form>
  </div>
</div>
@endsection