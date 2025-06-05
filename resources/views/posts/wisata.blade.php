<x-layout>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary mb-3">
                Wisata dan Budaya Desa Tambunan
            </h1>
            <p class="lead text-muted">Temukan keindahan alam dan kekayaan budaya desa kami</p>
        </div>

        @if (auth()->check() && auth()->user()->isAdmin())
        <div class="d-flex justify-content-end mb-5">
            <a href="{{ route('posts.createwisata')}}" class="btn btn-primary btn-lg px-4 rounded-pill">
                <i class="bi bi-plus-circle me-2"></i>Tambah Wisata/Budaya
            </a>
        </div>
        @endif

        @if ($wisatas->count())
        <div class="container px-0">
            <div class="row g-4">
                @foreach ($wisatas as $wisata)
                    <div class="col-12">
                        <div class="card shadow-sm border-0 overflow-hidden">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="data:image/jpeg;base64,{{ $wisata->image }}" class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 250px;" alt="Wisata/Budaya">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body h-100 d-flex flex-column p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h3 class="card-title fw-bold mb-0">{{ $wisata->title }}</h3>
                                            <span class="badge bg-primary bg-opacity-10 text-light py-2 px-3">{{ $wisata->type }}</span>
                                        </div>
                                        
                                        <div class="d-flex flex-wrap align-items-center text-muted mb-3 small">
                                            <small class="me-3">
                                                <i class="bi bi-clock me-1"></i> 
                                                {{ $wisata->created_at->diffForHumans() }}
                                            </small>
                                            <small class="me-3">
                                                <i class="bi bi-person me-1"></i> 
                                                {{ $wisata->user->username }}
                                            </small>
                                            @if ($wisata->updated_at != $wisata->created_at)

                                            <small class="text-warning">
                                                <i class="bi bi-pencil-square me-1"></i> 
                                                Diedit {{ $wisata->updated_at->diffForHumans() }}
                                            </small>
                                            @endif
                                        </div>

                                        
                                        <p class="card-text mb-4">{{ Str::words($wisata->body, 35) }}</p>
                                        
                                        <div class="mt-auto">
                                            <a href="{{ route('showwisata', $wisata) }}" class="btn btn-primary px-4">
                                                <i class="bi bi-eye me-1"></i> Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            <nav aria-label="Navigasi halaman">
                {{ $wisatas->onEachSide(3)->links('pagination::bootstrap-5') }}
            </nav>
        </div>
        @else
        <div class="text-center py-5 my-5">
            <div class="py-5">
                <i class="bi bi-map display-1 text-muted opacity-50"></i>
                <h3 class="text-muted mt-4">Belum ada wisata/budaya yang tercatat</h3>
                <p class="text-muted">Silakan kembali lagi nanti untuk melihat daftar terbaru</p>
                @if (auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('posts.createwisata')}}" class="btn btn-primary btn-lg mt-3 px-4">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Wisata/Budaya Pertama
                </a>
                @endif
            </div>
        </div>
        @endif
    </div>
</x-layout>