<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'body',
        'image',
        'type',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
