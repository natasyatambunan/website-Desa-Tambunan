<x-layout>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bold mb-2">Selamat Datang, {{ auth()->user()->username }}</h1>
                <p class="text-muted">Tambahkan Fasilitas baru untuk warga desa</p>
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

        <!-- UMKM Creation Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold mb-4"><i class="bi bi-shop me-2"></i> Tambah Fasilitas Baru</h2>
                
                <form action="{{ route('posts.createfasilitas') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <!-- UMKM Name -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold">Nama Fasilitas</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" placeholder="Masukkan nama fasilitas" 
                               value="{{ old('title') }}" required>
                        @error('title')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- UMKM Type -->
                    <div class="mb-4">
                        <label for="type" class="form-label fw-bold">Jenis Fasilitas</label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="" disabled selected>Pilih jenis Fasilitas</option>
                            <option value="Kesehatan" {{ old('type') == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                            <option value="Pendidikan" {{ old('type') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                            <option value="Olahraga" {{ old('type') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                            <option value="Kuliner" {{ old('type') == 'Kuliner' ? 'selected' : '' }}>Kuliner</option>
                            <option value="Kerajinan" {{ old('type') == 'Kerajinan' ? 'selected' : '' }}>Kerajinan</option>
                            <option value="Lainnya" {{ old('type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('type')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- UMKM Address -->
                    <div class="mb-4">
                        <label for="address" class="form-label fw-bold">Alamat Fasilitas</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" 
                               id="address" name="address" placeholder="Masukkan alamat lengkap" 
                               value="{{ old('address') }}" required>
                        @error('address')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- UMKM Description -->
                    <div class="mb-4">
                        <label for="body" class="form-label fw-bold">Deskripsi Fasilitas</label>
                        <textarea class="form-control @error('body') is-invalid @enderror" 
                                  id="body" name="body" rows="5" 
                                  placeholder="Tulis deskripsi lengkap tentang produk/layanan Fasilitas">{{ old('body') }}</textarea>
                        @error('body')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- UMKM Image -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Foto Fasilitas</label>
                        <div class="border rounded p-3 text-center">
                            <i class="bi bi-camera fs-3 text-muted d-block mb-2"></i>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            <div class="form-text mt-2">Unggah foto</div>
                            @error('image')
                            <div class="invalid-feedback d-block">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-3 pt-3">
                        <a href="{{ route('profile') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-x-lg me-2"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-2"></i> Simpan Fasilitas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>