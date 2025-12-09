<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'cover_image',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getCoverUrlAttribute(): string
    {
        $cover = $this->cover_image;

        if (empty($cover)) {
            return 'https://placehold.co/150x220?text=NoCover';
        }

        if (Str::startsWith($cover, ['http://', 'https://'])) {
            return $cover;
        }

        if (Str::startsWith($cover, ['img/', '/img/'])) {
            return asset(ltrim($cover, '/'));
        }
        return asset('img/' . $cover);
    }
}
