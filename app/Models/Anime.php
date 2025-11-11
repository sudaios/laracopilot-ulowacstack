<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Anime extends Model
{
    use HasFactory;

    protected $table = 'anime';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'poster',
        'banner',
        'total_episodes',
        'status',
        'release_year',
        'studio',
        'rating',
        'mal_id',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'release_year' => 'integer',
        'total_episodes' => 'integer',
        'mal_id' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($anime) {
            if (empty($anime->slug)) {
                $anime->slug = Str::slug($anime->title);
            }
        });
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    public function watchHistories()
    {
        return $this->hasMany(WatchHistory::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}