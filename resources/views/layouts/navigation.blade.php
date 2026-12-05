
<nav>

    <div class="container-fluid px-3 px-md-4">

        <!-- Navbar Header -->
        <div class="d-flex justify-content-between align-items-center"
             style="min-height: 65px;">

            <!-- Logo -->
            <a href="{{ route('dashboard') }}"
               class="text-decoration-none fw-bold fs-4 text-primary">
                Salesly<span class="text-dark">.</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="d-none d-lg-flex align-items-center gap-2">

                <a href="{{ route('dashboard') }}"
                   class="nav-salesly {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('products.index') }}"
                   class="nav-salesly {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    Produk
                </a>

                <a href="{{ route('pos.index') }}"
                   class="nav-salesly {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                    Kasir
                </a>

                <a href="{{ route('reports.index') }}"
                   class="nav-salesly {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    Laporan
                </a>

            </div>

            <!-- Desktop User -->
            <div class="d-none d-lg-flex align-items-center gap-3">

                <span class="text-secondary small">
                    {{ Auth::user()->name }}
                </span>

                <a href="{{ route('profile.edit') }}"
                   class="btn btn-outline-primary btn-sm">
                    Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="btn btn-danger btn-sm">
                        Keluar
                    </button>
                </form>

            </div>

            <!-- Mobile Toggle -->
            
<!-- Mobile Hamburger -->
<button
    class="btn btn-outline-primary d-lg-none"
    type="button"
    data-bs-toggle="collapse"
    data-bs-target="#saleslyMobileMenu"
    aria-expanded="false"
    aria-controls="saleslyMobileMenu"
    aria-label="Buka menu navigasi">

    <i class="bi bi-list fs-4"></i>

</button>


        </div>

        <!-- Mobile Navigation -->

<!-- Mobile Navigation -->
<div class="collapse d-lg-none"
     id="saleslyMobileMenu">

    <div class="d-flex flex-column gap-1 py-3">

        <a href="{{ route('dashboard') }}" class="mobile-link">
            Dashboard
        </a>

        <a href="{{ route('products.index') }}" class="mobile-link">
            Produk
        </a>

        <a href="{{ route('pos.index') }}" class="mobile-link">
            Kasir
        </a>

        <a href="{{ route('reports.index') }}" class="mobile-link">
            Laporan
        </a>

        <hr>

        <div class="px-3 py-2">
            <div class="fw-semibold">
                {{ Auth::user()->name }}
            </div>
            <small class="text-muted">
                {{ Auth::user()->email }}
            </small>
        </div>

        <a href="{{ route('profile.edit') }}" class="mobile-link">
            <i class="bi bi-person me-2"></i>
            Profil Saya
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="mobile-link logout-link w-100">
                <i class="bi bi-box-arrow-right me-2"></i>
                Keluar
            </button>
        </form>

    </div>
</div>


    </div>
</nav>

<style>
    [x-cloak] {
        display: none !important;
    }

    .nav-salesly {
        color: #64748b;
        text-decoration: none;
        font-weight: 500;
        padding: 10px 12px;
        border-radius: 8px;
        transition: .2s;
    }

    .nav-salesly:hover,
    .nav-salesly.active {
        color: #2563eb;
        background: #eff6ff;
    }

    .mobile-menu {
        position: relative;
        width: 100%;
        background: #fff;
        z-index: 1060;
        border-top: 1px solid #e5e7eb;
    }

    .mobile-link {
        display: block;
        width: 100%;
        padding: 13px 15px;
        color: #334155;
        text-decoration: none;
        border: none;
        border-radius: 8px;
        background: transparent;
        font-size: 15px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        position: relative;
        z-index: 1061;
        touch-action: manipulation;
    }

    .mobile-link:hover,
    .mobile-link.active {
        background: #eff6ff;
        color: #2563eb;
    }

    .logout-link {
        color: #dc3545;
    }

    .logout-link:hover {
        background: #fff1f2;
        color: #dc3545;
    }

    @media (max-width: 991.98px) {
        .mobile-menu {
            padding-bottom: 8px;
        }

        .mobile-link {
            min-height: 46px;
        }
    }
</style>
