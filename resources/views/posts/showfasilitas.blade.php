<x-layout>
    <div class="container py-4">
        <!-- Facility Card -->
        <div class="card mb-5 border-0 shadow-sm overflow-hidden">
            <!-- Facility Image with subtle overlay -->
            <div class="position-relative">
                <img src="data:image/jpeg;base64,{{ $fasilitas->image }}" 
                     alt="{{ $fasilitas->title }}" 
                     class="img-fluid w-100" 
                     style="height: 400px; object-fit: cover;">
                <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                    <h1 class="h2 text-white mb-2">{{ $fasilitas->title }}</h1>
                </div>
            </div>

            <!-- Facility Info -->
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                    <div class="d-flex align-items-center bg-light rounded-pill px-3 py-1">
                        <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                        <span>{{ $fasilitas->address }}</span>
                    </div>
                    <div class="d-flex align-items-center bg-light rounded-pill px-3 py-1">
                        <i class="bi bi-tag-fill text-primary me-2"></i>
                        <span>{{ $fasilitas->type }}</span>
                    </div>
                </div>

                <!-- Meta information -->
                <div class="text-center text-muted small mb-4">
                    <span class="d-inline-flex align-items-center me-3">
                        <i class="bi bi-clock-fill me-1"></i>
                        Diposting: {{ $fasilitas->created_at->setTimeZone('Asia/Jakarta')->format('d M Y, H:i') }}
                    </span>
                    @if($fasilitas->updated_at)
                        <span class="d-inline-flex align-items-center me-3">
                            <i class="bi bi-pencil-fill me-1"></i>
                            Update: {{ $fasilitas->updated_at->setTimeZone('Asia/Jakarta')->format('d M Y, H:i') }}
                        </span>
                    @endif
                    <span class="d-inline-flex align-items-center">
                        <i class="bi bi-person-fill me-1"></i>
                        {{ $fasilitas->user->username }}
                    </span>
                </div>

                <!-- Facility Description -->
                <div class="facility-description mb-4 px-3" style="white-space: pre-line; line-height: 1.8;">
                    {{ $fasilitas->body }}
                </div>

                <!-- Admin Actions -->
                @if (auth()->check() && (auth()->id() === $fasilitas->user_id || auth()->user()->isAdmin()))
                <div class="d-flex justify-content-center gap-3 mt-4 pt-3 border-top">
                    <a href="{{ route('fasilitas.edit', $fasilitas->id) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil-square me-2"></i> Edit
                    </a>
                    <form action="{{ route('fasilitas.delete', $fasilitas->id) }}" method="POST" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-2"></i> Hapus
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        <!-- Ratings Section -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <i class="bi bi-star-fill text-warning fs-3 me-2"></i>
                    <h3 class="h4 fw-bold mb-0">Rating & Ulasan</h3>
                </div>

                <!-- Rating Summary -->
                <div class="row align-items-center mb-5">
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3 d-inline-block">
                            <div class="display-4 fw-bold text-light">{{ number_format($fasilitas->averageRating(), 1) }}</div>
                            <div class="text-light mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= floor($fasilitas->averageRating()))
                                        <i class="bi bi-star-fill"></i>
                                    @elseif ($i - 0.5 <= $fasilitas->averageRating())
                                        <i class="bi bi-star-half"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                            </div>
                            <div class="text-light small">dari {{ $fasilitas->ulasan->count() }} ulasan</div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        @for($i = 5; $i >= 1; $i--)
                            <div class="row align-items-center mb-2">
                                <div class="col-2 text-end">
                                    <span class="text-muted">{{ $i }} <i class="bi bi-star-fill text-warning"></i></span>
                                </div>
                                <div class="col-7">
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-warning" 
                                             style="width: {{ $fasilitas->ulasan->count() > 0 ? ($fasilitas->ulasan->where('rating', $i)->count() / $fasilitas->ulasan->count() * 100) : 0 }}%"></div>
                                    </div>
                                </div>
                                <div class="col-3 text-muted small">
                                    {{ $fasilitas->ulasan->where('rating', $i)->count() }} ulasan
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Add Review Button -->
                <div class="text-center mb-4">
                    @auth
                        <button class="btn btn-primary px-4 rounded-pill" onclick="document.getElementById('reviewForm').classList.toggle('d-none')">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Ulasan
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary px-4 rounded-pill">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Ulasan
                        </a>
                    @endauth
                </div>

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Review Form -->
                @auth
                <div id="reviewForm" class="card card-body mb-5 d-none border-primary border-opacity-25">
                    <h4 class="h5 fw-bold mb-3 text-primary">
                        <i class="bi bi-pencil-square me-2"></i>Beri Ulasan
                    </h4>
                    <form method="POST" action="{{ route('ulasan.store') }}">
                        @csrf
                        <input type="hidden" name="reviewable_type" value="{{ get_class($fasilitas) }}">
                        <input type="hidden" name="reviewable_id" value="{{ $fasilitas->id }}">

                        <div class="mb-4">
                            <label class="form-label d-block fw-semibold">Rating</label>
                            <div class="star-rating">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star rating-star" data-value="{{ $i }}"></i>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="selectedRating" value="0" required>
                            <small class="text-muted">Klik bintang untuk memberi rating (1-5)</small>
                        </div>

                        <div class="mb-3">
                            <label for="review" class="form-label fw-semibold">Ulasan Anda</label>
                            <textarea name="review" class="form-control" rows="4" 
                                      placeholder="Bagaimana pengalaman Anda dengan fasilitas ini? (Minimal 10 karakter)" 
                                      required>{{ old('review') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" 
                                    onclick="document.getElementById('reviewForm').classList.add('d-none')">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-success rounded-pill px-4">
                                <i class="bi bi-send me-2"></i> Kirim Ulasan
                            </button>
                        </div>
                    </form>
                </div>
                @endauth

                <!-- Reviews List -->
                <div class="reviews-list">
                    @if($fasilitas->ulasan->count() > 0)
                        <h5 class="fw-bold mb-4">Ulasan Pengguna</h5>
                        @foreach($fasilitas->ulasan as $ulasan)
                        <div class="border-bottom pb-4 mb-4">
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <img src="{{ $ulasan->user->profile_picture ?: asset('/assets/img/placeholder.jpg') }}"
                                            alt="Foto Profil"
                                            class="rounded-circle border border-2 border-primary object-fit-cover"
                                            width="40" height="40">
                                        </div>
                                        <div class="ms-3">
                                            <strong>{{ $ulasan->user->username }}</strong>
                                            <div class="text-warning small">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="bi bi-star{{ $i <= $ulasan->rating ? '-fill' : '' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-muted small text-end">
                                    {{ $ulasan->created_at->setTimeZone('Asia/Jakarta')->format('d M Y, H:i') }}
                                    @if ($ulasan->created_at != $ulasan->updated_at)
                                        <div class="text-muted smaller mt-1">
                                            <i class="bi bi-pencil"></i> Diedit: {{ $ulasan->updated_at->setTimeZone('Asia/Jakarta')->format('d M Y, H:i') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <p class="mb-3 ps-5">{{ $ulasan->review }}</p>

                            @if(auth()->check() && (auth()->id() === $ulasan->user_id || auth()->user()->isAdmin()))
                            <div class="d-flex gap-2 align-items-center mb-3 ps-5">
                                <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="toggleEditForm({{ $ulasan->id }})">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <form method="POST" action="{{ route('ulasan.destroy', $ulasan->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Hapus ulasan ini?')">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>

                            <form id="editForm-{{ $ulasan->id }}" method="POST" action="{{ route('ulasan.update', $ulasan->id) }}" class="d-none bg-light p-3 rounded-3">
                                @csrf @method('PUT')
                                <div class="mb-3">
                                    <label class="form-label d-block fw-semibold">Rating</label>
                                    <div class="star-rating-edit" data-review-id="{{ $ulasan->id }}">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $ulasan->rating ? '-fill' : '' }} edit-rating-star" 
                                               data-value="{{ $i }}" 
                                               data-review-id="{{ $ulasan->id }}"></i>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="editRating-{{ $ulasan->id }}" value="{{ $ulasan->rating }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="editReview-{{ $ulasan->id }}" class="form-label fw-semibold">Ulasan</label>
                                    <textarea name="review" id="editReview-{{ $ulasan->id }}" class="form-control" rows="3" required>{{ $ulasan->review }}</textarea>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3" onclick="toggleEditForm({{ $ulasan->id }})">Batal</button>
                                    <button type="submit" class="btn btn-success rounded-pill px-4">
                                        <i class="bi bi-check me-1"></i> Simpan
                                    </button>
                                </div>
                            </form>
                            @endif
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-5 text-muted bg-light rounded-3">
                            <i class="bi bi-chat-square-text display-5 opacity-50 mb-3"></i>
                            <h5 class="fw-semibold">Belum ada ulasan</h5>
                            <p class="mb-0">Jadilah yang pertama memberikan ulasan untuk fasilitas ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .star-rating, .star-rating-edit {
            font-size: 1.5rem;
            cursor: pointer;
            letter-spacing: 2px;
        }
        .rating-star, .edit-rating-star {
            color: #dee2e6;
            transition: all 0.2s;
        }
        .rating-star:hover, 
        .rating-star.active,
        .edit-rating-star:hover,
        .edit-rating-star.active {
            color: #ffc107;
            transform: scale(1.1);
        }
        .facility-description {
            line-height: 1.8;
            font-size: 1.05rem;
        }
        .progress {
            background-color: #f0f0f0;
        }
        .card {
            border-radius: 12px;
        }
        .btn {
            transition: all 0.2s;
        }
    </style>

    <script>
        function toggleEditForm(id) {
            const form = document.getElementById(`editForm-${id}`);
            form.classList.toggle('d-none');
        }
        
        // Interactive star rating for new reviews
        document.querySelectorAll('.rating-star').forEach(star => {
            star.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                document.getElementById('selectedRating').value = value;
                
                // Update stars display
                document.querySelectorAll('.rating-star').forEach(s => {
                    const starValue = s.getAttribute('data-value');
                    if (starValue <= value) {
                        s.classList.add('active', 'bi-star-fill');
                        s.classList.remove('bi-star');
                    } else {
                        s.classList.remove('active', 'bi-star-fill');
                        s.classList.add('bi-star');
                    }
                });
            });
        });
        
        // Interactive star rating for editing reviews
        document.querySelectorAll('.edit-rating-star').forEach(star => {
            star.addEventListener('click', function() {
                const value = parseInt(this.getAttribute('data-value'));
                const reviewId = this.getAttribute('data-review-id');
                document.getElementById(`editRating-${reviewId}`).value = value;
                
                // Update stars display for this review only
                document.querySelectorAll(`[data-review-id="${reviewId}"] .edit-rating-star`).forEach(s => {
                    const starValue = parseInt(s.getAttribute('data-value'));
                    if (starValue <= value) {
                        s.classList.add('active', 'bi-star-fill');
                        s.classList.remove('bi-star');
                    } else {
                        s.classList.remove('active', 'bi-star-fill');
                        s.classList.add('bi-star');
                    }
                });
            });
        });
    </script>
</x-layout>