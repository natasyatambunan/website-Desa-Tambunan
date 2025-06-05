<x-layout>
    <div class="container py-4 py-lg-5">

        <!-- Flash Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        <!-- Forum Post Card -->
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h1 class="h3 mb-0 text-break">{{ $forum->title }}</h1>
                    
                    @if(auth()->check() && (auth()->id() === $forum->user_id || auth()->user()->isAdmin()))
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light rounded-circle p-2" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('forum.edit', $forum->id) }}">
                                        <i class="bi bi-pencil-square me-2"></i>Edit
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('forum.delete', $forum->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus forum ini?')">
                                            <i class="bi bi-trash me-2"></i>Hapus
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Author Info -->
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        @if($forum->user->profile_picture)
                            <img src="{{ $forum->user->profile_picture }}" 
                                 alt="Foto Profil {{ $forum->user->username }}" 
                                 class="rounded-circle border border-2 border-primary object-fit-cover" 
                                 width="40" 
                                 height="40">
                        @else
                            <img src="{{ asset('/assets/img/placeholder.jpg') }}" 
                                 alt="Foto Profil" 
                                 class="rounded-circle border border-2 border-primary object-fit-cover" 
                                 width="40" 
                                 height="40">
                        @endif
                    </div>
                    <div>
                        <span class="d-block fw-medium">{{ $forum->user->username }}</span>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $forum->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Post Content -->
            <div class="card-body pt-3">
                <div class="fs-5 lh-base" style="white-space: pre-line;">
                    {{ $forum->body }}
                </div>
            </div>
        </div>

        <!-- Comment Form -->
        @auth
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3 text-primary">
                        <i class="bi bi-pencil-square me-2"></i>Tambah Komentar
                    </h3>

                    <form method="POST" action="{{ route('komentarforum.store', $forum) }}">
                        @csrf
                        <div class="mb-3">
                            <textarea name="body" required 
                                      class="form-control" 
                                      placeholder="Tulis komentar Anda di sini..." 
                                      rows="3"></textarea>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-send-fill me-2"></i>Kirim
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info d-flex align-items-center mb-4">
                <i class="bi bi-info-circle-fill me-2"></i>
                <div>
                    Anda harus <a href="{{ route('login') }}" class="alert-link fw-medium">login</a> untuk menambahkan komentar.
                </div>
            </div>
        @endauth

        <!-- Comments Section -->
        <div class="mb-4">
            <div class="d-flex align-items-center mb-3">
                <h2 class="h4 mb-0 text-primary">
                    <i class="bi bi-chat-square-text-fill me-2"></i>Komentar
                </h2>
                <span class="badge bg-primary ms-2 rounded-pill">{{ $forum->komentarForums->count() }}</span>
            </div>

            @forelse($forum->komentarForums as $komentar)
                <div class="card mb-3 border-0 shadow-sm" id="comment-{{ $komentar->id }}">
                    <div class="card-body p-4">
                        <!-- Comment Header -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @if($komentar->user->profile_picture)
                                        <img src="{{ $komentar->user->profile_picture }}" 
                                             alt="Foto Profil {{ $komentar->user->username }}" 
                                             class="rounded-circle border border-2 border-primary object-fit-cover" 
                                             width="40" 
                                             height="40">
                                    @else
                                        <img src="{{ asset('/assets/img/placeholder.jpg') }}" 
                                             alt="Foto Profil" 
                                             class="rounded-circle border border-2 border-primary object-fit-cover" 
                                             width="40" 
                                             height="40">
                                    @endif
                                </div>
                                <div>
                                    <strong class="d-block">{{ $komentar->user->username }}</strong>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>{{ $komentar->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                            
                            @if(auth()->id() === $komentar->user_id || auth()->user()?->isAdmin())
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-link text-muted p-0" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        @if(auth()->id() === $komentar->user_id)
                                            <li>
                                                <a class="dropdown-item" href="?edit-comment-{{ $komentar->id }}=true#comment-{{ $komentar->id }}">
                                                    <i class="bi bi-pencil me-2"></i>Edit
                                                </a>
                                            </li>
                                        @endif
                                        <li>
                                            <form method="POST" action="{{ route('komentarforum.destroy', $komentar->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus komentar ini?')">
                                                    <i class="bi bi-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Comment Content -->
                        @if(request()->has('edit-comment-'.$komentar->id) && auth()->id() === $komentar->user_id)
                            <form method="POST" action="{{ route('komentarforum.update', [$forum, $komentar->id]) }}">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <textarea name="body" required class="form-control" rows="3">{{ $komentar->body }}</textarea>
                                </div>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="?" class="btn btn-outline-secondary">Batal</a>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        @else
                            <div style="white-space: pre-line;">
                                {{ $komentar->body }}
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-chat-square-text fs-3 text-muted mb-2"></i>
                        <p class="text-muted mb-0">Belum ada komentar untuk forum ini</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>