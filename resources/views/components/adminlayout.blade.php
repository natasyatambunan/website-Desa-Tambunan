<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ env('APP_NAME') }} - Admin</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="/adminassets/plugins/fontawesome-free/css/all.min.css">
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="/adminassets/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <div class="spinner-border text-primary" role="status">
      <span class="sr-only">Loading...</span>
    </div>
  </div>

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('profile') }}" class="brand-link text-center pb-3">
      <span class="brand-text font-weight-light">Admin Panel</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-2 pb-3 mb-2 d-flex border-bottom">
        <div class="info">
          <a href="{{ route('profile') }}" class="d-block">{{ auth()->user()->username }}</a>
          <small class="text-white-50">Administrator</small>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-header">NAVIGASI UTAMA</li>
          
          <li class="nav-item">
            <a href="{{ route('profile') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->is('profile*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user"></i>
              <p>Profil</p>
            </a>
          </li>
          
          <li class="nav-item mt-2">
            <a href="{{ route('home') }}" class="nav-link">
              <i class="nav-icon fas fa-external-link-alt"></i>
              <p>Frontend Situs Web</p>
            </a>
          </li>
          
          <li class="nav-item mt-2">
            <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper p-3">
    {{ $slot }}
  </div>

  <!-- Footer -->
  <footer class="main-footer text-sm">
    <strong>Copyright &copy; {{ date('Y') }} {{ env('APP_NAME') }}.</strong> All rights reserved.
  </footer>
</div>

<!-- Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
  @csrf
</form>

<!-- jQuery -->
<script src="/adminassets/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="/adminassets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="/adminassets/dist/js/adminlte.min.js"></script>

<script>
  // Auto-hide preloader when page loads
  window.addEventListener('load', function() {
    document.querySelector('.preloader').style.display = 'none';
  });
</script>
</body>
</html>