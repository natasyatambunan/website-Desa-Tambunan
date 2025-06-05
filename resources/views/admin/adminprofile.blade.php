<x-adminlayout>
  <div class="container-fluid">
    <div class="row">
      {{-- Sidebar (auto-handled in your layout, assumed fixed) --}}

      {{-- Main content --}}
      <main class="col ms-md-0 ms-lg-2 px-3 py-4">
        {{-- Row 1 --}}
        <div class="row g-3">
          <div class="col-lg-6 col-md-12">
            <div class="small-box bg-danger text-white rounded-3 shadow-sm">
              <div class="inner">
                <h3>Informasi Profil Desa</h3>
                <p>Kelola Informasi Beranda Desa</p>
              </div>
              <div class="icon">
                <i class="ion ion-document"></i>
              </div>
              <a href="{{ route('admin.admininformasi')}}" class="small-box-footer text-white text-decoration-none">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
          <div class="col-lg-6 col-md-12">
            <div class="small-box bg-warning text-white rounded-3 shadow-sm">
              <div class="inner">
                <h3>Berita</h3>
                <p>Kelola Berita</p>
              </div>
              <div class="icon">
                <i class="ion ion-compose"></i>
              </div>
              <a href="{{ route('admin.adminberita') }}" class="small-box-footer text-white text-decoration-none">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
        </div>

        {{-- Row 2 --}}
        <div class="row g-3">
          <div class="col-lg-6 col-md-12">
            <div class="small-box bg-success text-white rounded-3 shadow-sm">
              <div class="inner">
                <h3>UMKM</h3>
                <p>Kelola UMKM</p>
              </div>
              <div class="icon">
                <i class="ion-upload"></i>
              </div>
              <a href="{{ route('admin.adminumkm') }}" class="small-box-footer text-white text-decoration-none">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
          <div class="col-lg-6 col-md-12">
            <div class="small-box bg-info text-white rounded-3 shadow-sm">
              <div class="inner">
                <h3>Fasilitas</h3>
                <p>Kelola Fasilitas</p>
              </div>
              <div class="icon">
                <i class="ion-upload"></i>
              </div>
              <a href="{{ route('admin.adminfasilitas') }}" class="small-box-footer text-white text-decoration-none">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
        </div>

        {{-- Row 3 --}}
        <div class="row g-3">
          <div class="col-lg-6 col-md-12">
            <div class="small-box bg-primary text-white rounded-3 shadow-sm">
              <div class="inner">
                <h3>Wisata dan Budaya</h3>
                <p>Kelola Wisata dan Budaya</p>
              </div>
              <div class="icon">
                <i class="ion ion-location"></i>
              </div>
              <a href="{{ route('admin.adminwisata') }}" class="small-box-footer text-white text-decoration-none">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
          <div class="col-lg-6 col-md-12">
            <div class="small-box bg-secondary text-white rounded-3 shadow-sm">
              <div class="inner">
                <h3>Galeri</h3>
                <p>Kelola Galeri</p>
              </div>
              <div class="icon">
                <i class="ion ion-image"></i>
              </div>
              <a href="{{ route('admin.admingaleri') }}" class="small-box-footer text-white text-decoration-none">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
        </div>

        {{-- Row 4 --}}
        <div class="row g-3">
          <div class="col-lg-6 col-md-12">
            <div class="small-box bg-dark text-white rounded-3 shadow-sm">
              <div class="inner">
                <h3>Forum</h3>
                <p>Kelola Forum</p>
              </div>
              <div class="icon">
                <i class="ion ion-chatbubble"></i>
              </div>
              <a href="{{ route('admin.adminforum') }}" class="small-box-footer text-white text-decoration-none">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
</x-adminlayout>
