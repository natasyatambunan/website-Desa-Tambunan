<x-layout>
    <div class="container py-5">
        <!-- Main Card -->
        <div class="card shadow-lg mb-4 border-0 overflow-hidden">
            <!-- Image -->
            <div class="position-relative">
                <img src="data:image/jpeg;base64,{{ $wisata->image }}" 
                     alt="{{ $wisata->title }}" 
                     class="img-fluid w-100" 
                     style="height: 70vh; min-height: 500px; max-height: 700px; object-fit: cover;">
            </div>

            <!-- Meta Information -->
            <div class="bg-white px-4 py-4 px-md-5 border-bottom">
                <h1 class="fw-bold display-4 text-primary mb-3">{{ $wisata->title }}</h1>
                <div class="d-flex flex-wrap align-items-center gap-3 text-muted mb-2">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-circle me-2"></i>
                        <span>Ditulis oleh <strong class="text-dark">{{ $wisata->user->username }}</strong></span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar me-2"></i>
                        <span>{{ $wisata->created_at->isoFormat('D MMMM YYYY') }}</span>
                    </div>
                    @if($wisata->updated_at->gt($wisata->created_at))
                    <div class="d-flex align-items-center">
                        <i class="bi bi-pencil me-2"></i>
                        <span>Terakhir diupdate: {{ $wisata->updated_at->isoFormat('D MMMM YYYY [pukul] HH:mm') }}</span>
                    </div>
                    @endif
                </div>
                <div class="mt-2">
                    <span class="badge bg-primary text-white fs-6 py-2 px-3 rounded-pill">
                        <i class="bi bi-tag-fill me-1"></i>{{ $wisata->type }}
                    </span>
                </div>
            </div>

            <!-- Content Section -->
            <div class="card-body p-4 p-lg-5 bg-light">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <article class="article-content fs-5 lh-lg" style="text-align: justify;">
                            {!! nl2br(e($wisata->body)) !!}
                        </article>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        @if (auth()->check() && (auth()->id() === $wisata->user_id || auth()->user()->isAdmin()))
            <div class="d-flex gap-3 mb-5 justify-content-center justify-content-md-start">
                <a href="{{ route('wisata.edit', $wisata->id) }}" class="btn btn-warning px-4 py-2 rounded-pill d-flex align-items-center">
                    <i class="bi bi-pencil-square me-2"></i> Edit Wisata
                </a>

                <form action="{{ route('wisata.delete', $wisata->id) }}" method="POST" 
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus wisata/budaya ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4 py-2 rounded-pill d-flex align-items-center">
                        <i class="bi bi-trash me-2"></i> Hapus
                    </button>
                </form>
            </div>
        @endif
    </div>
</x-layout>
