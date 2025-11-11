<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Anime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EpisodeController extends Controller
{
    public function show(Anime $anime, Episode $episode)
    {
        if ($episode->anime_id !== $anime->id) {
            abort(404);
        }

        $nextEpisode = $episode->nextEpisode();
        $previousEpisode = $episode->previousEpisode();
        
        $allEpisodes = $anime->episodes()
            ->orderBy('episode_number')
            ->get();

        $watchProgress = null;
        $inWatchlist = false;

        if (Auth::check()) {
            $watchProgress = Auth::user()->watchHistories()
                ->where('episode_id', $episode->id)
                ->first();
                
            $inWatchlist = Auth::user()->watchlists()
                ->where('anime_id', $anime->id)
                ->exists();
        }

        return view('episodes.show', compact(
            'anime', 
            'episode', 
            'nextEpisode', 
            'previousEpisode', 
            'allEpisodes',
            'watchProgress',
            'inWatchlist'
        ));
    }
}