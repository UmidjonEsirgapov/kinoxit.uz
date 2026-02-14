<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Genre extends Model
{
    protected $fillable = ['name', 'slug', 'tmdb_id'];

    public function movies()
    {
        return $this->belongsToMany(Movie::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($genre) {
            if (empty($genre->slug)) {
                $genre->slug = Str::slug($genre->name);
            }
        });
    }
}
