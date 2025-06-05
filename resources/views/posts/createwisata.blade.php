<x-layout>
    <div class="container py-4">
        <!-- Header Admin -->
        <div class="d-flex align-items-center mb-4 p-3 bg-light rounded">
            <div class="me-3">
                <i class="bi bi-person-circle fs-1 text-primary"></i>
            </div>
            <div>
                <h1 class="h4 mb-0">Halo Admin</h1>
                <p class="text-muted mb-0">{{ auth()->user()->username }}</p>
            </div>
        </div>

        <!-- Form Wisata/Budaya -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h2 class="h5 mb-0">
                    <i class="bi bi-geo-alt me-2"></i>Tambah Destinasi Wisata/Budaya
                </h2>
            </div>
            
            <div class="card-body">
                <form action="{{ route('posts.createwisata') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    
                    <!-- Nama Wisata/Budaya -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Nama Tempat/Budaya</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-pin-map"></i>
                            </span>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   placeholder="Masukkan nama tempat wisata atau budaya" 
                                   value="{{ old('title') }}" 
                                   required>
                            @error('title')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="body" class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control @error('body') is-invalid @enderror" 
                                  id="body" 
                                  name="body" 
                                  rows="5" 
                                  placeholder="Tuliskan deskripsi lengkap tentang tempat/budaya ini">{{ old('body') }}</textarea>
                        @error('body')
                        <div class="invalid-feedback">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Gambar -->
                    <div class="mb-3">
                        <label for="image" class="form-label fw-semibold">Gambar</label>
                        <div class="border rounded p-3 text-center">
                            <i class="bi bi-image fs-3 text-muted d-block mb-2"></i>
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
                            <div class="mt-2 small text-muted">Unggah Foto</div>
                        </div>
                    </div>

                    <!-- Tipe -->
                    <div class="mb-4">
                        <label for="type" class="form-label fw-semibold">Jenis</label>
                        <select name="type" id="type" class="form-select">
                            <option value="Wisata" {{ old('type') === 'Wisata' ? 'selected' : ''}}>Wisata</option>
                            <option value="Budaya" {{ old('type') === 'Budaya' ? 'selected' : ''}}>Budaya</option>
                        </select>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between pt-3 border-top">
                        <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>