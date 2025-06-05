<x-layout>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bold mb-2">Edit Berita</h1>
                <p class="text-muted">Perbarui informasi berita untuk warga desa</p>
            </div>
            <a href="{{ route('berita') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <!-- Edit Form Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Title Field -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold">Judul Berita</label>
                        <input type="text" name="title" id="title" 
                               class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $berita->title) }}" required>
                        @error('title')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Content Field -->
                    <div class="mb-4">
                        <label for="body" class="form-label fw-bold">Isi Berita</label>
                        <textarea name="body" id="body" 
                                  class="form-control @error('body') is-invalid @enderror" 
                                  rows="8" required>{{ old('body', $berita->body) }}</textarea>
                        @error('body')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Gambar Cover</label>
                        <input type="file" name="image" id="image" 
                               class="form-control @error('image') is-invalid @enderror">
                        <div class="form-text">Unggah gambar baru untuk mengganti yang lama (opsional)</div>
                        @error('image')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                        
                        @if ($berita->image)
                        <div class="mt-3">
                            <p class="fw-bold small mb-2">Gambar saat ini:</p>
                            <div class="border p-2 rounded" style="max-width: 300px;">
                                <img src="data:image/jpeg;base64,{{ $berita->image }}" alt="Gambar Berita Saat Ini" class="img-fluid rounded">
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-3 pt-3">
                        <a href="{{ route('berita') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-x-lg me-2"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>