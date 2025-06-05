<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h1 class="fw-bold text-primary mb-3">Edit Wisata/Budaya</h1>
                    <p class="text-muted">Perbarui informasi wisata atau budaya desa</p>
                </div>

                <!-- Form Card -->
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-body p-4">
                        <form action="{{ route('wisata.update', $wisata->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Title -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold">Judul Wisata/Budaya</label>
                                <input type="text" name="title" id="title" 
                                       class="form-control p-3" 
                                       value="{{ old('title', $wisata->title) }}" 
                                       placeholder="Masukkan judul wisata/budaya" required>
                            </div>

                            <!-- Type Selection -->
                            <div class="mb-4">
                                <label for="type" class="form-label fw-semibold">Jenis</label>
                                <select name="type" id="type" class="form-select p-3">
                                    <option value="Wisata" {{ old('type', $wisata->type) == 'Wisata' ? 'selected' : '' }}>Wisata</option>
                                    <option value="Budaya" {{ old('type', $wisata->type) == 'Budaya' ? 'selected' : '' }}>Budaya</option>
                                </select>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label for="body" class="form-label fw-semibold">Deskripsi</label>
                                <textarea name="body" id="body" 
                                          class="form-control p-3" 
                                          rows="8"
                                          placeholder="Tulis deskripsi lengkap wisata/budaya" required>{{ old('body', $wisata->body) }}</textarea>
                            </div>

                            <!-- Image Upload -->
                            <div class="mb-4">
                                <label for="image" class="form-label fw-semibold">Gambar</label>
                                <input type="file" name="image" id="image" 
                                       class="form-control p-3" 
                                       accept="image/*">
                                <div class="form-text"></div>
                                
                                @if ($wisata->image)
                                <div class="mt-3">
                                    <p class="fw-semibold small mb-2">Gambar saat ini:</p>
                                    <div class="border p-2 rounded" style="max-width: 300px;">
                                        <img src="data:image/jpeg;base64,{{ $wisata->image }}" 
                                             alt="Gambar Wisata/Budaya Saat Ini" 
                                             class="img-fluid rounded">
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex justify-content-end gap-3 pt-2">
                                <a href="{{ url('/profile') }}" class="btn btn-outline-secondary px-4">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    Update Wisata/Budaya
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>