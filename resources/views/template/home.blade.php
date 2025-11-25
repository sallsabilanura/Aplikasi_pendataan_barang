<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" target="_blank">
            <img src="img/images.jpeg" class="navbar-brand-img h-100" alt="img/images.jpeg">
            <span class="ms-1 font-weight-bold">GLOBALINDO</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link active" href="home">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-home text-dark text-sm opacity-10"></i> <!-- Ikon rumah untuk halaman utama -->
                    </div>
                    <span class="nav-link-text ms-1">Halaman Utama</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/suppliers">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-store text-dark text-sm opacity-10"></i> <!-- Ikon toko untuk supplier -->
                    </div>
                    <span class="nav-link-text ms-1">Suppliers</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/cabangs">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-building text-dark text-sm opacity-10"></i> <!-- Ikon gedung untuk cabang -->
                    </div>
                    <span class="nav-link-text ms-1">Cabang</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/barang_masuks">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-box text-dark text-sm opacity-10"></i> <!-- Ikon kotak untuk barang masuk -->
                    </div>
                    <span class="nav-link-text ms-1">Barang Masuk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/products">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-cube text-dark text-sm opacity-10"></i> <!-- Ikon kubus untuk produk -->
                    </div>
                    <span class="nav-link-text ms-1">Produk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/barang_keluars">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-truck text-dark text-sm opacity-10"></i> <!-- Ikon truk untuk barang keluar -->
                    </div>
                    <span class="nav-link-text ms-1">Barang Keluar</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-sign-out-alt text-dark text-sm opacity-10"></i> <!-- Ikon logout -->
                    </div>
                    <span class="nav-link-text ms-1">Logout</span>
                </a>
            </li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <li class="nav-item">
                <a class="nav-link" href="">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-user-plus text-dark text-sm opacity-10"></i> <!-- Ikon pengguna untuk sign up -->
                    </div>
                    <span class="nav-link-text ms-1">Sign Up</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
