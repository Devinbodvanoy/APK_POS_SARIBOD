<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4"
    style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">

    <div class="container">

        
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center"
            href="<?php echo e(route('dashboard')); ?>">
            <i class="fas fa-cash-register me-2"></i>
            POS
        </a>


        
        <button
            class="navbar-toggler border-0"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">


                
                <li class="nav-item">

                    <a
                        class="nav-link px-3 <?php echo e(Request::is('dashboard*') ? 'active fw-bold' : ''); ?>"
                        href="<?php echo e(route('dashboard')); ?>">

                        <i class="fas fa-chart-line me-1"></i>
                        Dashboard

                    </a>

                </li>


                
                <li class="nav-item">

                    <a
                        class="nav-link px-3 <?php echo e(Request::is('admin/users*') || Request::is('users*') ? 'active fw-bold' : ''); ?>"
                        href="<?php echo e(route('admin.users.index')); ?>">

                        <i class="fas fa-users me-1"></i>
                        Users

                    </a>

                </li>


                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\JenisProduk::class)): ?>

                <li class="nav-item">

                    <a
                        class="nav-link px-3 <?php echo e(Request::is('admin/jenis_produk*') ? 'active fw-bold' : ''); ?>"
                        href="<?php echo e(route('admin.jenis_produk.index')); ?>">

                        <i class="fas fa-tags me-1"></i>
                        Jenis Produk

                    </a>

                </li>

                <?php endif; ?>


                
                <li class="nav-item">

                    <a
                        class="nav-link px-3 <?php echo e(Request::is('produk*') ? 'active fw-bold' : ''); ?>"
                        href="<?php echo e(route('produk.index')); ?>">

                        <i class="fas fa-box me-1"></i>
                        Produk

                    </a>

                </li>


                
                <li class="nav-item">

                    <a
                        class="nav-link px-3 <?php echo e(Request::is('penjualan*') ? 'active fw-bold' : ''); ?>"
                        href="<?php echo e(route('penjualan.index')); ?>">

                        <i class="fas fa-shopping-cart me-1"></i>
                        Penjualan

                    </a>

                </li>


                
                <li class="nav-item">

                    <a
                        class="nav-link px-3 <?php echo e(Request::is('tentang*') ? 'active fw-bold' : ''); ?>"
                        href="<?php echo e(route('tentang')); ?>">

                        <i class="fas fa-info-circle me-1"></i>
                        Tentang Aplikasi

                    </a>

                </li>


                
                <li class="nav-item">

                    <a
                        class="nav-link px-3 <?php echo e(Request::is('profile*') ? 'active fw-bold' : ''); ?>"
                        href="<?php echo e(route('profile')); ?>">

                        <i class="fas fa-user-circle me-1"></i>
                        Profile

                    </a>

                </li>

            </ul>


            
            <form
                action="<?php echo e(route('logout')); ?>"
                method="POST"
                class="d-flex align-items-center">

                <?php echo csrf_field(); ?>

                <button
                    type="submit"
                    class="btn btn-light btn-sm fw-bold text-danger px-3 py-2 rounded-pill shadow-sm">

                    <i class="fas fa-sign-out-alt me-1"></i>
                    Logout

                </button>

            </form>

        </div>

    </div>

</nav>
<?php /**PATH C:\laragon\www\APK_POS_NEW\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>