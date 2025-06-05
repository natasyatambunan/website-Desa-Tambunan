<x-layout>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bold mb-2">Edit Forum Diskusi</h1>
                <p class="text-muted">Perbarui konten forum diskusi</p>
            </div>
            <a href="{{ route('forum') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Forum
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
                <form method="POST" action="{{ route('forum.update', $forum->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- Forum Title -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold">Judul Forum</label>
                        <input type="text" id="title" name="title" 
                               class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $forum->title) }}" required>
                        @error('title')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Forum Content -->
                    <div class="mb-4">
                        <label for="body" class="form-label fw-bold">Isi Diskusi</label>
                        <textarea id="body" name="body" rows="8" 
                                  class="form-control @error('body') is-invalid @enderror" 
                                  required>{{ old('body', $forum->body) }}</textarea>
                        @error('body')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-3 pt-3">
                        <a href="{{ route('forum') }}" class="btn btn-outline-secondary px-4">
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