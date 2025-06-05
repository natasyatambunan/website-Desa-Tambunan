<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-primary mb-3">Edit Informasi Profil Desa</h2>
                    <p class="text-muted">Perbarui informasi yang akan ditampilkan</p>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- Form Card -->
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-body p-4">
                        <form action="{{ route('informasi.update', $informasi) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Title Field -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold">Judul Informasi</label>
                                <input type="text" name="title" id="title" 
                                       class="form-control p-3 @error('title') is-invalid @enderror" 
                                       value="{{ old('title', $informasi->title) }}" 
                                       placeholder="Masukkan judul informasi" required>
                            </div>

                            <!-- Content Field -->
                            <div class="mb-4">
                                <label for="contents" class="form-label fw-semibold">Isi Informasi</label>
                                <textarea name="contents" id="contents" 
                                          class="form-control p-3 @error('contents') is-invalid @enderror" 
                                          rows="8" placeholder="Tulis isi informasi disini..." required>{{ old('contents', $informasi->contents) }}</textarea>
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex justify-content-end gap-3 pt-2">
                                <a href="{{ url('/') }}" class="btn btn-outline-secondary px-4">
                                    <i class="bi bi-x-lg me-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-1"></i> Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>