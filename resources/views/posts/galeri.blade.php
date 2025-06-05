<x-layout>
    <!-- Gallery Start -->
    <div class="container-fluid gallery py-5 my-5 px-0">
        <div class="text-center mx-auto pb-5" style="max-width: 800px;">
            <h5 class="text-uppercase text-primary mb-3">Galeri</h5>
            <h1 class="mb-4 display-4 fw-bold">Galeri Desa Tambunan</h1>
            <p class="mb-0 lead text-muted">Kumpulan foto-foto kegiatan dan potret kehidupan di Desa Tambunan.</p>
        </div>

        @if (auth()->check() && auth()->user()->isAdmin())
            <div class="text-center mb-5">
                <a href="{{ route('posts.creategaleri') }}" class="btn btn-primary btn-lg px-4 py-3 rounded-pill shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Foto
                </a>
            </div>
        @endif

        @if ($galleries->count())
            <div class="row g-0">
                @foreach ($galleries as $galeri)
                    <div class="col-lg-4">
                        <div class="gallery-item position-relative overflow-hidden">
                            <img src="data:image/jpeg;base64,{{ $galeri->image }}" class="img-fluid w-100" alt="{{ $galeri->title }}" style="height: 350px; object-fit: cover;">
                            
                            <div class="search-icon position-absolute top-50 start-50 translate-middle">
                                <a href="data:image/jpeg;base64,{{ $galeri->image }}" data-bs-toggle="modal" data-bs-target="#imageModal{{ $galeri->id }}" class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-search-plus btn-hover-color bg-white text-primary p-3 rounded-circle shadow"></i>
                                </a>
                            </div>

                            <div class="gallery-content position-absolute bottom-0 start-0 w-100 text-center bg-dark bg-opacity-75 p-3">
                                <div class="gallery-inner">
                                    <h5 class="text-white mb-1 fw-bold">{{ $galeri->title }}</h5>
                                    <p class="text-white mb-0 small">
                                        <i class="bi bi-clock me-1"></i> {{ $galeri->created_at->diffForHumans() }}
                                        @if ($galeri->user)
                                            <span class="mx-2">•</span>
                                            <i class="bi bi-person me-1"></i> {{ $galeri->user->username }}
                                        @endif
                                    </p>
                                    @if (auth()->check() && (auth()->id() === $galeri->user_id || auth()->user()->isAdmin()))
                                        <div class="mt-2 d-flex justify-content-center gap-2">
                                            <a href="{{ route('galeri.edit', $galeri) }}" class="btn btn-sm btn-light rounded-pill px-3">
                                                <i class="bi bi-pencil me-1"></i> Edit
                                            </a>
                                            <form action="{{ route('galeri.delete', $galeri) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                                                    <i class="bi bi-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="imageModal{{ $galeri->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content border-0 bg-transparent">
                                    <div class="modal-body p-0 d-flex justify-content-center">
                                        <img src="data:image/jpeg;base64,{{ $galeri->image }}" class="img-fluid rounded-3 shadow-lg" alt="{{ $galeri->title }}" style="max-height: 80vh; object-fit: contain;">
                                    </div>
                                    <div class="modal-footer bg-dark text-white justify-content-between rounded-bottom">
                                        <div>
                                            <h5 class="modal-title text-white fw-bold">{{ $galeri->title }}</h5>
                                            <p class="mb-0 small text-white">
                                                <i class="bi bi-clock"></i> {{ $galeri->created_at->format('d M Y') }}
                                                @if ($galeri->user)
                                                    <span class="mx-2">•</span>
                                                    <i class="bi bi-person"></i> {{ $galeri->user->username }}
                                                @endif
                                            </p>
                                        </div>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            
        @else
            <div class="text-center py-5 my-5">
                <i class="bi bi-images display-1 text-light"></i>
                <h3 class="text-muted mt-3 fw-light">Galeri Kosong</h3>
                <p class="text-muted">Belum ada foto yang ditambahkan</p>
            </div>
        @endif
    </div>
    <!-- Gallery End -->

    <style>
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 0;
            transition: all 0.3s ease;
        }

        .gallery-item:hover {
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .gallery-item img {
            transition: transform 0.5s ease, filter 0.3s ease;
            filter: brightness(1);
        }

        .gallery-item:hover img {
            transform: scale(1.08);
            filter: brightness(0.9);
        }

        .search-icon {
            opacity: 0;
            transition: all 0.3s ease;
            transform: translate(-50%, -50%) scale(0.8);
            z-index: 2;
        }

        .gallery-item:hover .search-icon {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        .search-icon a:hover i {
            transform: scale(1.1);
            background: var(--bs-primary) !important;
            color: white !important;
        }

        .gallery-content {
            transition: all 0.3s ease;
            transform: translateY(100%);
            opacity: 0;
            z-index: 2;
        }

        .gallery-item:hover .gallery-content {
            transform: translateY(0);
            opacity: 1;
        }

        .gallery-inner h5,
        .gallery-inner p {
            margin: 0;
            transition: all 0.3s ease;
        }

        .btn-hover-color {
            transition: all 0.2s ease;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .gallery-content {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</x-layout>