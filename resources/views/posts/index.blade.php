<x-layout>
    <!-- Carousel Start -->
    <div class="container-fluid px-0">
        <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
            <ol class="carousel-indicators">
                <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="/assets/img/gambar3.jpeg" class="d-block w-100" alt="Image" style="height: 100vh; object-fit: cover;">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <div class="p-3 mx-auto" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Selamat datang di</h4>
                            <h1 class="display-1 text-capitalize text-white mb-4">Desa Tambunan</h1>
                            <div class="d-flex justify-content-center">
                                <a class="btn btn-primary text-white py-3 px-5" href="{{ route('berita') }}">Apa Yang Baru?</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="/assets/img/gambar1.jpg" class="d-block w-100" alt="Image" style="height: 100vh; object-fit: cover;">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <div class="p-3 mx-auto" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Selamat datang di</h4>
                            <h1 class="display-1 text-capitalize text-white mb-4">Desa Tambunan</h1>
                            <div class="d-flex justify-content-center">
                                <a class="btn btn-primary text-white py-3 px-5" href="{{ route('fasilitas') }}">Fasilitas Desa</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="/assets/img/gambar2.jpg" class="d-block w-100" alt="Image" style="height: 100vh; object-fit: cover;">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <div class="p-3 mx-auto" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Selamat datang di</h4>
                            <h1 class="display-1 text-capitalize text-white mb-4">Desa Tambunan</h1>
                            <div class="d-flex justify-content-center">
                                <a class="btn btn-primary text-white py-3 px-5" href="{{ route('wisata') }}">Jelajahi Desa Tambunan</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Kembali</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Selanjutnya</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Information Section -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-3">Informasi Desa Tambunan</h2>
                    <p class="lead text-muted">Ketahui Hal-hal mengenai Desa Tambunan</p>
                </div>
            </div>

            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-5 mx-auto" style="max-width: 700px;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            
            @if (auth()->check() && auth()->user()->isAdmin())
            <div class="card border-0 shadow-sm mb-5">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-4 text-primary">
                        <i class="bi bi-megaphone me-2"></i> Tambah Informasi Baru
                    </h3>
                    <form action="{{ route('informasi.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">Judul Informasi</label>
                            <input type="text" name="title" id="title" class="form-control form-control-lg" 
                            placeholder="Masukkan judul informasi" required>
                        </div>
                    
                        <div class="mb-4">
                            <label for="contents" class="form-label fw-semibold">Konten Informasi</label>
                            <textarea name="contents" id="contents" class="form-control" 
                            rows="8" placeholder="Tulis isi informasi disini..." required></textarea>
                        </div>
                    
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-4 py-2">
                                <i class="bi bi-save me-1"></i> Publikasikan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="nav nav-pills px-4 pt-4" id="informasiTabs" role="tablist">
                        @foreach ($informasis as $index => $informasi)
                        <button class="nav-link {{ $index == 0 ? 'active' : '' }} me-2 mb-2" 
                                id="tab-{{ $informasi->id }}-btn" 
                                data-bs-toggle="pill" 
                                data-bs-target="#tab-{{ $informasi->id }}" 
                                type="button" 
                                role="tab">
                            {{ $informasi->title }}
                        </button>
                        @endforeach
                    </div>
                    
                    <div class="tab-content p-4" id="informasiTabsContent">
                        @foreach ($informasis as $index => $informasi)
                        <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" 
                             id="tab-{{ $informasi->id }}" 
                             role="tabpanel">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h4 class="fw-bold mb-3">{{ $informasi->title }}</h4>
                                    <p class="mb-4">{{ $informasi->contents }}</p>
                                    <p class="text-muted small">Diposting: {{ $informasi->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</p>
                                </div>
                                
                                @if (auth()->check() && (auth()->id() === $informasi->user_id || auth()->user()->isAdmin()))
                                <div class="btn-group">
                                    <a href="{{ route('informasi.edit', $informasi) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('informasi.destroy', $informasi) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Welcome Section -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    @auth
                    <h2 class="display-5 fw-bold mb-4">Selamat Datang Kembali, <span class="text-primary">{{ auth()->user()->username }}</span>!</h2>
                    @endauth
                    @guest
                    <h2 class="display-5 fw-bold mb-4">Selamat Datang di Portal Desa Tambunan</h2>
                    @endguest
                    <p class="lead text-muted mb-5">Temukan informasi terbaru, fasilitas umum, dan destinasi wisata menarik di Desa Tambunan</p>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- Highlights Section -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row g-5">

            <!-- ===== Berita Terkini ===== -->
            <div class="col-12">
                <div class="text-center mb-5">
                    <h5 class="text-uppercase text-primary fw-semibold" style="letter-spacing: 2px;">Highlight</h5>
                    <h2 class="display-6 fw-bold">Berita Terkini</h2>
                    <div class="mx-auto mt-2" style="width: 80px; height: 3px; background: linear-gradient(90deg, #0d6efd, transparent);"></div>
                </div>
                <div class="row g-4">
                    @forelse($latestBerita as $berita)
                    <div class="col-md-6 col-lg-3">
                        <div class="bg-white rounded-4 shadow-sm h-100 d-flex flex-column hover-shadow" style="transition: 0.3s;">
                            <img src="{{ $berita->image ? 'data:image/jpeg;base64,' . $berita->image : 'https://via.placeholder.com/300x200?text=Berita' }}" class="img-fluid rounded-top" alt="{{ $berita->title }}" style="height: 180px; object-fit: cover;">
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <a href="{{ route('showberita', $berita) }}" class="h6 text-dark fw-bold text-decoration-none">{{ Str::limit($berita->title, 40) }}</a>
                                <small class="text-muted mt-1">{{ $berita->created_at->diffForHumans() }}</small>
                                <p class="text-muted small mt-2">{{ Str::limit($berita->body, 80) }}</p>
                                <div class="mt-auto pt-2">
                                    <a href="{{ route('showberita', $berita) }}" class="btn btn-sm btn-outline-primary rounded-pill">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted lead">Tidak ada berita terbaru.</p>
                    </div>
                    @endforelse
                </div>
                @if($latestBerita->isNotEmpty())
                <div class="text-center mt-4">
                    <a href="{{ route('berita') }}" class="btn btn-primary rounded-pill px-4 py-2">
                        Lihat Semua Berita <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
                @endif
            </div>

            <!-- ===== UMKM Unggulan ===== -->
            <div class="col-12 bg-white py-5 rounded-4">
                <div class="text-center mb-5">
                    <h5 class="text-uppercase text-primary fw-semibold" style="letter-spacing: 2px;">UMKM Unggulan</h5>
                    <h2 class="display-6 fw-bold">UMKM Terbaik dari Kami</h2>
                    <div class="mx-auto mt-2" style="width: 80px; height: 3px; bg-primary;"></div>
                </div>
                <div class="event-carousel owl-carousel">
                    @forelse($topUMKM as $umkm)
                    <div class="event-item bg-light rounded-4 overflow-hidden shadow-sm" style="transition: transform 0.3s;">
                        <div class="position-relative">
                            <img src="{{ $umkm->image ? 'data:image/jpeg;base64,' . $umkm->image : 'https://via.placeholder.com/600x400?text=UMKM' }}" class="img-fluid w-100 rounded-top" style="height: 220px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-white px-2 py-1 m-2 rounded-pill small fw-bold">
                                <i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($umkm->averageRating(), 1) }}
                            </div>
                        </div>
                        <div class="p-4">
                            <span class="text-muted small d-block mb-1"><i class="fas fa-map-marker-alt me-2"></i>{{ Str::limit($umkm->address, 40) }}</span>
                            <h5 class="fw-bold mb-2">{{ Str::limit($umkm->title, 35) }}</h5>
                            <p class="text-muted small mb-3">{{ Str::limit($umkm->type, 50) }}</p>
                            <a href="{{ route('showumkm', $umkm) }}" class="btn btn-primary w-100 rounded-pill">Lihat Detail</a>
                        </div>
                    </div>
                    @empty
                    <div class="text-center">
                        <p class="text-muted lead">Belum ada UMKM terdaftar.</p>
                    </div>
                    @endforelse
                </div>
                @if($topUMKM->isNotEmpty())
                <div class="text-center mt-4">
                    <a href="{{ route('umkm') }}" class="btn btn-primary rounded-pill px-4 py-2">
                        Lihat Semua UMKM <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
                @endif
            </div>

            <!-- ===== Wisata ===== -->
            <div class="col-12 bg-light py-5 rounded-4">
                <div class="text-center mb-5">
                    <h5 class="text-uppercase text-primary fw-semibold" style="letter-spacing: 2px;">Destinasi Wisata</h5>
                    <h2 class="display-6 fw-bold">Jelajahi Tempat Menarik di Daerah Kami!</h2>
                    <div class="mx-auto mt-2" style="width: 80px; height: 3px; background: linear-gradient(90deg, #0d6efd, transparent);"></div>
                </div>
                <div class="row g-4">
                    @forelse($latestWisata as $wisata)
                    <div class="col-lg-4">
                        <div class="position-relative overflow-hidden rounded-4 shadow-sm" style="transition: all 0.3s;">
                            <img src="{{ $wisata->image ? 'data:image/jpeg;base64,' . $wisata->image : 'https://via.placeholder.com/400x250?text=Wisata' }}" class="img-fluid w-100" style="height: 280px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.1));"></div>
                            <div class="position-absolute bottom-0 p-4 w-100 text-white">
                                <small class="d-block mb-1">{{ $wisata->created_at->translatedFormat('d M Y') }}</small>
                                <a href="{{ route('showwisata', $wisata) }}" class="h5 fw-bold text-white text-decoration-none d-block">{{ Str::limit($wisata->title, 10) }}</a>
                                <p class="small mt-2">{{ Str::limit($wisata->body, 35) }}</p>
                                <a href="{{ route('showwisata', $wisata) }}" class="btn btn-primary rounded-pill px-3 py-2 mt-2">Jelajahi <i class="bi bi-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted lead">Belum ada wisata terdaftar.</p>
                    </div>
                    @endforelse
                </div>
                @if($latestWisata->isNotEmpty())
                <div class="text-center mt-4">
                    <a href="{{ route('wisata') }}" class="btn btn-primary rounded-pill px-4 py-2">
                        Lihat Semua Wisata <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
                @endif
            </div>

        </div>
    </div>
</section>



    <!-- Gallery Preview -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-3">Galeri Desa</h2>
                    <p class="lead text-muted">Momen-momen terbaik Desa Tambunan</p>
                </div>
            </div>
            
            <div class="row g-3">
                @forelse($latestGallery as $gallery)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="data:image/jpeg;base64,{{ $gallery->image }}" class="card-img-top" alt="{{ $gallery->title }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $gallery->title }}</h5>
                            <p class="card-text small text-muted">{{ $gallery->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-4">
                        <i class="bi bi-images fs-1 text-muted"></i>
                        <p class="mt-3">Belum ada foto di galeri</p>
                    </div>
                </div>
                @endforelse
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('galeri') }}" class="btn btn-outline-primary px-4">
                    <i class="bi bi-collection me-1"></i> Lihat Galeri Lengkap
                </a>
            </div>
        </div>
    </section>
</x-layout>