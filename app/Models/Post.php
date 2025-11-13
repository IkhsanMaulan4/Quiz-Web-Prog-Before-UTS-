<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Writer;

class Post extends Model
{
    protected $fillable = [
        'category_id',
        'writer_id',
        'title',
        'slug',
        'image_path',
        'excerpt',
        'body',
        'published_at'
    ];

    // 2. TAMBAHIN BLOK INI
    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        // 'published_at' akan otomatis diubah jadi Objek Tanggal (Carbon)
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function writer()
    {
        return $this->belongsTo(Writer::class);
    }
}
