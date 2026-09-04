<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4"
    style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">

    <div class="container">

        {{-- LOGO --}}
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center"
            href="{{ route('dashboard') }}">
            <i class="fas fa-cash-register me-2"></i>
            POS
        </a>


        {{-- MOBILE TOGGLE --}}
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


                {{-- DASHBOARD --}}
                <li class="nav-item">

                    <a
                        class="nav-link px-3 {{ Request::is('dashboard*') ? 'active fw-bold' : '' }}"
                        href="{{ route('dashboard') }}">

                        <i class="fas fa-chart-line me-1"></i>
                        Dashboard

                    </a>

                </li>


                {{-- USERS --}}
                <li class="nav-item">

                    <a
                        class="nav-link px-3 {{ Request::is('admin/users*') || Request::is('users*') ? 'active fw-bold' : '' }}"
                        href="{{ route('admin.users.index') }}">

                        <i class="fas fa-users me-1"></i>
                        Users

                    </a>

                </li>


                {{-- JENIS PRODUK --}}
                @can('viewAny', App\Models\JenisProduk::class)

                <li class="nav-item">

                    <a
                        class="nav-link px-3 {{ Request::is('admin/jenis_produk*') ? 'active fw-bold' : '' }}"
                        href="{{ route('admin.jenis_produk.index') }}">

                        <i class="fas fa-tags me-1"></i>
                        Jenis Produk

                    </a>

                </li>

                @endcan


                {{-- PRODUK --}}
                <li class="nav-item">

                    <a
                        class="nav-link px-3 {{ Request::is('produk*') ? 'active fw-bold' : '' }}"
                        href="{{ route('produk.index') }}">

                        <i class="fas fa-box me-1"></i>
                        Produk

                    </a>

                </li>


                {{-- PENJUALAN --}}
                <li class="nav-item">

                    <a
                        class="nav-link px-3 {{ Request::is('penjualan*') ? 'active fw-bold' : '' }}"
                        href="{{ route('penjualan.index') }}">

                        <i class="fas fa-shopping-cart me-1"></i>
                        Penjualan

                    </a>

                </li>


                {{-- TENTANG APLIKASI --}}
                <li class="nav-item">

                    <a
                        class="nav-link px-3 {{ Request::is('tentang*') ? 'active fw-bold' : '' }}"
                        href="{{ route('tentang') }}">

                        <i class="fas fa-info-circle me-1"></i>
                        Tentang Aplikasi

                    </a>

                </li>


                {{-- PROFILE --}}
                <li class="nav-item">

                    <a
                        class="nav-link px-3 {{ Request::is('profile*') ? 'active fw-bold' : '' }}"
                        href="{{ route('profile') }}">

                        <i class="fas fa-user-circle me-1"></i>
                        Profile

                    </a>

                </li>

            </ul>


            {{-- LOGOUT --}}
            <form
                action="{{ route('logout') }}"
                method="POST"
                class="d-flex align-items-center">

                @csrf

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
