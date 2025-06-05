<x-layout>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bold mb-2">Selamat Datang, {{ auth()->user()->username }}</h1>
                <p class="text-muted">Buat forum diskusi baru untuk warga desa</p>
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

        <!-- Forum Creation Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold mb-4"><i class="bi bi-chat-square-text me-2"></i> Buat Forum Baru</h2>
                
                <form action="{{ route('posts.createforum') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <!-- Forum Title -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold">Judul Forum</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" placeholder="Masukkan judul forum diskusi" 
                               value="{{ old('title') }}" required>
                        @error('title')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Forum Content -->
                    <div class="mb-4">
                        <label for="body" class="form-label fw-bold">Isi Diskusi</label>
                        <textarea class="form-control @error('body') is-invalid @enderror" 
                                  id="body" name="body" rows="8" 
                                  placeholder="Tulis isi diskusi Anda disini..." required>{{ old('body') }}</textarea>
                        @error('body')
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
                            <i class="bi bi-save me-2"></i> Buat Forum
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>