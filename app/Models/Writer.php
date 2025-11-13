<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Models\Post;

class Writer extends Model
{
    public $fillable = ['name', 'specialization'];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
