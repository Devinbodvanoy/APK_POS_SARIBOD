<?php $__env->startSection('title', 'Tentang Aplikasi'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: #f8fafc;
    color: var(--text-main);
  }

  .page-header {
    background: var(--green-gradient);
    border-radius: 20px;
    padding: 32px;
    color: #ffffff;
    box-shadow: 0 12px 30px -5px rgba(16, 185, 129, 0.25);
    margin-bottom: 32px;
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

  .info-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    padding: 32px;
    margin-bottom: 24px;
  }

  .feature-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    background: rgba(16, 185, 129, 0.1);
    color: var(--primary-green);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 16px;
  }

  .section-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-top: 24px;
  }

  .feature-item {
    background: #f8fafc;
    border-radius: 16px;
    padding: 24px;
    border: 1px solid var(--border-color);
    transition: all 0.3s ease;
  }

  .feature-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px -5px rgba(16, 185, 129, 0.15);
    border-color: var(--primary-green);
  }

  .feature-item h5 {
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 8px;
  }

  .feature-item p {
    color: var(--text-muted);
    font-size: 0.9rem;
    margin-bottom: 0;
  }

  .version-badge {
    background: var(--light-green);
    color: var(--dark-green);
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
    border: 1px solid #a7f3d0;
  }
</style>

<div class="container py-4">
  <div class="page-header">
    <div class="z-1">
      <h2 class="fw-bold mb-2"><i class="fas fa-info-circle me-2"></i>Tentang Aplikasi POS</h2>
      <p class="mb-0 opacity-88">Sistem Point of Sale modern untuk kelola bisnis Anda</p>
    </div>
    <div class="z-1 mt-3">
      <span class="version-badge">
        <i class="fas fa-code-branch me-1"></i> Version 1.0.0
      </span>
    </div>
  </div>

  <div class="info-card">
    <h4 class="section-title">
      <i class="fas fa-bullseye text-success"></i> Tentang Aplikasi
    </h4>
    <p class="text-muted mb-4">
      Aplikasi Point of Sale (POS) ini dirancang untuk membantu pengelolaan bisnis retail dengan mudah dan efisien.
      Aplikasi ini menyediakan fitur lengkap untuk manajemen produk, penjualan, dan laporan keuangan secara real-time.
    </p>

    <div class="feature-grid">
      <div class="feature-item">
        <div class="feature-icon">
          <i class="fas fa-box-open"></i>
        </div>
        <h5>Manajemen Produk</h5>
        <p>Kelola inventaris produk dengan mudah, termasuk harga beli, harga jual, dan stok barang.</p>
      </div>

      <div class="feature-item">
        <div class="feature-icon">
          <i class="fas fa-shopping-cart"></i>
        </div>
        <h5>Transaksi Penjualan</h5>
        <p>Proses transaksi penjualan dengan cepat dan akurat, dukungan berbagai metode pembayaran.</p>
      </div>

      <div class="feature-item">
        <div class="feature-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <h5>Laporan & Dashboard</h5>
        <p>Pantau performa bisnis dengan dashboard informatif dan laporan penjualan terperinci.</p>
      </div>

      <div class="feature-item">
        <div class="feature-icon">
          <i class="fas fa-users"></i>
        </div>
        <h5>Manajemen User</h5>
        <p>Kelola akses pengguna dengan sistem role-based (Admin dan Kasir) untuk keamanan data.</p>
      </div>

      <div class="feature-item">
        <div class="feature-icon">
          <i class="fas fa-tags"></i>
        </div>
        <h5>Kategori Produk</h5>
        <p>Organisir produk dengan sistem kategori/jenis produk untuk kemudahan pencarian.</p>
      </div>

      <div class="feature-item">
        <div class="feature-icon">
          <i class="fas fa-bell"></i>
        </div>
        <h5>Notifikasi Stok</h5>
        <p>Dapatkan peringatan otomatis ketika stok produk menipis untuk re-stock yang tepat waktu.</p>
      </div>
    </div>
  </div>

  <div class="info-card">
    <h4 class="section-title">
      <i class="fas fa-cogs text-success"></i> Teknologi yang Digunakan
    </h4>
    <div class="row">
      <div class="col-md-6">
        <ul class="list-unstyled">
          <li class="mb-2">
            <i class="fab fa-laravel text-danger me-2"></i>
            <strong>Laravel 11</strong> - Framework PHP modern
          </li>
          <li class="mb-2">
            <i class="fas fa-database text-primary me-2"></i>
            <strong>MySQL</strong> - Database management
          </li>
          <li class="mb-2">
            <i class="fab fa-bootstrap text-purple me-2"></i>
            <strong>Bootstrap 5</strong> - CSS Framework
          </li>
        </ul>
      </div>
      <div class="col-md-6">
        <ul class="list-unstyled">
          <li class="mb-2">
            <i class="fab fa-html5 text-orange me-2"></i>
            <strong>Blade Templates</strong> - Template engine Laravel
          </li>
          <li class="mb-2">
            <i class="fas fa-shield-alt text-success me-2"></i>
            <strong>Authentication</strong> - Sistem keamanan user
          </li>
          <li class="mb-2">
            <i class="fas fa-lock text-secondary me-2"></i>
            <strong>Authorization</strong> - Role-based access control
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="info-card">
    <h4 class="section-title">
      <i class="fas fa-envelope text-success"></i> Kontak & Dukungan
    </h4>
    <p class="text-muted mb-3">
      Untuk pertanyaan, saran, atau dukungan teknis, silakan hubungi tim pengembang.
    </p>
    <div class="d-flex gap-3">
      <a href="#" class="btn btn-outline-success">
        <i class="fab fa-github me-2"></i> GitHub Repository
      </a>
      <a href="#" class="btn btn-outline-primary">
        <i class="fas fa-envelope me-2"></i> Email Support
      </a>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-UBOD\resources\views/tentang.blade.php ENDPATH**/ ?>