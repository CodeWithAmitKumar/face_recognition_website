<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $table = 'albums';
    protected $primaryKey = 'album_id';

    protected $fillable = [
        'studio_id',
        'customer_id',
        'album_name',
        'cover_image',
    ];

    public function images()
    {
        return $this->hasMany(AlbumImage::class, 'album_id', 'album_id');
    }
}
