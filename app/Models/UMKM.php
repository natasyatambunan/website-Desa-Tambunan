<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UMKM extends Model
{
    use HasFactory;
    protected $table = 'umkms';
    protected $fillable = [
        'title',
        'body',
        'image',
        'type',
        'address',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ulasan()
    {
        return $this->morphMany(Ulasan::class, 'reviewable');
    }

    public function averageRating()
    {
        return $this->ulasan()->avg('rating');
    }
}
