<x-layout>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="text-primary fw-bold mb-2">Forum Desa Tambunan</h1>
                <p class="text-muted">Diskusikan topik tentang wisata dan budaya desa kami</p>
            </div>
            
            @if (auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('posts.createforum')}}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Buat Forum Baru
            </a>
            @endif
        </div>

        @if ($forums->count())
        <div class="forum-list">
            @foreach ($forums as $forum)
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center mb-2">
                                <h5 class="mb-0 fw-bold">
                                    <a href="{{ route('showforum', $forum) }}" class="text-decoration-none text-dark">{{ $forum->title }}</a>
                                </h5>
                                @if($forum->created_at->diffInHours() < 24)
                                <span class="badge bg-success ms-2">Baru</span>
                                @endif
                            </div>
                            <p class="text-muted mb-3">{{ Str::words($forum->body, 40) }}</p>
                            
                            <div class="d-flex align-items-center">
                                <div class="d-flex align-items-center me-4">
                                    <div class="me-2">
                                        @if($forum->user->profile_picture)
                                        <img src="{{ $forum->user->profile_picture }}" 
                                        alt="Foto Profil {{ $forum->user->username }}" 
                                        class="rounded-circle border border-2 border-primary object-fit-cover" 
                                        width="32" 
                                        height="32">
                                        @else
                                        <img src="{{ asset('/assets/img/placeholder.jpg') }}" 
                                        alt="Foto Profil" 
                                        class="rounded-circle border border-2 border-primary object-fit-cover" 
                                        width="32" 
                                        height="32">
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ $forum->user->username }}</small>
                                </div>
                                <div class="d-flex align-items-center me-4">
                                    <i class="bi bi-clock text-primary me-2"></i>
                                    <small class="text-muted">{{ $forum->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-chat-left-text text-primary me-2"></i>
                                    <small class="text-muted">{{ $forum->komentarForums->count() }} Komentar</small>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center ms-4">
                            <a href="{{ route('showforum', $forum) }}" class="btn btn-outline-primary">
                                Lihat Diskusi <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $forums->onEachSide(3)->links('pagination::bootstrap-5') }}
        </div>
        @else
        <div class="text-center py-5">
            <div class="py-5">
                <i class="bi bi-chat-square-text display-1 text-muted"></i>
                <h3 class="text-muted mt-3">Belum Ada Diskusi</h3>
            </div>
        </div>
        @endif
    </div>
</x-layout>