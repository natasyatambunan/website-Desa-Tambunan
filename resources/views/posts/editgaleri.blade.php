<x-layout>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bold mb-2">Edit Galeri Foto</h1>
                <p class="text-muted">Perbarui foto dan informasi galeri</p>
            </div>
            <a href="{{ route('galeri') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Galeri
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-5">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-5">
            <i class="bi bi-exclamation-triangle me-2"></i> Terdapat kesalahan dalam pengisian form:
            <ul class="mt-2 mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Edit Form Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Photo Title -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold">Judul Foto</label>
                        <input type="text" name="title" id="title" 
                               class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $galeri->title) }}" 
                               placeholder="Masukkan judul foto">
                        @error('title')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Current Image -->
                    @if ($galeri->image)
                    <div class="mb-4">
                        <label class="form-label fw-bold">Foto Saat Ini</label>
                        <div class="border p-2 rounded" style="max-width: 400px;">
                            <img src="data:image/jpeg;base64,{{ $galeri->image }}" 
                                 alt="{{ $galeri->title }}" 
                                 class="img-fluid rounded">
                            <div class="mt-2 text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                        data-bs-toggle="modal" data-bs-target="#deleteImageModal">
                                    <i class="bi bi-trash me-1"></i> Hapus Foto
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- New Image Upload -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Foto Baru</label>
                        <input type="file" name="image" id="image" 
                               class="form-control @error('image') is-invalid @enderror" 
                               accept="image/*">
                        <div class="form-text">Format: JPG, PNG, JPEG</div>
                        @error('image')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-3 pt-3">
                        <a href="{{ route('galeri') }}" class="btn btn-outline-secondary px-4">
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