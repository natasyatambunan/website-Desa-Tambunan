<x-layout>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="text-center mb-5">
            <div class="d-flex justify-content-center align-items-center mb-4">
                <i class="bi bi-newspaper fs-1 text-primary me-3"></i>
                <h1 class="display-4 fw-bold text-primary m-0">Berita Terbaru</h1>
            </div>
            <p class="lead text-muted mb-4">Informasi terkini seputar Desa Tambunan</p>
            
            @if (auth()->check() && auth()->user()->isAdmin())
                <div class="mt-4">
                    <a href="{{ route('posts.createberita') }}" class="btn btn-primary btn-lg px-4 shadow-sm rounded-pill">
                        <i class="bi bi-plus-circle me-2"></i>Buat Berita Baru
                    </a>
                </div>
            @endif
        </div>

        @if ($beritas->count())
            <!-- News Grid - Enhanced Design -->
            <div class="row g-4">
                @foreach ($beritas as $berita)
<div class="col-12">
    <div class="card flex-md-row h-100 border-0 shadow-sm overflow-hidden">
        <!-- Gambar di kiri -->
        <div class="w-100 w-md-40" style="max-width: 300px;">
            <img src="data:image/jpeg;base64,{{ $berita->image }}" 
                 class="img-fluid h-100 w-100 object-fit-cover" 
                 style="object-fit: cover; height: 100%;"
                 alt="{{ $berita->title }}">
        </div>

        <!-- Isi di kanan -->
        <div class="card-body d-flex flex-column justify-content-between p-4 w-100">
            <!-- Judul dan waktu -->
            <div>
                <h3 class="h5 fw-bold text-dark mb-2">{{ $berita->title }}</h3>

                <div class="small text-muted mb-3">
                    <i class="bi bi-clock me-1"></i>{{ $berita->created_at->diffForHumans() }}
                    @if ($berita->updated_at != $berita->created_at)
                        • <i class="bi bi-pencil"></i> Diperbarui: {{ $berita->updated_at->diffForHumans() }}
                    @endif
                </div>

                <!-- Cuplikan isi -->
                <p class="text-muted mb-4" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ $berita->body }}
                </p>
            </div>

            <!-- Penulis dan tombol -->
            <div class="d-flex justify-content-between align-items-center mt-auto">
                <div class="d-flex align-items-center">
                    <img src="{{ $berita->user->profile_picture ?: asset('/assets/img/placeholder.jpg') }}" 
                         alt="Foto Profil" 
                         class="rounded-circle border border-2 border-primary me-2 object-fit-cover" 
                         width="40" height="40">
                    <div>
                        <div class="text-muted small">Penulis</div>
                        <div class="fw-semibold text-dark">{{ $berita->user->username }}</div>
                    </div>
                </div>
                <a href="{{ route('showberita', $berita) }}" class="btn btn-outline-primary rounded-pill">
                    Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5 pt-4">
                <nav aria-label="Navigasi berita">
                    {{ $beritas->onEachSide(3)->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-5 my-5">
                <div class="py-5">
                    <i class="bi bi-newspaper display-1 text-muted opacity-25 mb-4"></i>
                    <h3 class="h2 text-dark mb-3">Belum ada berita tersedia</h3>
                    <p class="text-muted mb-4">Silakan kembali lagi nanti untuk melihat berita terbaru</p>
                </div>
            </div>
        @endif
    </div>
</x-layout>