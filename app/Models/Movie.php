<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Movie extends Model
{
    protected $fillable = [
        'title', 'slug', 'poster_path', 'backdrop_path', 'overview',
        'embed_url', 'tmdb_id', 'release_date', 'rating', 'views', 'is_featured',
    ];

    protected $casts = [
        'release_date' => 'date',
        'rating' => 'decimal:1',
        'is_featured' => 'boolean',
    ];

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function getPosterUrlAttribute()
    {
        return $this->poster_path 
            ? 'https://image.tmdb.org/t/p/w500' . $this->poster_path 
            : null;
    }

    public function getBackdropUrlAttribute()
    {
        return $this->backdrop_path 
            ? 'https://image.tmdb.org/t/p/original' . $this->backdrop_path 
            : null;
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($movie) {
            if (empty($movie->slug)) {
                $movie->slug = Str::slug($movie->title);
            }
        });
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
