<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'profile_picture'
    ];

    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function beritas() : HasMany
    {
        return $this->hasMany(Berita::class);
    }

    public function fasilitas() : HasMany
    {
        return $this->hasMany(Fasilitas::class);
    }

    public function wisatas() : HasMany
    {
        return $this->hasMany(Wisata::class);
    }

    public function umkms() : HasMany
    {
        return $this->hasMany(UMKM::class);
    }

    public function forums() : HasMany
    {
        return $this->hasMany(Forum::class);
    }

    public function komentarForums() : HasMany
    {
        return $this->hasMany(KomentarForum::class);
    }

    public function galleries() : HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function informasis() : HasMany
    {
        return $this->hasMany(Informasi::class);
    }

}
