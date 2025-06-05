<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarForum extends Model
{
    protected $fillable = [
        'user_id',
        'forum_id',
        'body',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function forum()
    {
        return $this->belongsTo(Forum::class);
    }

}
