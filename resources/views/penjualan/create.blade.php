@extends('layouts.app')

@section('title', 'Tambah Penjualan')

@section('content')
@include('layouts.navbar')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary-green: #10b981 !important;
        --dark-green: #059669 !important;
        --light-green: #ecfdf5 !important;
        --bg-light: #f8fafc !important;
        --border-color: #e2e8f0 !important;
        --text-main: #1e293b !important;
        --text-muted: #64748b !important;
    }

    body {
        background-color: var(--bg-light);
        color: var(--text-main);
    }

    /* Banner Header Hijau Khas Index Penjualan */
    .header-banner {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 16px;
        color: white;
        padding: 24px 30px;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
    }

    .btn-banner-action {
        background: rgba(255, 255, 255, 0.2);
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(5px);
        transition: all 0.2s ease;
    }

    .btn-banner-action:hover {
        background: white;
        color: #059669 !important;
    }

    /* POS Card Container */
    .pos-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        padding: 24px;
        height: 100%;
    }

    /* Scroll Area & Custom Scrollbar */
    .product-scroll-area {
        max-height: 480px;
        overflow-y: auto;
        padding-right: 6px;
    }

    .product-scroll-area::-webkit-scrollbar {
        width: 6px;
    }

    .product-scroll-area::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 10px;
    }

    /* Item Produk */
    .product-item {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 12px 16px;
        transition: all 0.2s ease-in-out;
        background: #fff;
    }

    .product-item:hover {
        border-color: var(--primary-green) !important;
        background-color: var(--light-green) !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }

    /* Input Focus State */
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-green) !important;
        box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.2) !important;
    }

    /* Button Tambah ke Keranjang */
    .btn-add-cart,
    .btn-add,
    button.btn-add {
        background-color: #10b981 !important;
        background: #10b981 !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        border: none !important;
        padding: 6px 14px !important;
        transition: all 0.2s ease !important;
    }

    .btn-add-cart:hover,
    .btn-add:hover {
        background-color: #059669 !important;
        background: #059669 !important;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    /* Cart Table Styling */
    .table-cart th {
        font-size: 0.8rem;
        text-transform: uppercase;
        color: var(--text-muted);
        border-bottom: 2px solid var(--border-color);
        padding: 12px 8px;
    }

    .table-cart td {
        padding: 12px 8px;
        vertical-align: middle;
    }

    /* Empty Cart State */
    .empty-cart-box {
        text-align: center;
        padding: 50px 10px;
        color: var(--text-muted);
    }

    .empty-cart-icon {
        font-size: 3.5rem;
        color: #a7f3d0 !important;
        margin-bottom: 12px;
    }

    /* Summary Panel */
    .cart-summary {
        background: var(--light-green) !important;
        border: 1px solid #a7f3d0 !important;
        border-radius: 12px;
        padding: 18px;
        margin-top: 15px;
    }

    /* Button Checkout */
    .btn-checkout {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
        color: white !important;
        border: none !important;
        border-radius: 10px;
        padding: 12px;
        font-weight: 600;
        width: 100%;
        font-size: 1rem;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        transition: all 0.2s ease;
    }

    .btn-checkout:hover {
        color: white !important;
        opacity: 0.95;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
    }

    .btn-cancel {
        border-radius: 10px;
        padding: 10px;
        font-weight: 600;
        width: 100%;
    }
</style>

<div class="container py-4">
    {{-- Pesan Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Banner Header --}}
    <div class="header-banner d-flex align-items-center justify-content-between">
        <div>
            <h3 class="fw-bold mb-1"><i class="fas fa-shopping-cart me-2"></i>Tambah Penjualan</h3>
            <p class="mb-0 opacity-90 small">Pilih produk dan selesaikan transaksi kasir</p>
        </div>
        <a href="{{ route('penjualan.index') }}" class="btn btn-banner-action rounded-3 px-3 py-2 fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="pos-card d-flex flex-column">
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-success"><i class="fas fa-search"></i></span>
                        <input type="text" id="searchProduct" class="form-control border-start-0" placeholder="Cari nama produk...">
                    </div>
                </div>

                <div class="product-scroll-area flex-grow-1">
                    <div class="d-flex flex-column gap-2" id="productList">
                        @forelse($produks ?? [] as $produk)
                        @php
                            $hargaProduk = $produk->harga_jual ?? $produk->harga ?? 0;
                            $stokProduk = $produk->stok ?? 0;
                        @endphp
                        <div class="product-item d-flex align-items-center justify-content-between" data-name="{{ strtolower($produk->nama) }}">
                            <div>
                                <h6 class="fw-bold text-dark mb-1">{{ $produk->nama }}</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge text-success bg-success bg-opacity-10 fw-semibold px-2 py-1 rounded-2">
                                        Rp {{ number_format($hargaProduk, 0, ',', '.') }}
                                    </span>
                                    <span class="badge {{ $stokProduk > 0 ? 'bg-secondary text-dark bg-opacity-10' : 'bg-danger text-white' }}">
                                        Stok: {{ $stokProduk }}
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <input type="number" class="form-control form-control-sm text-center qty-input" value="1" min="1" max="{{ $stokProduk }}" style="width: 65px;" {{ $stokProduk <= 0 ? 'disabled' : '' }}>
                                <button type="button" class="btn btn-add-cart btn-sm btn-add" 
                                    data-id="{{ $produk->id }}" 
                                    data-nama="{{ $produk->nama }}" 
                                    data-harga="{{ $hargaProduk }}"
                                    data-stok="{{ $stokProduk }}"
                                    {{ $stokProduk <= 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-box-open fs-2 mb-2 d-block opacity-50 text-success"></i>
                            Tidak ada produk yang tersedia.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="pos-card d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-bold mb-3"><i class="fas fa-shopping-basket me-2 text-success"></i>Keranjang</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-cart">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th width="20%">Qty</th>
                                    <th>Subtotal</th>
                                    <th width="8%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cartTableBody">
                                <tr id="emptyCartRow">
                                    <td colspan="5">
                                        <div class="empty-cart-box">
                                            <i class="fas fa-shopping-cart empty-cart-icon"></i>
                                            <h6 class="fw-semibold text-secondary mb-1">Keranjang Masih Kosong</h6>
                                            <p class="small text-muted mb-0">Klik tombol (+) pada produk untuk menambahkan ke keranjang.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <div class="cart-summary mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-success">Total Pembayaran:</span>
                            <h3 class="fw-bold text-success mb-0" id="totalDisplay">Rp 0</h3>
                        </div>
                    </div>

                    <form id="checkoutForm" action="{{ route('penjualan.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="cart_data" id="cartDataInput">

                        <div class="mb-3">
                            <select name="metode_pembayaran" id="metodePembayaran" class="form-select form-select-lg fs-6">
                                <option value="" selected disabled>Pilih Metode Pembayaran</option>
                                <option value="CASH">CASH</option>
                                <option value="QRIS">QRIS</option>
                                <option value="TRANSFER">TRANSFER</option>
                            </select>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <button type="submit" class="btn btn-checkout">
                                <i class="fas fa-check-circle me-1"></i> Selesaikan Transaksi
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-cancel" id="btnClearCart">
                                Batalkan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DISPLAY QRIS --}}
<div class="modal fade" id="qrisModal" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-3" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-success" id="qrisModalLabel">
                    <i class="fas fa-qrcode me-2"></i>Pembayaran QRIS
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-2">Scan QR Code di bawah menggunakan aplikasi E-Wallet / Bank Anda</p>
                
                <div class="alert alert-success py-2 mb-3">
                    <span class="small text-muted d-block">Total Tagihan:</span>
                    <strong class="fs-4" id="qrisTotalAmount">Rp 0</strong>
                </div>

                <div class="d-flex justify-content-center my-3">
                    <div class="p-3 bg-white rounded-3 border shadow-sm">
                        <img id="qrisImage" src="" alt="QRIS Code" class="img-fluid" style="max-width: 220px;">
                    </div>
                </div>

                <p class="small text-muted mb-0"><i class="fas fa-info-circle me-1"></i>Tekan konfirmasi setelah pembayaran berhasil.</p>
            </div>
            <div class="modal-footer border-0 pt-0 d-flex gap-2">
                <button type="button" class="btn btn-light w-50 fw-semibold" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success w-50 fw-semibold" id="btnConfirmQris">
                    <i class="fas fa-check me-1"></i>Konfirmasi Lunas
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let cart = [];
    let currentTotal = 0;
    let isQrisConfirmed = false;

    // Filter Pencarian Produk
    document.getElementById('searchProduct').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(item => {
            const name = item.getAttribute('data-name');
            item.style.display = name.includes(query) ? 'flex' : 'none';
        });
    });

    // Tambah Produk ke Keranjang dengan Validasi Stok
    document.querySelectorAll('.btn-add').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            const harga = parseFloat(this.dataset.harga) || 0;
            const stok = parseInt(this.dataset.stok) || 0;
            
            const qtyInput = this.previousElementSibling;
            const qty = parseInt(qtyInput.value) || 1;

            if (stok <= 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Stok Habis!',
                    text: `Produk "${nama}" sedang tidak memiliki stok.`,
                    confirmButtonColor: '#10b981'
                });
                return;
            }

            const existingIndex = cart.findIndex(item => item.id == id);
            let currentQtyInCart = existingIndex > -1 ? cart[existingIndex].qty : 0;
            let targetQty = currentQtyInCart + qty;

            // Validasi Stok Maksimal
            if (targetQty > stok) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Tidak Cukup!',
                    text: `Stok "${nama}" tersisa ${stok}. Kamu sudah menambahkan ${currentQtyInCart} di keranjang.`,
                    confirmButtonColor: '#10b981'
                });
                return;
            }

            if (existingIndex > -1) {
                cart[existingIndex].qty = targetQty;
            } else {
                cart.push({ id, nama, harga, qty, stok });
            }

            qtyInput.value = 1;
            renderCart();
        });
    });

    // Render Tabel Keranjang
    function renderCart() {
        const tbody = document.getElementById('cartTableBody');
        tbody.innerHTML = '';

        if (cart.length === 0) {
            tbody.innerHTML = `
                <tr id="emptyCartRow">
                    <td colspan="5">
                        <div class="empty-cart-box">
                            <i class="fas fa-shopping-cart empty-cart-icon"></i>
                            <h6 class="fw-semibold text-secondary mb-1">Keranjang Masih Kosong</h6>
                            <p class="small text-muted mb-0">Klik tombol (+) pada produk untuk menambahkan ke keranjang.</p>
                        </div>
                    </td>
                </tr>
            `;
            currentTotal = 0;
            document.getElementById('totalDisplay').innerText = 'Rp 0';
            document.getElementById('cartDataInput').value = '';
            return;
        }

        let total = 0;
        cart.forEach((item, index) => {
            const hargaVal = parseFloat(item.harga) || 0;
            const qtyVal = parseInt(item.qty) || 1;
            const subtotal = hargaVal * qtyVal;
            total += subtotal;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="fw-semibold text-dark">${item.nama}</td>
                <td>Rp ${hargaVal.toLocaleString('id-ID')}</td>
                <td>
                    <input type="number" min="1" max="${item.stok}" value="${qtyVal}" class="form-control form-control-sm text-center" onchange="updateQty(${index}, this.value)">
                </td>
                <td class="fw-bold text-success">Rp ${subtotal.toLocaleString('id-ID')}</td>
                <td>
                    <button type="button" class="btn btn-link text-danger p-0" onclick="removeItem(${index})">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });

        currentTotal = total;
        document.getElementById('totalDisplay').innerText = `Rp ${total.toLocaleString('id-ID')}`;
        document.getElementById('cartDataInput').value = JSON.stringify(cart);
    }

    // Update Qty di Keranjang dengan Pengecekan Stok
    function updateQty(index, newQty) {
        let qty = parseInt(newQty);
        const item = cart[index];

        if (isNaN(qty) || qty <= 0) {
            qty = 1;
        }

        if (qty > item.stok) {
            Swal.fire({
                icon: 'warning',
                title: 'Melebihi Stok!',
                text: `Stok maksimal untuk "${item.nama}" adalah ${item.stok}.`,
                confirmButtonColor: '#10b981'
            });
            cart[index].qty = item.stok;
        } else {
            cart[index].qty = qty;
        }
        
        renderCart();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    document.getElementById('btnClearCart').addEventListener('click', function() {
        cart = [];
        renderCart();
    });

    // Validasi & Intersepsi Submit Form (Logic QRIS)
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const paymentMethod = document.getElementById('metodePembayaran').value;

        if (cart.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Keranjang Masih Kosong',
                text: 'Silakan tambahkan produk ke keranjang terlebih dahulu.',
                confirmButtonColor: '#10b981'
            });
            return;
        }

        if (!paymentMethod) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Metode Pembayaran Belum Dipilih',
                text: 'Silakan pilih metode pembayaran sebelum menyelesaikan transaksi.',
                confirmButtonColor: '#10b981'
            });
            return;
        }

        // Tampilkan Modal QRIS jika memilih QRIS dan belum dikonfirmasi
        if (paymentMethod === 'QRIS' && !isQrisConfirmed) {
            e.preventDefault();

            // Set Jumlah Total di Modal
            document.getElementById('qrisTotalAmount').innerText = `Rp ${currentTotal.toLocaleString('id-ID')}`;

            // Generate Barcode Dinamis via QRServer API
            const qrPayload = `POS-PAYMENT-TOTAL-${currentTotal}`;
            document.getElementById('qrisImage').src = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(qrPayload)}`;

            // Tampilkan Modal Bootstrap
            const qrisModal = new bootstrap.Modal(document.getElementById('qrisModal'));
            qrisModal.show();
        }
    });

    // Tombol Konfirmasi pada Modal QRIS
    document.getElementById('btnConfirmQris').addEventListener('click', function() {
        isQrisConfirmed = true;
        const modalElement = document.getElementById('qrisModal');
        const modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (modalInstance) {
            modalInstance.hide();
        }

        // Submit form setelah konfirmasi
        document.getElementById('checkoutForm').submit();
    });
</script>
@endsection