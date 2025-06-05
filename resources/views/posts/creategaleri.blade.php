<x-layout>
    <div class="container py-4">
        <!-- Header Admin -->
        <div class="d-flex align-items-center mb-4 p-3 bg-light rounded">
            <div class="me-3">
                <i class="bi bi-person-circle fs-1 text-primary"></i>
            </div>
            <div>
                <h1 class="h4 mb-0">Selamat Datang Admin</h1>
                <p class="text-muted mb-0">{{ auth()->user()->username }}</p>
            </div>
        </div>

        <!-- Kartu Unggah Foto -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h2 class="h5 mb-0">
                    <i class="bi bi-image me-2"></i>Unggah Foto Baru
                </h2>
            </div>
            
            <div class="card-body">
                <form action="{{ route('posts.creategaleri') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    
                    <!-- Input Judul -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Judul Foto</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-card-heading"></i>
                            </span>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   placeholder="Masukkan judul foto" 
                                   value="{{ old('title') }}" 
                                   required>
                            @error('title')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-text">Buatlah judul yang deskriptif namun singkat</div>
                    </div>

                    <!-- Unggah Gambar -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-semibold">Foto</label>
                        <div class="border rounded p-3 text-center">
                            <i class="bi bi-cloud-arrow-up fs-3 text-muted d-block mb-2"></i>
                            <input type="file" 
                                   class="form-control @error('image') is-invalid @enderror" 
                                   id="image" 
                                   name="image" 
                                   accept="image/*">
                            @error('image')
                            <div class="invalid-feedback d-block">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                            @enderror
                            <div class="mt-2 small text-muted">Format JPG, PNG</div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between pt-3 border-top">
                        <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-1"></i>Unggah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>