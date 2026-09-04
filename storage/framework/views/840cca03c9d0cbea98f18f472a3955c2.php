

<?php $__env->startSection('title', 'Profile'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --green-1: #047857;
        --green-2: #059669;
        --green-3: #10b981;
        --green-4: #34d399;
        --green-light: #ecfdf5;

        --dark: #0f172a;
        --text: #334155;
        --muted: #64748b;
        --border: #e2e8f0;
        --bg: #f6faf8;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--bg);
        color: var(--dark);
    }

    /* =========================
       PROFILE HEADER
    ========================== */

    .profile-cover {
        position: relative;
        overflow: hidden;
        min-height: 280px;
        border-radius: 28px;
        background:
            linear-gradient(
                135deg,
                rgba(4, 120, 87, .97),
                rgba(5, 150, 105, .92),
                rgba(16, 185, 129, .88)
            );

        background-size: cover;
        background-position: center;

        box-shadow:
            0 20px 50px rgba(5, 150, 105, .20);
    }

    .profile-cover::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        top: -220px;
        right: -100px;
    }

    .profile-cover::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        bottom: -180px;
        left: 30%;
    }

    .cover-content {
        position: relative;
        z-index: 2;
        height: 100%;
        min-height: 280px;
        padding: 40px;
        display: flex;
        align-items: center;
    }

    /* =========================
       PROFILE PHOTO
    ========================== */

    .profile-photo-wrapper {
        position: relative;
        margin-right: 28px;
    }

    .profile-photo {
        width: 145px;
        height: 145px;
        object-fit: cover;
        border-radius: 50%;
        border: 6px solid rgba(255,255,255,.9);
        box-shadow:
            0 10px 30px rgba(0,0,0,.20);
        background: #d1fae5;
    }

    .profile-status {
        position: absolute;
        width: 25px;
        height: 25px;
        background: #22c55e;
        border: 4px solid white;
        border-radius: 50%;
        right: 8px;
        bottom: 12px;
    }

    .profile-name {
        color: white;
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .profile-email {
        color: rgba(255,255,255,.85);
        font-size: .95rem;
        margin-bottom: 15px;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 16px;
        border-radius: 30px;
        background: rgba(255,255,255,.18);
        border: 1px solid rgba(255,255,255,.25);
        color: white;
        font-weight: 600;
        backdrop-filter: blur(10px);
    }

    /* =========================
       BUTTON
    ========================== */

    .btn-edit {
        position: absolute;
        right: 35px;
        top: 35px;
        z-index: 5;

        background: white;
        color: var(--green-1);

        border: none;
        border-radius: 12px;
        padding: 11px 18px;

        font-weight: 700;

        box-shadow: 0 8px 20px rgba(0,0,0,.12);
        transition: .3s;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        color: var(--green-2);
        box-shadow: 0 12px 25px rgba(0,0,0,.16);
    }

    /* =========================
       MAIN CARD
    ========================== */

    .profile-card {
        background: white;
        border-radius: 22px;
        border: 1px solid var(--border);
        padding: 28px;
        box-shadow: 0 10px 35px rgba(15,23,42,.04);
        height: 100%;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title i {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: var(--green-light);
        color: var(--green-2);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* =========================
       INFORMATION
    ========================== */

    .info-row {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;

        border-radius: 12px;
        background: #f0fdf4;
        color: var(--green-2);

        display: flex;
        align-items: center;
        justify-content: center;

        margin-right: 14px;
    }

    .info-label {
        font-size: .78rem;
        color: var(--muted);
        margin-bottom: 3px;
    }

    .info-value {
        font-weight: 600;
        color: var(--dark);
    }

    /* =========================
       STATISTIC
    ========================== */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .stat-box {
        padding: 20px 15px;
        border-radius: 16px;
        background: linear-gradient(145deg, #f0fdf4, #ecfdf5);
        border: 1px solid #d1fae5;
        text-align: center;
        transition: .3s;
    }

    .stat-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(16,185,129,.12);
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        margin: auto auto 10px;

        border-radius: 12px;
        background: white;
        color: var(--green-2);

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-number {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--green-1);
    }

    .stat-label {
        font-size: .75rem;
        color: var(--muted);
        margin-top: 3px;
    }

    /* =========================
       SECURITY CARD
    ========================== */

    .security-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 17px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .security-item:last-child {
        border-bottom: none;
    }

    .security-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .security-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f0fdf4;
        color: var(--green-2);
    }

    .security-title {
        font-weight: 700;
        font-size: .9rem;
    }

    .security-desc {
        font-size: .75rem;
        color: var(--muted);
    }

    .status-active {
        padding: 6px 11px;
        background: #dcfce7;
        color: #15803d;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 700;
    }

    /* =========================
       RESPONSIVE
    ========================== */

    @media(max-width: 768px) {

        .profile-cover {
            min-height: auto;
        }

        .cover-content {
            min-height: auto;
            padding: 35px 25px;
            flex-direction: column;
            text-align: center;
        }

        .profile-photo-wrapper {
            margin-right: 0;
            margin-bottom: 18px;
        }

        .profile-name {
            font-size: 1.6rem;
        }

        .btn-edit {
            position: relative;
            right: auto;
            top: auto;
            margin-top: 20px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="container py-4">

    
    <div class="profile-cover mb-4">

        <a href="<?php echo e(route('profile.edit')); ?>" class="btn-edit text-decoration-none">
            <i class="fas fa-pen me-2"></i>
            Edit Profile
        </a>

        <div class="cover-content">

            <div>

                <div class="profile-name">
                    <?php echo e(Auth::user()->name ?? 'Admin POS'); ?>

                </div>

                <div class="profile-email">
                    <i class="fas fa-envelope me-2"></i>
                    <?php echo e(Auth::user()->email ?? 'admin@pos.com'); ?>

                </div>

                <span class="role-badge">
                    <i class="fas fa-shield-halved"></i>
                    <?php echo e(Auth::user()->role->name ?? 'Belum ada role'); ?>

                </span>

            </div>

        </div>
    </div>


    <div class="row g-4">

        
        <div class="col-lg-7">

            <div class="profile-card">

                <div class="card-title">
                    <i class="fas fa-user"></i>
                    Informasi Profile
                </div>

                <div class="info-row">

                    <div class="info-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <div class="info-label">
                            Nama Lengkap
                        </div>

                        <div class="info-value">
                            <?php echo e(Auth::user()->name ?? 'Admin POS'); ?>

                        </div>
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>

                    <div>
                        <div class="info-label">
                            Email
                        </div>

                        <div class="info-value">
                            <?php echo e(Auth::user()->email ?? 'admin@pos.com'); ?>

                        </div>
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-icon">
                        <i class="fas fa-user-tag"></i>
                    </div>

                    <div>
                        <div class="info-label">
                            Role
                        </div>

                        <div class="info-value">
                            <?php echo e(Auth::user()->role->name ?? 'Belum ada role'); ?>

                        </div>
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-icon">
                        <i class="fas fa-calendar"></i>
                    </div>

                    <div>
                        <div class="info-label">
                            Bergabung Sejak
                        </div>

                        <div class="info-value">
                            <?php echo e(Auth::user()->created_at
                                ? Auth::user()->created_at->format('d F Y')
                                : '-'); ?>

                        </div>
                    </div>

                </div>

            </div>

        </div>


        
        <div class="col-lg-5">

            <div class="profile-card">

                <div class="card-title">
                    <i class="fas fa-chart-simple"></i>
                    Aktivitas
                </div>

                <div class="stats-grid">

                    <div class="stat-box">

                        <div class="stat-icon">
                            <i class="fas fa-cart-shopping"></i>
                        </div>

                        <div class="stat-number">
                            128
                        </div>

                        <div class="stat-label">
                            Transaksi
                        </div>

                    </div>


                    <div class="stat-box">

                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>

                        <div class="stat-number">
                            245
                        </div>

                        <div class="stat-label">
                            Produk
                        </div>

                    </div>


                    <div class="stat-box">

                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>

                        <div class="stat-number">
                            98%
                        </div>

                        <div class="stat-label">
                            Aktif
                        </div>

                    </div>

                </div>

            </div>

        </div>


        
        <div class="col-12">

            <div class="profile-card">

                <div class="card-title">
                    <i class="fas fa-shield-halved"></i>
                    Keamanan Akun
                </div>


                <div class="security-item">

                    <div class="security-left">

                        <div class="security-icon">
                            <i class="fas fa-lock"></i>
                        </div>

                        <div>

                            <div class="security-title">
                                Password
                            </div>

                            <div class="security-desc">
                                Password akun Anda terlindungi
                            </div>

                        </div>

                    </div>

                    <span class="status-active">
                        Aman
                    </span>

                </div>


                <div class="security-item">

                    <div class="security-left">

                        <div class="security-icon">
                            <i class="fas fa-circle-check"></i>
                        </div>

                        <div>

                            <div class="security-title">
                                Status Akun
                            </div>

                            <div class="security-desc">
                                Akun dapat digunakan secara normal
                            </div>

                        </div>

                    </div>

                    <span class="status-active">
                        Aktif
                    </span>

                </div>


                <div class="security-item">

                    <div class="security-left">

                        <div class="security-icon">
                            <i class="fas fa-clock"></i>
                        </div>

                        <div>

                            <div class="security-title">
                                Login Terakhir
                            </div>

                            <div class="security-desc">
                                Aktivitas login terakhir akun
                            </div>

                        </div>

                    </div>

                    <span class="status-active">
                        Online
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS_NEW\resources\views/profile.blade.php ENDPATH**/ ?>