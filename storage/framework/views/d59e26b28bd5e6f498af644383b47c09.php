<?php $__env->startSection('title', 'Riwayat Penjualan'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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

    /* Top Banner Header */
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

    /* Table Container */
    .table-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        padding: 24px;
    }

    /* Search Box Modern */
    .search-box .form-control {
        border-radius: 12px 0 0 12px;
        border: 1px solid #cbd5e1;
        border-right: none;
        padding: 11px 18px;
        font-size: 0.9rem;
    }

    .search-box .form-control:focus {
        border-color: var(--primary-green);
        box-shadow: none;
    }

    .search-box .btn-search {
        background-color: var(--dark-green);
        color: #ffffff;
        border-radius: 0 12px 12px 0;
        padding: 11px 22px;
        font-weight: 600;
        border: none;
        transition: all 0.2s;
    }

    .search-box .btn-search:hover {
        background-color: #047857;
    }

    /* Table Styling */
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
        font-size: 0.9rem;
    }

    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    .table-modern tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Action Buttons */
    .btn-act {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-create {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 12px;
        padding: 10px 22px;
        font-weight: 600;
        backdrop-filter: blur(4px);
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-create:hover {
        background: #ffffff;
        color: var(--dark-green);
        transform: translateY(-2px);
    }
</style>

<div class="container py-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="z-1">
            <h3 class="fw-bold mb-1"><i class="fas fa-shopping-cart me-2"></i>Halaman Penjualan</h3>
            <p class="mb-0 opacity-88">Pantau seluruh riwayat transaksi, metode pembayaran, dan status penjualan</p>
        </div>

        <div class="z-1">
            <a href="<?php echo e(route('penjualan.create')); ?>" class="btn-create shadow-sm">
                <i class="fas fa-plus-circle"></i> Transaksi Baru
            </a>
        </div>
    </div>

    <div class="table-card">
        <div class="row mb-4">
            <div class="col-md-6 col-lg-5">
                <form action="<?php echo e(route('penjualan.index')); ?>" method="GET">
                    <div class="input-group search-box">
                        <input
                            type="text"
                            name="search"
                            value="<?php echo e(request('search')); ?>"
                            class="form-control"
                            placeholder="Cari transaksi, kasir, atau metode...">
                        <button class="btn btn-search" type="submit">
                            <i class="fas fa-search me-1"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th width="4%">#</th>
                        <th>Tanggal Transaksi</th>
                        <th>Kasir</th>
                        <th>Total Pembayaran</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th class="text-end" width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $penjualans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $penjualan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-muted fw-bold">
                            <?php echo e(method_exists($penjualans, 'firstItem') ? $penjualans->firstItem() + $loop->index : $loop->iteration); ?>

                        </td>
                        <td>
                            <span class="fw-semibold text-dark">
                                <i class="far fa-clock me-1 text-muted"></i>
                                <?php echo e(\Carbon\Carbon::parse($penjualan->created_at)->format('d-m-Y H:i:s')); ?>

                            </span>
                        </td>
                        <td>
                            <span class="fw-medium text-dark"><?php echo e($penjualan->user->name ?? $penjualan->kasir); ?></span>
                        </td>
                        <td>
                            <span class="fw-bold text-success">
                                Rp <?php echo e(number_format($penjualan->total_pembayaran, 0, ',', '.')); ?>

                            </span>
                        </td>
                        
                        <td class="fw-medium text-dark">
                            <?php echo e(strtoupper($penjualan->metode_pembayaran ?? '-')); ?>

                        </td>

                        <td class="fw-medium text-dark">
                            <?php echo e(strtoupper($penjualan->status ?? '-')); ?>

                        </td>

                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('penjualan.show', $penjualan)); ?>" class="btn btn-sm btn-outline-info btn-act" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="<?php echo e(route('penjualan.edit', $penjualan)); ?>" class="btn btn-sm btn-outline-warning btn-act" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <form id="delete-form-<?php echo e($penjualan->id); ?>" action="<?php echo e(route('penjualan.destroy', $penjualan)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-act" onclick="confirmDelete(<?php echo e($penjualan->id); ?>)" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-receipt fs-2 d-block mb-2 opacity-25"></i>
                            Belum ada riwayat transaksi penjualan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(method_exists($penjualans, 'links')): ?>
        <div class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="text-muted small">
                Menampilkan data <?php echo e($penjualans->firstItem() ?? 0); ?> - <?php echo e($penjualans->lastItem() ?? 0); ?> dari <?php echo e($penjualans->total() ?? 0); ?> penjualan
            </div>
            <div>
                <?php echo e($penjualans->links()); ?>

            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data transaksi penjualan ini akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    <?php if(session('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "<?php echo e(session('success')); ?>",
            timer: 2000,
            showConfirmButton: false
        });
    <?php endif; ?>

    <?php if(session('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "<?php echo e(session('error')); ?>",
            confirmButtonColor: '#059669',
            confirmButtonText: 'Mengerti'
        });
    <?php endif; ?>
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-UBOD\resources\views/penjualan/index.blade.php ENDPATH**/ ?>