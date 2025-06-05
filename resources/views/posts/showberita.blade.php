<x-layout>
    <div class="container py-5">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('berita') }}">Berita</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($berita->title, 30) }}</li>
            </ol>
        </nav>

        <!-- News Article -->
        <article class="mb-5">
            <!-- News Header -->
            <header class="mb-4">
                <h1 class="fw-bold mb-3">{{ $berita->title }}</h1>
                
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center text-muted gap-2 mb-4">
                    <!-- Author Info -->
                    <div class="d-flex align-items-center me-3">
    <img src="{{ $berita->user->profile_picture ?: asset('/assets/img/placeholder.jpg') }}" 
         alt="Foto Profil" 
         class="rounded-circle border border-2 border-primary me-3 object-fit-cover" 
         width="40" 
         height="40">

    <div>
        <div class="text-muted small">Penulis</div>
        <div class="fw-semibold text-dark">{{ $berita->user->username }}</div>
    </div>
</div>

                    
                    <!-- Creation Date -->
                    <div class="d-flex align-items-center me-3">
                        <i class="bi bi-clock me-2"></i>
                        <span>Dibuat: {{ $berita->created_at->isoFormat('D MMMM YYYY') }}</span>
                    </div>

                    <!-- Last Updated (if applicable) -->
                    @if ($berita->updated_at != $berita->created_at)
                        <div class="d-flex align-items-center text-warning">
                            <i class="bi bi-pencil-square me-2"></i>
                            <span>Diedit terakhir: {{ $berita->updated_at->diffForHumans() }}</span>
                        </div>
                    @endif
                </div>
            </header>

            <!-- Featured Image -->
            <figure class="mb-4">
                <img src="data:image/jpeg;base64,{{ $berita->image }}" 
                    alt="{{ $berita->title }}" 
                    class="img-fluid rounded-3 shadow-sm w-100" 
                    style="max-height: 500px; object-fit: cover;">
            </figure>

            <!-- News Content -->
            <div class="news-content fs-5 lh-base" style="white-space: pre-line;">
                {{ $berita->body }}
            </div>
        </article>

        <!-- Action Buttons -->
        @if (auth()->check() && (auth()->id() === $berita->user_id || auth()->user()->isAdmin()))
            <div class="d-flex gap-3 mt-5 border-top pt-4">
                <a href="{{ route('berita.edit', $berita->id) }}" class="btn btn-outline-primary">
                    <i class="bi bi-pencil-square me-2"></i> Edit Berita
                </a>
                
                <form action="{{ route('berita.delete', $berita->id) }}" 
                    method="POST" 
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-2"></i> Hapus Berita
                    </button>
                </form>
            </div>
        @endif
    </div>
</x-layout>