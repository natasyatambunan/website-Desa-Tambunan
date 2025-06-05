<x-layout>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bold mb-2">Selamat Datang, {{ auth()->user()->username }}</h1>
                <p class="text-muted">Buat berita terbaru untuk warga desa</p>
            </div>
            <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-5">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- News Creation Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold mb-4"><i class="bi bi-newspaper me-2"></i> Buat Berita Baru</h2>
                
                <form action="{{ route('posts.createberita') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <!-- Title Field -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold">Judul Berita</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" placeholder="Masukkan judul berita" 
                               value="{{ old('title') }}" required>
                        @error('title')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Content Field -->
                    <div class="mb-4">
                        <label for="body" class="form-label fw-bold">Isi Berita</label>
                        <textarea class="form-control @error('body') is-invalid @enderror" 
                                  id="body" name="body" rows="8" 
                                  placeholder="Tulis isi berita disini...">{{ old('body') }}</textarea>
                        @error('body')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Gambar Cover</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        <div class="form-text"></div>
                        @error('image')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-3 pt-3">
                        <a href="{{ route('profile') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-x-lg me-2"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-2"></i> Simpan Berita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>