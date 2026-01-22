<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    protected $fillable = ['titulo','user_id', 'descripcion', 'likes'];

    protected $casts = ['created_at' => 'datetime'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function userLikes()
    {
        return $this->belongsToMany(User::class);
    }
}
