<x-layout>
<div class="min-vh-100 bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Kartu Utama -->
                <div class="card border-0 shadow-sm overflow-hidden">
                    <!-- Header Kartu -->
                    <div class="card-header bg-primary text-white border-0 py-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h1 class="h4 mb-0 fw-bold">
                                <i class="bi bi-person-gear me-2"></i>Edit Profil
                            </h1>
                            <a href="{{ route('profile') }}" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-arrow-left me-1"></i> Dashboard
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <!-- Pesan Sukses -->
                        @if(session('status') || session('status_email') || session('status_password'))
                        <div class="alert-container mb-4">
                            @if(session('status'))
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div>{{ session('status') }}</div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                            @endif
                            
                            @if(session('status_email'))
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div>{{ session('status_email') }}</div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                            @endif
                            
                            @if(session('status_password'))
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div>{{ session('status_password') }}</div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                            @endif
                        </div>
                        @endif

                        <div class="row g-4">
                            <!-- Kolom Kiri (Foto Profil & Username) -->
                            <div class="col-md-5">
                                <!-- Bagian Foto Profil -->
                                <div class="card mb-4 border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="section-header mb-3">
                                            <i class="bi bi-image-fill text-primary me-2"></i>
                                            <h2 class="h5 mb-0 fw-semibold d-inline">Foto Profil</h2>
                                        </div>
                                        
                                        <div class="d-flex flex-column align-items-center mb-3">
                                            <div class="profile-picture-container mb-3">
                                                @if($user->profile_picture)
                                                    <img src="{{ $user->profile_picture }}" 
                                                         alt="Foto Profil" 
                                                         class="profile-image rounded-circle border border-3 border-primary shadow">
                                                @else
                                                    <img src="{{ asset('/assets/img/placeholder.jpg') }}" 
                                                         alt="Foto Profil" 
                                                         class="profile-image rounded-circle border border-3 border-primary shadow">
                                                @endif
                                            </div>
                                            
                                            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="w-100">
                                                @csrf
                                                @method('PUT')
                                                
                                                <div class="d-flex flex-column gap-2">
                                                    <label class="btn btn-primary px-3 py-2 mb-0">
                                                        <i class="bi bi-upload me-2"></i>
                                                        Ganti Foto
                                                        <input type="file" name="profile_picture" class="d-none" onchange="this.form.submit()">
                                                    </label>
                                                    
                                                    @if($user->profile_picture)
                                                        <button type="submit" name="remove_profile_picture" value="1" class="btn btn-outline-danger px-3 py-2">
                                                            <i class="bi bi-trash me-2"></i>
                                                            Hapus Foto
                                                        </button>
                                                    @endif
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Update Username -->
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="section-header mb-3">
                                            <i class="bi bi-person-badge text-primary me-2"></i>
                                            <h2 class="h5 mb-0 fw-semibold d-inline">Username</h2>
                                        </div>
                                        
                                        <form method="POST" action="{{ route('profile.update') }}">
                                            @csrf
                                            @method('PUT')
                                            
                                            <div class="mb-3">
                                                <label for="username" class="form-label">Username</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="bi bi-at text-muted"></i></span>
                                                    <input type="text" id="username" name="username" 
                                                           value="{{ old('username', $user->username) }}" 
                                                           class="form-control" autocomplete="username">
                                                </div>
                                                @error('username')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="bi bi-save me-1"></i> Perbarui Username
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Kanan (Email, Password, Hapus) -->
                            <div class="col-md-7">
                                <!-- Form Update Email -->
                                <div class="card mb-4 border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="section-header mb-3">
                                            <i class="bi bi-envelope text-primary me-2"></i>
                                            <h2 class="h5 mb-0 fw-semibold d-inline">Alamat Email</h2>
                                        </div>
                                        
                                        <form method="POST" action="{{ route('profile.email.update') }}">
                                            @csrf
                                            @method('PUT')
                                            
                                            <div class="mb-3">
                                                <label for="current_password_for_email" class="form-label">Password Saat Ini</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                                    <input type="password" id="current_password_for_email" 
                                                           name="current_password_for_email" 
                                                           class="form-control" placeholder="Masukkan password saat ini"
                                                           autocomplete="new-password"> <!-- Mencegah pengisian otomatis -->
                                                </div>
                                                @error('current_password_for_email')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email Baru</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="bi bi-envelope-at text-muted"></i></span>
                                                    <input type="email" id="email" name="email" 
                                                           value="{{ old('email', $user->email) }}" 
                                                           class="form-control" placeholder="Masukkan email baru"
                                                           autocomplete="email">
                                                </div>
                                                @error('email')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="bi bi-save me-1"></i> Perbarui Email
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Form Update Password -->
                                <div class="card mb-4 border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="section-header mb-3">
                                            <i class="bi bi-shield-lock text-primary me-2"></i>
                                            <h2 class="h5 mb-0 fw-semibold d-inline">Password</h2>
                                        </div>
                                        
                                        <form method="POST" action="{{ route('profile.password.update') }}">
                                            @csrf
                                            @method('PUT')
                                            
                                            <div class="mb-3">
                                                <label for="current_password" class="form-label">Password Saat Ini</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                                    <input type="password" id="current_password" name="current_password" 
                                                           class="form-control" placeholder="Masukkan password saat ini"
                                                           autocomplete="new-password"> <!-- Mencegah pengisian otomatis -->
                                                </div>
                                                @error('current_password')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="password" class="form-label">Password Baru</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>
                                                    <input type="password" id="password" name="password" 
                                                           class="form-control" placeholder="Masukkan password baru"
                                                           autocomplete="new-password">
                                                </div>
                                                @error('password')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="mb-4">
                                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="bi bi-key-fill text-muted"></i></span>
                                                    <input type="password" id="password_confirmation" 
                                                           name="password_confirmation" 
                                                           class="form-control" placeholder="Konfirmasi password baru"
                                                           autocomplete="new-password">
                                                </div>
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="bi bi-save me-1"></i> Perbarui Password
                                            </button>
                                        </form>
                                    </div>
                                </div>

<!-- Bagian Penghapusan Akun -->
<div class="card border-danger border-2">
    <div class="card-body p-4">
        <div class="section-header mb-3">
            <i class="bi bi-exclamation-triangle text-danger me-2"></i>
            <h2 class="h5 mb-0 fw-semibold text-danger d-inline">Hapus Akun</h2>
        </div>
        
        <p class="small text-muted mb-3">Setelah akun dihapus, semua data dan resource akan dihapus secara permanen. Harap pastikan.</p>
        
        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun Anda secara permanen?');">
            @csrf
            @method('DELETE')
            
            <div class="mb-3">
                <label for="password_for_delete" class="form-label">Password Saat Ini</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" id="password_for_delete" 
                           name="password_for_delete" 
                           class="form-control" placeholder="Masukkan password Anda"
                           autocomplete="new-password">
                </div>
                @error('password_for_delete')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-trash3 me-1"></i> Hapus Akun
            </button>
        </form>
    </div>
</div>


</x-layout>

<style>
    .profile-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
    }
    
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }
    
    .section-header {
        border-bottom: 1px solid #eee;
        padding-bottom: 0.5rem;
    }
    
    .input-group-text {
        min-width: 45px;
        justify-content: center;
    }
</style>