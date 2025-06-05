<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ env('APP_NAME') }} - Desa Tambunan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Desa Tambunan, Wisata, Budaya, UMKM">
    <meta name="description" content="Website resmi Desa Tambunan">

    <!-- Favicon -->
    <link rel="icon" href="/assets/img/favicon.ico" type="image/x-icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Libraries -->
    <link href="/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="/assets/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Styles -->
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

  <!-- Spinner -->
  <div id="spinner" class="show w-100 vh-100 bg-white position-fixed top-0 start-0 d-flex align-items-center justify-content-center z-3">
    <div class="spinner-grow text-primary" role="status"></div>
  </div>

  <!-- Top Bar -->
  <div class="topbar bg-primary text-white py-2">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <div class="d-none d-md-flex gap-3">
          <span><i class="bi bi-envelope me-2"></i>desatambunan@gmail.com</span>
          <span><i class="bi bi-phone me-2"></i>+62 123 4567 8910</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top py-2">
  <div class="container">
    <!-- Brand with better spacing and hover effect -->
    <a class="navbar-brand p-0" href="{{ route('home') }}">
      <h1 class="text-primary m-0 d-flex align-items-center" style="font-size: 1.8rem; transition: all 0.3s ease;">
        <i class="bi bi-house-heart-fill me-2"></i>Desa <span class="fw-bold">Tambunan</span>
      </h1>
    </a>
    
    <!-- Toggler with better styling -->
    <button class="navbar-toggler border-0 px-2 py-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <!-- Nav items with better spacing and hover effects -->
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link px-3 py-2 rounded-3 {{ Route::is('home') ? 'active fw-semibold text-primary' : 'text-dark' }}" href="{{ route('home') }}" style="transition: all 0.2s ease;">
            <i class="bi bi-house-door me-1"></i>Beranda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 py-2 rounded-3 {{ Route::is('berita') ? 'active fw-semibold text-primary' : 'text-dark' }}" href="{{ route('berita') }}" style="transition: all 0.2s ease;">
            <i class="bi bi-newspaper me-1"></i>Berita
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link px-3 py-2 rounded-3 dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="transition: all 0.2s ease;">
            <i class="bi bi-shop me-1"></i>Lokal
          </a>
          <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm py-2" style="min-width: 200px;">
            <li><a class="dropdown-item py-2 px-3 rounded-2" href="{{ route('umkm') }}"><i class="bi bi-basket me-2"></i>UMKM</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item py-2 px-3 rounded-2" href="{{ route('fasilitas') }}"><i class="bi bi-geo-fill me-2"></i>Fasilitas</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 py-2 rounded-3 {{ Route::is('wisata') ? 'active fw-semibold text-primary' : 'text-dark' }}" href="{{ route('wisata') }}" style="transition: all 0.2s ease;">
            <i class="bi bi-signpost-split me-1"></i>Wisata & Budaya
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 py-2 rounded-3 {{ Route::is('galeri') ? 'active fw-semibold text-primary' : 'text-dark' }}" href="{{ route('galeri') }}" style="transition: all 0.2s ease;">
            <i class="bi bi-images me-1"></i>Galeri
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 py-2 rounded-3 {{ Route::is('forum') ? 'active fw-semibold text-primary' : 'text-dark' }}" href="{{ route('forum') }}" style="transition: all 0.2s ease;">
            <i class="bi bi-chat-square-text me-1"></i>Forum
          </a>
        </li>
      </ul>
      
      <!-- Auth section with better buttons -->
      <div class="d-flex align-items-center ms-lg-3">
        @auth
        <div class="dropdown">
          <button class="btn btn-outline-primary dropdown-toggle px-3 d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 40px;">
            <i class="bi bi-person-circle me-2"></i>
            <span class="d-none d-lg-inline">{{ auth()->user()->username }}</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm py-2">
            @if(auth()->user()->isAdmin())
            <li><a class="dropdown-item py-2 px-3 rounded-2" href="{{ route('profile') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            @endif
            <li><a class="dropdown-item py-2 px-3 rounded-2" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
            <li>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item py-2 px-3 rounded-2 w-100 text-start"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
              </form>
            </li>
          </ul>
        </div>
        @endauth
        
        @guest
        <div class="d-flex gap-2">
          <a href="{{ route('login') }}" class="btn btn-outline-primary px-3 d-flex align-items-center" style="height: 40px;">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            <span class="d-none d-lg-inline">Login</span>
          </a>
          <a href="{{ route('register') }}" class="btn btn-primary px-3 d-flex align-items-center" style="height: 40px;">
            <i class="bi bi-person-plus me-2"></i>
            <span class="d-none d-lg-inline">Register</span>
          </a>
        </div>
        @endguest
      </div>
    </div>
  </div>
</nav>

  <!-- Main Content -->
  <main class="flex-grow-1">
    {{ $slot }}
  </main>

  <!-- Footer -->
  <footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4">
          <h5 class="text-uppercase mb-4">Desa Tambunan</h5>
          <p>Desa Tambunan adalah sebuah desa yang kaya akan budaya dan keindahan alam. Mari jelajahi keunikan desa kami.</p>
          <div class="social-icons mt-3">
            <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-white me-3"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        
        <div class="col-lg-2 col-md-6 mb-4">
          <h5 class="text-uppercase mb-4">Tautan Cepat</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="{{ route('home') }}" class="text-white">Beranda</a></li>
            <li class="mb-2"><a href="{{ route('berita') }}" class="text-white">Berita</a></li>
            <li class="mb-2"><a href="{{ route('umkm') }}" class="text-white">UMKM</a></li>
            <li class="mb-2"><a href="{{ route('wisata') }}" class="text-white">Wisata</a></li>
          </ul>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
          <h5 class="text-uppercase mb-4">Kontak Kami</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Jl. Desa Tambunan, Kec. Tambunan</li>
            <li class="mb-2"><i class="bi bi-envelope me-2"></i> desatambunan@example.com</li>
            <li class="mb-2"><i class="bi bi-phone me-2"></i> +62 123 4567 8910</li>
          </ul>
        </div>
      
      <hr class="my-4">
      
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
          <p class="mb-0">&copy; {{ date('Y') }} Desa Tambunan. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <p class="mb-0"> Kelompok 13</p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Back to Top -->
  <a href="#" class="btn btn-primary btn-lg rounded-circle back-to-top shadow">
    <i class="bi bi-arrow-up"></i>
  </a>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/lib/easing/easing.min.js"></script>
  <script src="/assets/lib/waypoints/waypoints.min.js"></script>
  <script src="/assets/lib/counterup/counterup.min.js"></script>
  <script src="/assets/lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="/assets/lib/lightbox/js/lightbox.min.js"></script>
  <script src="/assets/js/main.js"></script>

</body>
</html>