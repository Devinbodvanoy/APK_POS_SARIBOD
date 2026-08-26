@extends('layouts.app')

@section('title', 'Detail Penjualan #' . $penjualan->id)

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

  /* Header Card */
  .page-header {
    background: var(--green-gradient);
    border-radius: 20px;
    padding: 24px 32px;
    color: #ffffff;
    box-shadow: 0 12px 30px -5px rgba(16, 185, 129, 0.25);
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
  }

  /* Card Modern Container */
  .detail-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    padding: 28px;
    margin-bottom: 24px;
  }

  /* Info Grid Styling */
  .info-box {
    background-color: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 12px;
    padding: 16px 20px;
    height: 100%;
  }

  .info-label {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    font-weight: 600;
    margin-bottom: 4px;
  }

  .info-value {
    font-size: 1rem;
    font-weight: 700;
    color: var(--text-main);
  }

  /* Badges */
  .badge-status {
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    display: inline-block;
  }

  .badge-open {
    background-color: #fef3c7;
    color: #d97706;
    border: 1px solid #fde68a;
  }

  .badge-completed {
    background-color: var(--light-green);
    color: var(--dark-green);
    border: 1px solid #a7f3d0;
  }

  .badge-cash {
    background-color: #e0f2fe;
    color: #0369a1;
    border: 1px solid #bae6fd;
  }

  /* Table Modern */
  .table-modern {
    vertical-align: middle;
    margin-bottom: 0;
  }

  .table-modern thead th {
    background-color: #f8fafc;
    color: var(--text-muted);
    font-weight: 600;
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 16px 18px;
    border-bottom: 2px solid #f1f5f9;
  }

  .table-modern tbody td {
    padding: 16px 18px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.92rem;
  }

  .table-modern tbody tr:last-child td {
    border-bottom: none;
  }

  /* Tombol Kembali */
  .btn-back {
    background-color: #ffffff;
    color: var(--text-main);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 10px 20px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 5px rgba(0,0,0,0.03);
  }

  .btn-back:hover {
    background-color: #f1f5f9;
    color: var(--dark-green);
    border-color: #cbd5e1;
  }
</style>

<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <a href="{{ url()->previous() == request()->url() ? route('penjualan.index') : url()->previous() }}" class="btn-back">
      <i class="fas fa-arrow-left"></i> Kembali
    </a>

    <button class="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2" onclick="window.print()">
      <i class="fas fa-print me-1"></i> Cetak Struk
    </button>
  </div>

  <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
      <h3 class="fw-bold mb-1"><i class="fas fa-receipt me-2"></i>Detail Transaksi Penjualan</h3>
      <p class="mb-0 opacity-88">ID Penjualan: #{{ $penjualan->id }}</p>
    </div>
    <div class="text-md-end">
      <div class="fs-6 opacity-75">
        <i class="far fa-calendar-alt me-1"></i>
        {{ \Carbon\Carbon::parse($penjualan->created_at)->translatedFormat('d F Y, H:i:s') }}
      </div>
    </div>
  </div>

  <div class="detail-card">
    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-success me-2"></i>Informasi Transaksi</h5>

    <div class="row g-3">
      <div class="col-md-3 col-6">
        <div class="info-box">
          <div class="info-label">Kasir</div>
          <div class="info-value">
            <i class="fas fa-user-circle text-muted me-1"></i> {{ $penjualan->user->name ?? '-' }}
          </div>
        </div>
      </div>

      <div class="col-md-3 col-6">
        <div class="info-box">
          <div class="info-label">Status</div>
          <div class="info-value">
            <span class="badge-status {{ strtoupper($penjualan->status) == 'OPEN' ? 'badge-open' : 'badge-completed' }}">
              <i class="fas fa-circle fs-6 me-1"></i> {{ strtoupper($penjualan->status) }}
            </span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-6">
        <div class="info-box">
          <div class="info-label">Metode Pembayaran</div>
          <div class="info-value">
            <span class="badge-status badge-cash">
              <i class="fas fa-wallet me-1"></i> {{ strtoupper($penjualan->metode_pembayaran ?? 'CASH') }}
            </span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-6">
        <div class="info-box bg-success-subtle border-success-subtle">
          <div class="info-label text-success">Total Pembayaran</div>
          <div class="info-value text-success fs-5">
            Rp {{ number_format($penjualan->total_pembayaran, 0, ',', '.') }}
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="detail-card">
    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-boxes-stacked text-success me-2"></i>Daftar Item Produk</h5>

    <div class="table-responsive">
      <table class="table table-modern">
        <thead>
          <tr>
            <th width="5%">#</th>
            <th>Nama Produk</th>
            <th class="text-end" width="18%">Harga Satuan</th>
            <th class="text-center" width="12%">Qty</th>
            <th class="text-end" width="20%">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($penjualan->itemPenjualan as $item)
          @php
            // Menghitung harga satuan jika nilai $item->harga bernilai 0 di database
            $qty = $item->kuantitas ?? $item->qty ?? 1;
            $subtotal = $item->subtotal ?? 0;
            $hargaSatuan = ($item->harga ?? 0) > 0 ? $item->harga : ($qty > 0 ? $subtotal / $qty : 0);
          @endphp
          <tr>
            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
            <td>
              <span class="fw-bold text-dark d-block">
                {{ $item->produk->nama ?? $item->nama_produk ?? 'Produk Tidak Ditemukan' }}
              </span>
            </td>
            <td class="text-end text-muted">
              Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
            </td>
            <td class="text-center">
              <span class="badge bg-light text-dark border px-3 py-1.5 rounded-2 fw-bold">
                {{ $qty }}
              </span>
            </td>
            <td class="text-end fw-bold text-success">
              Rp {{ number_format($subtotal, 0, ',', '.') }}
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center py-4 text-muted">
              <i class="fas fa-box-open fs-3 d-block mb-2 opacity-25"></i>
              Tidak ada item produk pada transaksi ini.
            </td>
          </tr>
          @endforelse
        </tbody>
        <tfoot>
          <tr>
            <td colspan="4" class="text-end fw-bold fs-6 py-3">Total Akhir:</td>
            <td class="text-end fw-bold text-success fs-5 py-3">
              Rp {{ number_format($penjualan->total_pembayaran, 0, ',', '.') }}
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

@endsection