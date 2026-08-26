<?php $__env->startSection('title', 'Kelola Jenis Produk'); ?>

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

  .table-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    padding: 24px;
  }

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
</style>

<div class="container py-4">
  <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="z-1">
      <h3 class="fw-bold mb-1"><i class="fas fa-tags me-2"></i>Halaman Jenis Produk</h3>
      <p class="mb-0 opacity-88">Kelola kategori dan jenis produk untuk sistem POS</p>
    </div>

    <div class="z-1">
      <a href="<?php echo e(route('admin.jenis_produk.create')); ?>" class="btn-create shadow-sm">
        <i class="fas fa-plus"></i> Tambah Jenis Produk
      </a>
    </div>
  </div>

  <div class="table-card">
    <div class="table-responsive">
      <table class="table table-modern">
        <thead>
          <tr>
            <th width="5%">#</th>
            <th>Nama Jenis</th>
            <th>Deskripsi</th>
            <th class="text-end" width="15%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $jenisProduks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenisProduk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="text-muted fw-semibold"><?php echo e($jenisProduks->firstItem() + $loop->index); ?></td>
            <td>
              <span class="fw-bold text-dark"><?php echo e($jenisProduk->nama); ?></span>
            </td>
            <td class="text-muted"><?php echo e($jenisProduk->deskripsi ?? '-'); ?></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?php echo e(route('admin.jenis_produk.edit', $jenisProduk)); ?>" class="btn btn-sm btn-outline-warning btn-act" title="Edit">
                  <i class="fas fa-pen"></i>
                </a>

                <form id="delete-form-<?php echo e($jenisProduk->id); ?>" action="<?php echo e(route('admin.jenis_produk.destroy', $jenisProduk)); ?>" method="POST" class="d-inline">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="button" class="btn btn-sm btn-outline-danger btn-act" onclick="confirmDelete(<?php echo e($jenisProduk->id); ?>)" title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="4" class="text-center py-5 text-muted">
              <i class="fas fa-tags fs-2 d-block mb-3 text-secondary opacity-50"></i>
              Tidak ada data jenis produk yang ditemukan.
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      <?php echo e($jenisProduks->links()); ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function confirmDelete(id) {
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: 'Data jenis produk ini akan dihapus permanen!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#059669',
      cancelButtonColor: '#dc2626',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('delete-form-' + id).submit();
      }
    });
  }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-UBOD\resources\views/jenis_produk/index.blade.php ENDPATH**/ ?>