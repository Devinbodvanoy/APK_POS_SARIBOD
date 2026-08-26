<?php $__env->startSection('title', 'Kelola Produk'); ?>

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

  /* Top Banner Header Hijau Gradasi */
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

  /* Main Table Container */
  .table-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    padding: 24px;
  }

  /* Search Input Modern */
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

  /* Custom Table Styling */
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

  /* Thumbnail Gambar */
  .thumb-img {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
  }

  .thumb-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background-color: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
  }

  /* Badges */
  .badge-jenis {
    background-color: var(--light-green);
    color: var(--dark-green);
    border: 1px solid #a7f3d0;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 0.78rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  /* Tombol Tambah Produk */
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
</style>

<div class="container py-4">
  <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="z-1">
      <h3 class="fw-bold mb-1"><i class="fas fa-box-open me-2"></i>Halaman Produk</h3>
      <p class="mb-0 opacity-88">Kelola data inventaris produk, varian jenis, harga beli/jual, dan stok barang</p>
    </div>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Produk::class)): ?>
    <div class="z-1">
      <a href="<?php echo e(route('produk.create')); ?>" class="btn-create shadow-sm">
        <i class="fas fa-plus"></i> Tambah Produk
      </a>
    </div>
    <?php endif; ?>
  </div>

  <div class="table-card">
    <div class="row mb-4">
      <div class="col-md-6 col-lg-5">
        <form action="<?php echo e(route('produk.index')); ?>" method="GET">
          <div class="input-group search-box">
            <input
              type="text"
              name="search"
              value="<?php echo e(request('search')); ?>"
              class="form-control"
              placeholder="Cari nama atau jenis produk...">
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
            <th width="8%">Foto</th>
            <th>Nama Produk</th>
            <th>Jenis</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Input By</th>
            <th class="text-end" width="12%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="text-muted fw-semibold"><?php echo e($products->firstItem() + $loop->index); ?></td>
            <td>
              <?php if($product->foto && file_exists(public_path('storage/' . $product->foto))): ?>
              <img src="<?php echo e(asset('storage/' . $product->foto)); ?>" class="thumb-img" alt="Foto">
              <?php else: ?>
              <div class="thumb-icon">
                <i class="fas fa-box fs-5"></i>
              </div>
              <?php endif; ?>
            </td>
            <td>
              <span class="fw-bold text-dark d-block"><?php echo e($product->nama); ?></span>
            </td>
            <td>
              <span class="badge-jenis">
                <?php if(strtolower($product->jenis ?? '') == 'makanan'): ?>
                <i class="fas fa-utensils"></i>
                <?php elseif(strtolower($product->jenis ?? '') == 'minuman'): ?>
                <i class="fas fa-glass-water"></i>
                <?php elseif(strtolower($product->jenis ?? '') == 'elektronik'): ?>
                <i class="fas fa-laptop"></i>
                <?php else: ?>
                <i class="fas fa-tag"></i>
                <?php endif; ?>
                <?php echo e($product->jenis ?? '-'); ?>

              </span>
            </td>
            <td class="text-muted">Rp <?php echo e(number_format($product->harga_beli, 0, ',', '.')); ?></td>
            <td class="fw-bold text-success">Rp <?php echo e(number_format($product->harga_jual, 0, ',', '.')); ?></td>
            <td>
              <span class="badge <?php echo e($product->stok <= 5 ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-light text-dark border'); ?> px-2.5 py-1.5 rounded-2">
                <?php echo e($product->stok); ?> unit
              </span>
            </td>
            <td class="text-muted small"><?php echo e($product->user->name ?? '-'); ?></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $product)): ?>
                <a href="<?php echo e(route('produk.show', $product)); ?>" class="btn btn-sm btn-outline-info btn-act" title="Detail">
                  <i class="fas fa-eye"></i>
                </a>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $product)): ?>
                <a href="<?php echo e(route('produk.edit', $product)); ?>" class="btn btn-sm btn-outline-warning btn-act" title="Edit">
                  <i class="fas fa-pen"></i>
                </a>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $product)): ?>
                <form id="delete-form-<?php echo e($product->id); ?>" action="<?php echo e(route('produk.destroy', $product)); ?>" method="POST" class="d-inline">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="button" class="btn btn-sm btn-outline-danger btn-act" onclick="confirmDelete(<?php echo e($product->id); ?>)" title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="9" class="text-center py-5 text-muted">
              <i class="fas fa-inbox fs-2 d-block mb-2 opacity-25"></i>
              Belum ada data produk yang tersedia.
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <div class="text-muted small">
        Menampilkan data <?php echo e($products->firstItem() ?? 0); ?> - <?php echo e($products->lastItem() ?? 0); ?> dari <?php echo e($products->total()); ?> produk
      </div>
      <div>
        <?php echo e($products->links()); ?>

      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // Fungsi Konfirmasi Hapus Data
  function confirmDelete(id) {
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: "Data produk ini akan dihapus secara permanen!",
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

  // Notifikasi Berhasil (Success Toast)
  <?php if(session('success')): ?>
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: "<?php echo e(session('success')); ?>",
      timer: 2000,
      showConfirmButton: false
    });
  <?php endif; ?>

  // Notifikasi Gagal (Error Modal / Constraint Violation)
  <?php if(session('error')): ?>
    Swal.fire({
      icon: 'error',
      title: 'Gagal Menghapus!',
      text: "<?php echo e(session('error')); ?>",
      confirmButtonColor: '#059669',
      confirmButtonText: 'Mengerti'
    });
  <?php endif; ?>
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-UBOD\resources\views/produk/index.blade.php ENDPATH**/ ?>