@extends('layouts.app')

@section('title', 'Edit Penjualan')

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
        padding: 28px;
    }

    .card-title {
        font-size: 1.05rem;
        font-weight: 800;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--text-main);
    }

    .card-title i {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--light-green);
        color: var(--dark-green);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .form-select,
    .form-control {
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        padding: 11px 14px;
        font-size: 0.9rem;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: var(--primary-green);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
    }

    .info-static {
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px 16px;
        border: 1px solid #f1f5f9;
    }

    .info-static .label {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-bottom: 2px;
    }

    .info-static .value {
        font-weight: 700;
        color: var(--text-main);
    }

    .table-item thead th {
        background-color: #f8fafc;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px;
        border-bottom: 2px solid #f1f5f9;
    }

    .table-item tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.88rem;
        vertical-align: middle;
    }

    .btn-save {
        background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 11px 26px;
        font-weight: 700;
        transition: all .25s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(5, 150, 105, .25);
        color: #ffffff;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: var(--text-main);
        border: none;
        border-radius: 12px;
        padding: 11px 22px;
        font-weight: 700;
        text-decoration: none;
        transition: all .25s;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        color: var(--text-main);
    }
</style>

<div class="container py-4">

    {{-- HEADER --}}
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

        <div class="z-1">
            <h3 class="fw-bold mb-1">
                <i class="fas fa-pen-to-square me-2"></i>
                Edit Transaksi Penjualan
            </h3>

            <p class="mb-0 opacity-88">
                Ubah metode pembayaran atau status transaksi #{{ $penjualan->id }}
            </p>
        </div>

        <div class="z-1">
            <a href="{{ route('penjualan.index') }}" class="btn-cancel">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

    </div>

    <div class="row g-4">

        {{-- FORM EDIT --}}
        <div class="col-lg-5">

            <div class="form-card">

                <div class="card-title">
                    <i class="fas fa-sliders"></i>
                    Detail Transaksi
                </div>

                {{-- INFORMASI TRANSAKSI --}}
                <div class="row g-3 mb-4">

                    <div class="col-6">
                        <div class="info-static">

                            <div class="label">
                                Kasir
                            </div>

                            <div class="value">
                                {{ $penjualan->user->name ?? '-' }}
                            </div>

                        </div>
                    </div>

                    <div class="col-6">
                        <div class="info-static">

                            <div class="label">
                                Tanggal Transaksi
                            </div>

                            <div class="value">
                                {{ \Carbon\Carbon::parse($penjualan->created_at)->format('d-m-Y H:i') }}
                            </div>

                        </div>
                    </div>

                    <div class="col-12">
                        <div class="info-static">

                            <div class="label">
                                Total Pembayaran
                            </div>

                            <div class="value text-success">
                                Rp {{ number_format($penjualan->total_pembayaran, 0, ',', '.') }}
                            </div>

                        </div>
                    </div>

                </div>

                {{-- FORM --}}
                <form action="{{ route('penjualan.update', $penjualan) }}" method="POST">

                    @csrf
                    @method('PUT')

                    {{-- METODE PEMBAYARAN --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Metode Pembayaran
                        </label>

                        <select name="metode_pembayaran" class="form-select" required>

                            <option value="CASH"
                                {{ old('metode_pembayaran', $penjualan->metode_pembayaran) === 'CASH' ? 'selected' : '' }}>
                                CASH
                            </option>

                            <option value="QRIS"
                                {{ old('metode_pembayaran', $penjualan->metode_pembayaran) === 'QRIS' ? 'selected' : '' }}>
                                QRIS
                            </option>

                            <option value="TRANSFER"
                                {{ old('metode_pembayaran', $penjualan->metode_pembayaran) === 'TRANSFER' ? 'selected' : '' }}>
                                TRANSFER
                            </option>

                        </select>

                        @error('metode_pembayaran')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- STATUS --}}
                    <div class="mb-4">

                        <label class="form-label">
                            Status Transaksi
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="OPEN"
                                {{ old('status', $penjualan->status) === 'OPEN' ? 'selected' : '' }}>
                                OPEN
                            </option>

                            <option value="COMPLETED"
                                {{ old('status', $penjualan->status) === 'COMPLETED' ? 'selected' : '' }}>
                                COMPLETED
                            </option>

                            <option value="CANCEL"
                                {{ old('status', $penjualan->status) === 'CANCEL' ? 'selected' : '' }}>
                                CANCEL
                            </option>

                        </select>

                        @error('status')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- BUTTON --}}
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn-save flex-grow-1">
                            <i class="fas fa-floppy-disk me-1"></i>
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('penjualan.index') }}" class="btn-cancel">
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>

        {{-- DAFTAR ITEM --}}
        <div class="col-lg-7">

            <div class="form-card">

                <div class="card-title">
                    <i class="fas fa-box-open"></i>
                    Item dalam Transaksi
                </div>

                <div class="table-responsive">

                    <table class="table table-item mb-0">

                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($penjualan->itemPenjualan as $item)

                                <tr>

                                    <td class="fw-medium">
                                        {{ $item->produk->nama ?? 'Produk telah dihapus' }}
                                    </td>

                                    <td class="text-center">
                                        {{ $item->kuantitas }}
                                    </td>

                                    <td class="text-end">
                                        Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                    </td>

                                    <td class="text-end fw-semibold text-success">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Tidak ada item pada transaksi ini.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="alert alert-warning mt-3 mb-0 small">

                    <i class="fas fa-circle-info me-1"></i>

                    Daftar item bersifat tampilan saja dan tidak dapat diubah dari halaman ini.

                </div>

            </div>

        </div>

    </div>

</div>

@endsection