
<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0"  target="_blank">
        <img src="../assets/images.JPEG" class="navbar-brand-img h-100" alt="main_logo">
        <span class="ms-1 font-weight-bold">GLOBALINDO</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Halaman Utama</span>
          </a>
        </li>
        
    
    <li class="nav-item">
      <a class="nav-link" href="/product_cabang">
        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
          <i class="ni ni-basket text-danger text-sm opacity-10"></i> <!-- Ikon keranjang untuk produk -->
        </div>
        <span class="nav-link-text ms-1">Produk</span>
      </a>
    </li>
        
    
    <li class="nav-item mt-3">
      <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
    </li>
    

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
{{ csrf_field () }}
</form>

    <li class="nav-item">
      <a class="nav-link" href="">
        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
          <i class="ni ni-circle-08 text-info text-sm opacity-10"></i> <!-- Ikon pengguna untuk sign up -->
        </div>
        <span class="nav-link-text ms-1">Sign Up</span>
      </a>
    </li>
  </ul>
</div>
  </aside>