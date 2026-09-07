<?php $__env->startSection('title', 'Riwayat Penjualan'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --green: #059669;
        --green-light: #10b981;
        --green-dark: #047857;
        --green-soft: #ecfdf5;

        --blue: #0ea5e9;
        --yellow: #f59e0b;
        --red: #ef4444;

        --text: #1e293b;
        --muted: #64748b;
        --border: #e2e8f0;
        --background: #f5f8fa;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: var(--background);
        color: var(--text);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* =========================
       MAIN CONTAINER
    ========================= */

    .sales-container {
        width: 100%;
        padding: 30px;
    }

    /* =========================
       HEADER
    ========================= */

    .sales-header {
        position: relative;
        overflow: hidden;

        width: 100%;
        min-height: 130px;

        padding: 28px 32px;

        border-radius: 15px;

        background:
            linear-gradient(
                135deg,
                #059669 0%,
                #10b981 50%,
                #34d399 100%
            );

        color: white;

        box-shadow:
            0 10px 25px rgba(5, 150, 105, .20);

        margin-bottom: 24px;
    }

    .sales-header::before {
        content: "";

        position: absolute;

        width: 220px;
        height: 220px;

        right: -90px;
        top: -80px;

        background: rgba(255,255,255,.08);

        border-radius: 50%;
    }

    .sales-header::after {
        content: "";

        position: absolute;

        width: 130px;
        height: 130px;

        right: 80px;
        bottom: -90px;

        background: rgba(255,255,255,.06);

        border-radius: 50%;
    }

    .header-content {
        position: relative;
        z-index: 2;

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 20px;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .header-icon {
        width: 52px;
        height: 52px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 28px;
    }

    .header-title h2 {
        margin: 0;

        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
    }

    .header-title p {
        margin: 7px 0 0;

        font-size: 12px;
        font-weight: 400;

        opacity: .92;
    }

    /* =========================
       TRANSAKSI BARU
    ========================= */

    .btn-create {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 11px 18px;

        border: 1px solid rgba(255,255,255,.25);
        border-radius: 9px;

        background: rgba(255,255,255,.20);

        color: white;
        text-decoration: none;

        font-size: 11px;
        font-weight: 700;

        transition: .2s ease;

        white-space: nowrap;
    }

    .btn-create:hover {
        background: white;
        color: var(--green-dark);

        transform: translateY(-2px);
    }

    /* =========================
       TABLE CARD
    ========================= */

    .sales-card {
        width: 100%;

        padding: 25px;

        background: white;

        border-radius: 15px;

        box-shadow:
            0 7px 25px rgba(15, 23, 42, .05);

        border: 1px solid #edf1f3;
    }

    /* =========================
       SEARCH
    ========================= */

    .search-area {
        margin-bottom: 20px;
    }

    .search-form {
        display: flex;

        width: 100%;
        max-width: 520px;
    }

    .search-input {
        flex: 1;

        height: 42px;

        padding: 0 15px;

        border: 1px solid #dbe4ea;
        border-right: none;

        border-radius: 9px 0 0 9px;

        outline: none;

        font-family: inherit;
        font-size: 11px;

        color: var(--text);
    }

    .search-input:focus {
        border-color: var(--green-light);
    }

    .search-button {
        height: 42px;

        padding: 0 17px;

        border: none;

        background: var(--green-dark);
        color: white;

        border-radius: 0 9px 9px 0;

        cursor: pointer;

        font-family: inherit;
        font-size: 11px;
        font-weight: 700;

        transition: .2s;
    }

    .search-button:hover {
        background: #065f46;
    }

    /* =========================
       TABLE
    ========================= */

    .table-wrapper {
        width: 100%;

        overflow-x: auto;

        border: 1px solid #e7edf1;

        border-radius: 12px;
    }

    .sales-table {
        width: 100%;

        border-collapse: collapse;

        min-width: 950px;
    }

    .sales-table thead {
        background: #f5f8fa;
    }

    .sales-table th {
        padding: 14px 15px;

        color: #64748b;

        font-size: 9px;
        font-weight: 800;

        text-transform: uppercase;

        white-space: nowrap;

        border-bottom: 1px solid #e5ebef;
    }

    .sales-table td {
        padding: 13px 15px;

        font-size: 10px;

        color: #334155;

        border-bottom: 1px solid #edf1f3;

        vertical-align: middle;

        white-space: nowrap;
    }

    .sales-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sales-table tbody tr {
        transition: .15s;
    }

    .sales-table tbody tr:hover {
        background: #f9fcfb;
    }

    .number {
        font-weight: 700;
        color: #64748b !important;
    }

    /* =========================
       DATE
    ========================= */

    .date-wrapper {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .date-wrapper i {
        color: #94a3b8;
        font-size: 11px;
    }

    /* =========================
       KASIR
    ========================= */

    .cashier {
        font-weight: 600;
        color: #334155;
    }

    /* =========================
       TOTAL
    ========================= */

    .payment-total {
        color: var(--green-dark) !important;
        font-weight: 800;
    }

    /* =========================
       METHOD
    ========================= */

    .payment-method {
        font-weight: 600;
        color: #475569;
    }

    /* =========================
       STATUS
    ========================= */

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-width: 76px;

        padding: 6px 12px;

        border-radius: 20px;

        font-size: 8px;
        font-weight: 800;

        letter-spacing: .2px;
    }

    .status-completed {
        background: #dff7ee;
        color: #059669;
    }

    .status-open {
        background: #fff2bd;
        color: #c88700;
    }

    .status-other {
        background: #e2e8f0;
        color: #475569;
    }

    /* =========================
       ACTION
    ========================= */

    .action-wrapper {
        display: flex;
        align-items: center;
        justify-content: flex-end;

        gap: 5px;
    }

    .action-btn {
        width: 31px;
        height: 31px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border-radius: 7px;

        background: white;

        text-decoration: none;

        cursor: pointer;

        font-size: 11px;

        transition: .2s;
    }

    .action-view {
        color: var(--blue);
        border: 1px solid #7dd3fc;
    }

    .action-view:hover {
        background: var(--blue);
        color: white;
    }

    .action-edit {
        color: var(--yellow);
        border: 1px solid #facc15;
    }

    .action-edit:hover {
        background: var(--yellow);
        color: white;
    }

    .action-delete {
        color: var(--red);
        border: 1px solid #fca5a5;
    }

    .action-delete:hover {
        background: var(--red);
        color: white;
    }

    /* =========================
       EMPTY
    ========================= */

    .empty-data {
        padding: 45px 20px !important;

        text-align: center;

        color: #94a3b8 !important;
    }

    .empty-data i {
        display: block;

        margin-bottom: 10px;

        font-size: 32px;

        opacity: .35;
    }

    /* =========================
       FOOTER
    ========================= */

    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;

        margin-top: 20px;
    }

    .data-info {
        color: #8193a5;

        font-size: 10px;
    }

    /* =========================
       PAGINATION
    ========================= */

    .pagination-wrapper {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pagination-wrapper .pagination {
        display: flex;
        align-items: center;
        gap: 5px;

        margin: 0;
        padding: 0;

        list-style: none;
    }

    .pagination-wrapper .page-item {
        list-style: none;
    }

    .pagination-wrapper .page-link {
        width: 35px;
        height: 35px;

        display: flex;
        align-items: center;
        justify-content: center;

        border: 1px solid #dbe4ea;

        border-radius: 8px;

        background: white;

        color: #64748b;

        text-decoration: none;

        font-size: 10px;
    }

    .pagination-wrapper .page-item.active .page-link {
        background: var(--green-dark);
        color: white;

        border-color: var(--green-dark);
    }

    .pagination-wrapper .page-item.disabled .page-link {
        opacity: .5;
        pointer-events: none;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media(max-width: 768px) {

        .sales-container {
            padding: 18px 14px;
        }

        .sales-header {
            padding: 22px;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-title h2 {
            font-size: 21px;
        }

        .sales-card {
            padding: 16px;
        }

        .table-footer {
            flex-direction: column;
            align-items: flex-start;

            gap: 15px;
        }

        .search-form {
            max-width: 100%;
        }
    }
</style>


<div class="sales-container">

    
    <div class="sales-header">

        <div class="header-content">

            <div class="header-left">

                <div class="header-icon">
                    <i class="fas fa-cart-shopping"></i>
                </div>

                <div class="header-title">

                    <h2>
                        Halaman Penjualan
                    </h2>

                    <p>
                        Pantau seluruh riwayat transaksi, metode pembayaran,
                        dan status penjualan
                    </p>

                </div>

            </div>


            <a href="<?php echo e(route('penjualan.create')); ?>"
               class="btn-create">

                <i class="fas fa-plus-circle"></i>

                Transaksi Baru

            </a>

        </div>

    </div>


    
    <div class="sales-card">

        
        <div class="search-area">

            <form action="<?php echo e(route('penjualan.index')); ?>"
                  method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="search"
                    class="search-input"
                    value="<?php echo e(request('search')); ?>"
                    placeholder="Cari nomor transaksi, kasir, atau metode..."
                >

                <button type="submit"
                        class="search-button">

                    <i class="fas fa-search"></i>

                    Cari

                </button>

            </form>

        </div>


        
        <div class="table-wrapper">

            <table class="sales-table">

                <thead>

                    <tr>

                        <th width="5%">
                            #
                        </th>

                        <th>
                            Tanggal Transaksi
                        </th>

                        <th>
                            Kasir
                        </th>

                        <th>
                            Total Pembayaran
                        </th>

                        <th>
                            Metode Pembayaran
                        </th>

                        <th>
                            Status
                        </th>

                        <th width="14%">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $penjualans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $penjualan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>

                            
                            <td class="number">

                                <?php if(method_exists($penjualans, 'firstItem')): ?>

                                    <?php echo e($penjualans->firstItem() + $index); ?>


                                <?php else: ?>

                                    <?php echo e($index + 1); ?>


                                <?php endif; ?>

                            </td>


                            
                            <td>

                                <div class="date-wrapper">

                                    <i class="far fa-calendar"></i>

                                    <?php echo e($penjualan->created_at
                                        ? \Carbon\Carbon::parse($penjualan->created_at)->format('d-m-Y H:i:s')
                                        : '-'); ?>


                                </div>

                            </td>


                            
                            <td>

                                <span class="cashier">

                                    <?php echo e(optional($penjualan->user)->name
                                        ?? $penjualan->kasir
                                        ?? '-'); ?>


                                </span>

                            </td>


                            
                            <td class="payment-total">

                                Rp
                                <?php echo e(number_format(
                                    $penjualan->total_pembayaran ?? 0,
                                    0,
                                    ',',
                                    '.'
                                )); ?>


                            </td>


                            
                            <td>

                                <span class="payment-method">

                                    <?php echo e(strtoupper(
                                        $penjualan->metode_pembayaran ?? '-'
                                    )); ?>


                                </span>

                            </td>


                            
                            <td>

                                <?php
                                    $status = strtoupper(
                                        $penjualan->status ?? '-'
                                    );
                                ?>


                                <?php if($status === 'COMPLETED'): ?>

                                    <span class="status-badge status-completed">
                                        COMPLETED
                                    </span>

                                <?php elseif($status === 'OPEN'): ?>

                                    <span class="status-badge status-open">
                                        OPEN
                                    </span>

                                <?php else: ?>

                                    <span class="status-badge status-other">
                                        <?php echo e($status); ?>

                                    </span>

                                <?php endif; ?>

                            </td>


                            
                            <td>

                                <div class="action-wrapper">

                                    
                                    <a
                                        href="<?php echo e(route(
                                            'penjualan.show',
                                            $penjualan->id
                                        )); ?>"
                                        class="action-btn action-view"
                                        title="Detail"
                                    >

                                        <i class="fas fa-eye"></i>

                                    </a>


                                    
                                    <a
                                        href="<?php echo e(route(
                                            'penjualan.edit',
                                            $penjualan->id
                                        )); ?>"
                                        class="action-btn action-edit"
                                        title="Edit"
                                    >

                                        <i class="fas fa-pen"></i>

                                    </a>


                                    
                                    <form
                                        id="delete-form-<?php echo e($penjualan->id); ?>"
                                        action="<?php echo e(route(
                                            'penjualan.destroy',
                                            $penjualan->id
                                        )); ?>"
                                        method="POST"
                                        style="display:inline;"
                                    >

                                        <?php echo csrf_field(); ?>

                                        <?php echo method_field('DELETE'); ?>

                                        <button
                                            type="button"
                                            class="action-btn action-delete"
                                            onclick="confirmDelete(<?php echo e($penjualan->id); ?>)"
                                            title="Hapus"
                                        >

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>


                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>

                            <td colspan="7"
                                class="empty-data">

                                <i class="fas fa-receipt"></i>

                                Belum ada riwayat transaksi penjualan.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        
        <?php if(method_exists($penjualans, 'links')): ?>

            <div class="table-footer">

                <div class="data-info">

                    <?php if($penjualans->total() > 0): ?>

                        Menampilkan
                        <?php echo e($penjualans->firstItem()); ?>

                        -
                        <?php echo e($penjualans->lastItem()); ?>

                        dari
                        <?php echo e($penjualans->total()); ?>

                        data

                    <?php else: ?>

                        Menampilkan 0 data

                    <?php endif; ?>

                </div>


                <div class="pagination-wrapper">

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

            text: 'Data transaksi penjualan ini akan dihapus!',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#ef4444',

            cancelButtonColor: '#64748b',

            confirmButtonText: 'Ya, Hapus!',

            cancelButtonText: 'Batal',

            reverseButtons: true

        }).then((result) => {

            if (result.isConfirmed) {

                const form =
                    document.getElementById(
                        'delete-form-' + id
                    );

                if (form) {

                    form.submit();

                }

            }

        });

    }


    /* SUCCESS */

    <?php if(session('success')): ?>

        Swal.fire({

            icon: 'success',

            title: 'Berhasil!',

            text: <?php echo json_encode(session('success'), 15, 512) ?>,

            timer: 2000,

            showConfirmButton: false

        });

    <?php endif; ?>


    /* ERROR */

    <?php if(session('error')): ?>

        Swal.fire({

            icon: 'error',

            title: 'Gagal!',

            text: <?php echo json_encode(session('error'), 15, 512) ?>,

            confirmButtonColor: '#059669',

            confirmButtonText: 'Mengerti'

        });

    <?php endif; ?>

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS_NEW\resources\views/penjualan/index.blade.php ENDPATH**/ ?>