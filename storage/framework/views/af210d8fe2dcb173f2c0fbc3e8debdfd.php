<?php $__env->startSection('title', 'Kelola Users'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --green-gradient: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
        --green-accent: #059669;
        --bg-light: #f8fafc;
        --card-border: #e2e8f0;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-light);
    }

    /* Header Banner Gradasi Hijau */
    .page-header {
        background: var(--green-gradient);
        border-radius: 20px;
        padding: 30px;
        color: #ffffff;
        box-shadow: 0 12px 30px -5px rgba(16, 185, 129, 0.3);
        margin-bottom: 28px;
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

    .custom-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid var(--card-border);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        padding: 28px;
    }

    .btn-gradient-green {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        backdrop-filter: blur(5px);
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-gradient-green:hover {
        background: #ffffff;
        color: #059669;
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    .search-input {
        border-radius: 12px 0 0 12px;
        border: 1px solid var(--card-border);
        padding: 12px 18px;
        background-color: #f8fafc;
    }

    .search-input:focus {
        background-color: #ffffff;
        border-color: #10b981;
        box-shadow: none;
    }

    .btn-search {
        background-color: #059669;
        color: #ffffff;
        border-radius: 0 12px 12px 0;
        padding: 12px 24px;
        font-weight: 600;
        border: none;
    }

    .btn-search:hover {
        background-color: #047857;
        color: #ffffff;
    }

    .custom-table {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid var(--card-border);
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
        padding: 16px 20px;
        vertical-align: middle;
    }

    .badge-role-admin {
        background-color: #d1fae5;
        color: #059669;
        border-radius: 20px;
        padding: 6px 14px;
        font-weight: 600;
        border: 1px solid #a7f3d0;
    }

    .badge-role-kasir {
        background-color: #e0f2fe;
        color: #0284c7;
        border-radius: 20px;
        padding: 6px 14px;
        font-weight: 600;
        border: 1px solid #bae6fd;
    }
</style>

<div class="container py-4">
    <div class="page-header d-flex align-items-center justify-content-between">
        <div class="z-1">
            <h2 class="mb-1 fw-bold">Halaman Users</h2>
            <p class="mb-0 opacity-88">Kelola data pengguna dan hak akses sistem</p>
        </div>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="btn-gradient-green z-1 shadow-sm">
            <i class="fas fa-user-plus me-2"></i> Tambah User
        </a>
    </div>

    <div class="custom-card">
        
        <form action="<?php echo e(route('admin.users.index')); ?>" method="GET" class="mb-4">
            <div class="input-group">
                <input
                    type="text"
                    name="search"
                    value="<?php echo e(request('search')); ?>"
                    class="form-control search-input"
                    placeholder="Cari berdasarkan nama atau email...">
                <button class="btn btn-search" type="submit">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>
        </form>

        <div class="table-responsive custom-table">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th scope="col" width="5%">#</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold text-secondary"><?php echo e($users->firstItem() + $loop->index); ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3 rounded-circle bg-light d-flex align-items-center justify-content-center text-success fw-bold" style="width: 38px; height: 38px; border: 1px solid #a7f3d0;">
                                    <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                </div>
                                <span class="fw-medium text-dark"><?php echo e($user->name); ?></span>
                            </div>
                        </td>
                        <td class="text-muted"><?php echo e($user->email); ?></td>
                        <td>
                            <?php $roleName = $user->role->name ?? 'Kasir'; ?>
                            <?php if(strtolower($roleName) == 'admin'): ?>
                            <span class="badge badge-role-admin">
                                <i class="fas fa-user-shield me-1"></i> <?php echo e($roleName); ?>

                            </span>
                            <?php else: ?>
                            <span class="badge badge-role-kasir">
                                <i class="fas fa-user-tag me-1"></i> <?php echo e($roleName); ?>

                            </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-sm btn-warning me-1 px-3 rounded-2 fw-semibold">
                                <i class="fas fa-pen me-1"></i> Edit
                            </a>
                            
                            <form id="delete-user-form-<?php echo e($user->id); ?>" action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="button" class="btn btn-sm btn-danger px-3 rounded-2 fw-semibold" onclick="confirmDeleteUser(<?php echo e($user->id); ?>)">
                                    <i class="fas fa-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-user-slash fs-2 d-block mb-3 text-secondary opacity-50"></i>
                            Tidak ada data user yang ditemukan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <?php echo e($users->links()); ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // Fungsi Konfirmasi Hapus User
  function confirmDeleteUser(id) {
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: "Data user ini akan dihapus dari sistem!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal',
      reverseButtons: true
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('delete-user-form-' + id).submit();
      }
    });
  }

  // Popup Notifikasi Berhasil (Sukses)
  <?php if(session('success')): ?>
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: "<?php echo e(session('success')); ?>",
      timer: 2000,
      showConfirmButton: false
    });
  <?php endif; ?>

  // Popup Notifikasi Gagal (Error Foreign Key / Batasan Sistem)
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-UBOD\resources\views/users/index.blade.php ENDPATH**/ ?>