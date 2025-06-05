<x-layout> 
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h1 class="fw-bold text-primary mb-3">Edit Fasilitas</h1>
                    <p class="text-muted">Perbarui informasi fasilitas umum desa</p>
                </div>

                <!-- Form Card -->
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-body p-4">
                        <form action="{{ route('fasilitas.update', $fasilitas->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Nama Fasilitas -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold">Nama Fasilitas</label>
                                <input type="text" name="title" id="title" 
                                       class="form-control p-3" 
                                       value="{{ old('title', $fasilitas->title) }}" 
                                       placeholder="Masukkan nama fasilitas" required>
                            </div>

                            <!-- Deskripsi Fasilitas -->
                            <div class="mb-4">
                                <label for="body" class="form-label fw-semibold">Deskripsi Fasilitas</label>
                                <textarea name="body" id="body" 
                                          class="form-control p-3" 
                                          rows="6" 
                                          placeholder="Tulis deskripsi fasilitas" required>{{ old('body', $fasilitas->body) }}</textarea>
                            </div>

                            <!-- Alamat Fasilitas -->
                            <div class="mb-4">
                                <label for="address" class="form-label fw-semibold">Alamat Fasilitas</label>
                                <input type="text" name="address" id="address" 
                                       class="form-control p-3" 
                                       value="{{ old('address', $fasilitas->address) }}" 
                                       placeholder="Masukkan alamat fasilitas" required>
                            </div>

                            <!-- Tipe Fasilitas -->
                            <div class="mb-4">
                                <label for="type" class="form-label fw-semibold">Jenis Fasilitas</label>
                                <select name="type" id="type" class="form-select p-3">
                                    <option value="Kesehatan" {{ old('type', $fasilitas->type) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                    <option value="Pendidikan" {{ old('type', $fasilitas->type) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                    <option value="Olahraga" {{ old('type', $fasilitas->type) == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                                    <option value="Lainnya" {{ old('type', $fasilitas->type) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>

                            <!-- Upload Gambar -->
                            <div class="mb-4">
                                <label for="image" class="form-label fw-semibold">Foto Fasilitas</label>
                                <input type="file" name="image" id="image" 
                                       class="form-control p-3" 
                                       accept="image/*">
                                <div class="form-text">Format: JPG, PNG, JPEG</div>

                                @if ($fasilitas->image)
                                <div class="mt-3">
                                    <p class="fw-semibold small mb-2">Foto saat ini:</p>
                                    <div class="border p-2 rounded" style="max-width: 300px;">
                                        <img src="data:image/jpeg;base64,{{ $fasilitas->image }}" 
                                             alt="Foto Fasilitas Saat Ini" 
                                             class="img-fluid rounded">
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end gap-3 pt-2">
                                <a href="{{ url('/fasilitas') }}" class="btn btn-outline-secondary px-4">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    Update Fasilitas
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
