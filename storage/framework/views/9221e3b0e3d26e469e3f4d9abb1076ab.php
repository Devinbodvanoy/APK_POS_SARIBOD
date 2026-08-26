<?php $__env->startSection('title', 'Dashboard Ringkasan'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --green-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --green-accent: #059669;
        --bg-light: #f8fafc;
        --card-border: #e2e8f0;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-light);
    }

    .dashboard-header {
        background: var(--green-gradient);
        border-radius: 16px;
        padding: 24px 30px;
        color: #ffffff;
        box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.25);
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stat-card {
        border: 1px solid var(--card-border);
        border-radius: 16px;
        background: #ffffff;
        padding: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px -5px rgba(0, 0, 0, 0.08);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(16, 185, 129, 0.1);
        color: var(--green-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .custom-table {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--card-border);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
    }

    .custom-table table {
        margin-bottom: 0;
    }

    .custom-table thead {
        background-color: #f1f5f9;
        color: #475569;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .custom-table th,
    .custom-table td {
        padding: 14px 18px;
        vertical-align: middle;
    }

    .badge-soft-warning {
        background-color: #fef3c7;
        color: #d97706;
        border-radius: 20px;
        padding: 4px 12px;
        font-weight: 600;
    }

    .badge-soft-danger {
        background-color: #fee2e2;
        color: #dc2626;
        border-radius: 20px;
        padding: 4px 12px;
        font-weight: 600;
    }

    .badge-soft-success {
        background-color: #d1fae5;
        color: #059669;
        border-radius: 20px;
        padding: 4px 12px;
        font-weight: 600;
    }
</style>

<div class="container py-4">
    <div class="dashboard-header d-flex align-items-center justify-content-between">
        <div>
            <h2 class="mb-1 fw-bold">Ringkasan Hari Ini</h2>
            <p class="mb-0 opacity-75">
                <i class="far fa-calendar-alt me-2"></i><?php echo e($tanggalHariIni->translatedFormat('l, d F Y')); ?>

            </p>
        </div>
        <div class="d-none d-md-block opacity-25">
            <i class="fas fa-chart-line fa-3x"></i>
        </div>
    </div>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\User::class)): ?>
    <div class="mb-4">
        <h5 class="section-title">
            <i class="fas fa-wallet text-success"></i> Today's Sales
        </h5>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="stat-card d-flex align-items-center">
                    <div class="stat-icon me-3">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div>
                        <span class="text-muted small">Total Nilai Penjualan Hari Ini</span>
                        <h3 class="mb-0 fw-bold text-dark">Rp <?php echo e(number_format($ringkasan['total_penjualan'], 0, ',', '.')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card d-flex align-items-center">
                    <div class="stat-icon me-3">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <span class="text-muted small">Jumlah Transaksi Hari Ini</span>
                        <h3 class="mb-0 fw-bold text-dark"><?php echo e($ringkasan['total_transaksi']); ?> <small class="fs-6 text-muted">Transaksi</small></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <h5 class="section-title">
            <i class="fas fa-credit-card text-success"></i> Cash & Payment Status
        </h5>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="stat-card d-flex align-items-center">
                    <div class="stat-icon me-3">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <span class="text-muted small">Total Pembayaran Tunai</span>
                        <h3 class="mb-0 fw-bold text-dark">Rp <?php echo e(number_format($ringkasan['total_cash'], 0, ',', '.')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card d-flex align-items-center">
                    <div class="stat-icon me-3">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <div>
                        <span class="text-muted small">Total Pembayaran Non-Tunai</span>
                        <h3 class="mb-0 fw-bold text-dark">Rp <?php echo e(number_format($ringkasan['total_non_tunai'], 0, ',', '.')); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="mb-4">
        <h5 class="section-title">
            <i class="fas fa-exclamation-triangle text-warning"></i> Critical Inventory Status
        </h5>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="custom-table">
                    <div class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-secondary">Stok Rendah</h6>
                        <span class="badge badge-soft-warning">Perlu Re-stock</span>
                    </div>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col" width="10%">#</th>
                                <th scope="col">Nama Produk</th>
                                <th scope="col" class="text-end">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $produkStokRendah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($produkStokRendah->firstItem() + $index); ?></td>
                                <td class="fw-medium"><?php echo e($produk->nama); ?></td>
                                <td class="text-end">
                                    <span class="badge badge-soft-warning"><?php echo e($produk->stok); ?></span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="text-muted text-center py-4">
                                    <i class="fas fa-check-circle text-success mb-2 fs-4 d-block"></i>
                                    Seluruh produk dalam kondisi stok aman.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-2">
                    <?php echo e($produkStokRendah->links()); ?>

                </div>
            </div>

            <div class="col-md-6">
                <div class="custom-table">
                    <div class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-secondary">Stok Habis</h6>
                        <span class="badge badge-soft-danger">Kosong</span>
                    </div>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col" width="10%">#</th>
                                <th scope="col">Nama Produk</th>
                                <th scope="col" class="text-end">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $produkStokHabis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($produkStokHabis->firstItem() + $index); ?></td>
                                <td class="fw-medium"><?php echo e($produk->nama); ?></td>
                                <td class="text-end">
                                    <span class="badge badge-soft-danger"><?php echo e($produk->stok); ?></span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="text-muted text-center py-4">
                                    <i class="fas fa-check-circle text-success mb-2 fs-4 d-block"></i>
                                    Tidak ada produk yang kehabisan stok.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-2">
                    <?php echo e($produkStokHabis->links()); ?>

                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <h5 class="section-title">
            <i class="fas fa-fire text-danger"></i> Best Seller Products
        </h5>
        <div class="custom-table">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Sisa Stok</th>
                        <th scope="col" class="text-end">Unit Terjual</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $produkTerlaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold text-dark"><?php echo e($produk->nama); ?></td>
                        <td>
                            <span class="badge badge-soft-success"><?php echo e($produk->stok); ?> unit</span>
                        </td>
                        <td class="text-end fw-bold text-success">+<?php echo e($produk->total_terjual); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="3" class="text-muted text-center py-4">
                            Belum ada data penjualan produk.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-UBOD\resources\views/dashboard.blade.php ENDPATH**/ ?>