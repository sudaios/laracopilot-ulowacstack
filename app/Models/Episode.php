<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    use HasFactory;

    protected $fillable = [
        'anime_id',
        'episode_number',
        'title',
        'description',
        'video_url',
        'preview_url',
        'subtitle_url',
        'duration',
    ];

    protected $casts = [
        'episode_number' => 'integer',
        'duration' => 'integer',
    ];

    public function anime()
    {
        return $this->belongsTo(Anime::class);
    }

    public function watchHistories()
    {
        return $this->hasMany(WatchHistory::class);
    }

    public function nextEpisode()
    {
        return $this->where('anime_id', $this->anime_id)
            ->where('episode_number', $this->episode_number + 1)
            ->first();
    }

    public function previousEpisode()
    {
        return $this->where('anime_id', $this->anime_id)
            ->where('episode_number', $this->episode_number - 1)
            ->first();
    }
}