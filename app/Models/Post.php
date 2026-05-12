<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'mood',
        'is_anonymous',
        'support_count',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}