<x-layout>
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" style="max-width: 800px; margin: 0 auto;">
                <h5 class="text-uppercase text-primary fw-bold">UMKM Desa</h5>
                <h1 class="mb-3 display-4 fw-bold">Daftar UMKM di Desa Tambunan</h1>
                <p class="lead text-muted">Temukan berbagai usaha yang mendukung kehidupan masyarakat Desa Tambunan</p>
            </div>

            @if (auth()->check() && auth()->user()->isAdmin())
            <div class="text-center mb-5">
                <a href="{{ route('posts.createumkm')}}" class="btn btn-primary btn-lg px-4 rounded-pill">
                    <i class="bi bi-plus-circle me-2"></i>Tambah UMKM
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="container py-5">
        @if ($umkms->count())
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($umkms as $umkm)
            <div class="col">
                <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden transition-all hover-scale">
                    <div class="position-relative">
                        <img src="data:image/jpeg;base64,{{ $umkm->image }}" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover;" 
                             alt="{{ $umkm->title }}">
                        @if($umkm->updated_at->gt($umkm->created_at))
                        <span class="position-absolute top-0 end-0 bg-primary text-white px-2 py-1 small rounded-bl">
                            <i class="bi bi-pencil-fill me-1"></i>Diedit
                        </span>
                        @endif
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0 fw-bold">{{   \Illuminate\Support\Str::limit($umkm->title, 25) }}</h5>
                            <span class="badge bg-primary bg-opacity-10 text-light">{{ $umkm->type }}</span>
                        </div>
                        
                        <div class="d-flex align-items-center mb-2">
                            <div class="me-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($umkm->averageRating()))
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @elseif($i == ceil($umkm->averageRating()) && ($umkm->averageRating() - floor($umkm->averageRating())) > 0)
                                        <i class="bi bi-star-half text-warning"></i>
                                    @else
                                        <i class="bi bi-star text-warning"></i>
                                    @endif
                                @endfor
                            </div>
                            <small class="text-muted">{{ number_format($umkm->averageRating(), 1) }}</small>
                        </div>
                        
                        <p class="text-muted small mb-3">
                            <i class="bi bi-geo-alt-fill text-primary"></i> {{ $umkm->address }}
                        </p>
                        
                        <p class="card-text flex-grow-1">{{ Str::words($umkm->body, 25) }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <small class="text-muted">
                                    <i class="bi bi-person-fill text-primary"></i> {{ $umkm->user->username }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-clock-fill text-primary"></i> {{ $umkm->created_at->setTimezone('Asia/Jakarta')->isoFormat('D MMMM YYYY, HH:mm') }}
                                </small>
                            </div>
                            <a href="{{ route('showumkm', $umkm) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                Lihat <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            <nav aria-label="Page navigation">
                {{ $umkms->onEachSide(3)->links('pagination::bootstrap-5') }}
            </nav>
        </div>
        @else
        <div class="text-center py-5 my-5">
            <div class="py-5">
                <i class="bi bi-shop display-1 text-muted opacity-25"></i>
                <h3 class="text-muted mt-4">Belum Ada UMKM Terdaftar</h3>
                <p class="text-muted mb-4">Tidak ada usaha yang terdaftar saat ini</p>
                @if (auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('posts.createumkm')}}" class="btn btn-primary btn-lg px-4 rounded-pill">
                    <i class="bi bi-plus-circle me-2"></i>Tambah UMKM Pertama
                </a>
                @endif
            </div>
        </div>
        @endif
    </div>

    <style>
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
    </style>
</x-layout>