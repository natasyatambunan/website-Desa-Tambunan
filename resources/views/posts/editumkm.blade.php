<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h1 class="fw-bold text-primary mb-3">Edit UMKM</h1>
                    <p class="text-muted">Perbarui informasi usaha UMKM</p>
                </div>

                <!-- Form Card -->
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-body p-4">
                        <form action="{{ route('umkm.update', $umkm->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Business Name -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold">Nama Usaha</label>
                                <input type="text" name="title" id="title" 
                                       class="form-control p-3" 
                                       value="{{ old('title', $umkm->title) }}" 
                                       placeholder="Masukkan nama usaha" required>
                            </div>

                            <!-- Business Description -->
                            <div class="mb-4">
                                <label for="body" class="form-label fw-semibold">Deskripsi Usaha</label>
                                <textarea name="body" id="body" 
                                          class="form-control p-3" 
                                          rows="6" 
                                          placeholder="Tulis deskripsi produk/jasa" required>{{ old('body', $umkm->body) }}</textarea>
                            </div>

                            <!-- Business Address -->
                            <div class="mb-4">
                                <label for="address" class="form-label fw-semibold">Alamat UMKM</label>
                                <input type="text" name="address" id="address" 
                                       class="form-control p-3" 
                                       value="{{ old('address', $umkm->address) }}" 
                                       placeholder="Masukkan alamat usaha" required>
                            </div>

                            <!-- Business Type -->
                            <div class="mb-4">
                                <label for="type" class="form-label fw-semibold">Jenis Usaha</label>
                                <select name="type" id="type" class="form-select p-3">
                                    <option value="Makanan" {{ old('type', $umkm->type) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                    <option value="Kerajinan" {{ old('type', $umkm->type) == 'Kerajinan' ? 'selected' : '' }}>Kerajinan</option>
                                    <option value="Jasa" {{ old('type', $umkm->type) == 'Jasa' ? 'selected' : '' }}>Jasa</option>
                                    <option value="Lainnya" {{ old('type', $umkm->type) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>

                            <!-- Image Upload -->
                            <div class="mb-4">
                                <label for="image" class="form-label fw-semibold">Foto Usaha/Produk</label>
                                <input type="file" name="image" id="image" 
                                       class="form-control p-3" 
                                       accept="image/*">
                                <div class="form-text">Format: JPG, PNG, JPEG</div>
                                
                                @if ($umkm->image)
                                <div class="mt-3">
                                    <p class="fw-semibold small mb-2">Foto saat ini:</p>
                                    <div class="border p-2 rounded" style="max-width: 300px;">
                                        <img src="data:image/jpeg;base64,{{ $umkm->image }}" 
                                             alt="Foto UMKM Saat Ini" 
                                             class="img-fluid rounded">
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex justify-content-end gap-3 pt-2">
                                <a href="{{ url('/umkm') }}" class="btn btn-outline-secondary px-4">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    Update UMKM
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>