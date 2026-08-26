<?php $__env->startSection('title', 'Edit Produk'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  :root {
    --green-gradient: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
    --green-accent: #059669;
    --card-border: #e2e8f0;
  }

  .form-header {
    background: var(--green-gradient);
    border-radius: 16px;
    padding: 24px;
    color: #ffffff;
    box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.3);
    margin-bottom: 24px;
  }

  .form-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--card-border);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    padding: 32px;
  }

  .form-label {
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
  }

  .form-control,
  .form-select {
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    padding: 10px 14px;
  }

  .form-control:focus,
  .form-select:focus {
    border-color: #10b981;
    box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.15);
  }

  .btn-green {
    background: #059669;
    color: #ffffff;
    border-radius: 10px;
    padding: 10px 24px;
    font-weight: 600;
    border: none;
    transition: all 0.2s;
  }

  .btn-green:hover {
    background: #047857;
    color: #ffffff;
  }

  .img-preview {
    max-width: 120px;
    max-height: 120px;
    object-fit: cover;
    border-radius: 12px;
    border: 2px dashed #cbd5e1;
    display: none;
  }
</style>

<div class="container py-3">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="form-header d-flex align-items-center justify-content-between">
        <div>
          <h3 class="fw-bold mb-1"><i class="fas fa-edit me-2"></i>Edit Produk</h3>
          <p class="mb-0 opacity-75">Perbarui data produk yang ada di sistem</p>
        </div>
        <a href="<?php echo e(route('produk.index')); ?>" class="btn btn-light btn-sm fw-bold rounded-pill px-3 text-secondary">
          <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
      </div>

      <div class="form-card">
        
        <?php if($errors->any()): ?>
          <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-2"></i>Gagal Menyimpan Produk:</div>
            <ul class="mb-0 ps-3">
              <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="<?php echo e(route('produk.update', $produk)); ?>" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PUT'); ?>

          
          <div class="mb-3">
            <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('name', $produk->nama)); ?>" placeholder="Contoh: Es Teh Manis" required>
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          
          <div class="mb-3">
            <label for="jenis" class="form-label">Jenis Produk <span class="text-danger">*</span></label>
            <select name="jenis" id="jenis" class="form-select <?php $__errorArgs = ['jenis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
              <option value="" selected disabled>-- Pilih Jenis --</option>
              <?php $__currentLoopData = $jenisProduks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenisProduk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($jenisProduk->nama); ?>" <?php echo e(old('jenis', $produk->jenis) == $jenisProduk->nama ? 'selected' : ''); ?>><?php echo e($jenisProduk->nama); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['jenis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="purchase_price" class="form-label">Harga Beli (Rp) <span class="text-danger">*</span></label>
              <input type="number" name="purchase_price" id="purchase_price" class="form-control <?php $__errorArgs = ['purchase_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('purchase_price', $produk->harga_beli)); ?>" placeholder="0" required>
              <?php $__errorArgs = ['purchase_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
              <label for="selling_price" class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
              <input type="number" name="selling_price" id="selling_price" class="form-control <?php $__errorArgs = ['selling_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('selling_price', $produk->harga_jual)); ?>" placeholder="0" required>
              <?php $__errorArgs = ['selling_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
          </div>

          
          <div class="row mb-4">
            <div class="col-md-6">
              <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
              <input type="number" name="stock" id="stock" class="form-control <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('stock', $produk->stok)); ?>" placeholder="0" required>
              <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
              <label for="foto" class="form-label">Foto Produk</label>
              <input type="file" name="foto" id="foto" class="form-control <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*" onchange="previewImage(event)">
              <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

              <?php if($produk->foto): ?>
                <div class="mt-2">
                  <small class="text-muted">Foto saat ini:</small><br>
                  <img src="<?php echo e(asset('storage/' . $produk->foto)); ?>" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                </div>
              <?php endif; ?>

              <div class="mt-2">
                <img id="img_preview" class="img-preview" alt="Preview Gambar">
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?php echo e(route('produk.index')); ?>" class="btn btn-light fw-semibold px-4 rounded-3">Batal</a>
            <button type="submit" class="btn btn-green fw-semibold px-4 shadow-sm">
              <i class="fas fa-save me-1"></i> Update Produk
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function previewImage(event) {
    const reader = new FileReader();
    const imgElement = document.getElementById('img_preview');

    reader.onload = function() {
      imgElement.src = reader.result;
      imgElement.style.display = 'block';
    }

    if (event.target.files[0]) {
      reader.readAsDataURL(event.target.files[0]);
    }
  }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-UBOD\resources\views/produk/edit.blade.php ENDPATH**/ ?>