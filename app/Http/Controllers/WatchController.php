<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Episode;
use App\Models\WatchProgress;
use App\Models\BrokenReport;

class WatchController extends Controller
{
    public function show(Episode $episode)
    {
        $anime = $episode->anime;
        $episodes = $anime->episodes()->orderBy('sort_order')->get();
        
        $watchProgress = null;
        $nextEpisode = null;
        $isInWatchlist = false;

        if (Auth::check()) {
            $user = Auth::user();
            $watchProgress = $user->watchProgress()->where('episode_id', $episode->id)->first();
            $isInWatchlist = $user->watchlists()->where('anime_id', $anime->id)->exists();
            
            // Find next episode
            $currentIndex = $episodes->search(function ($ep) use ($episode) {
                return $ep->id === $episode->id;
            });
            
            if ($currentIndex !== false && $currentIndex < $episodes->count() - 1) {
                $nextEpisode = $episodes[$currentIndex + 1];
            }
        }

        return view('watch.show', compact('episode', 'anime', 'episodes', 'watchProgress', 'nextEpisode', 'isInWatchlist'));
    }

    public function updateProgress(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'episode_id' => 'required|exists:episodes,id',
            'watch_time' => 'required|integer|min:0',
            'total_time' => 'required|integer|min:1'
        ]);

        $user = Auth::user();
        $completed = $request->watch_time >= ($request->total_time * 0.8); // 80% completion

        WatchProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'episode_id' => $request->episode_id
            ],
            [
                'watch_time' => $request->watch_time,
                'total_time' => $request->total_time,
                'completed' => $completed
            ]
        );

        return response()->json(['success' => true, 'completed' => $completed]);
    }

    public function reportBroken(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'episode_id' => 'required|exists:episodes,id',
            'description' => 'nullable|string|max:1000'
        ]);

        BrokenReport::create([
            'user_id' => Auth::id(),
            'episode_id' => $request->episode_id,
            'description' => $request->description
        ]);

        return response()->json(['success' => true, 'message' => 'Report submitted successfully!']);
    }

    public function download(Episode $episode)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!$episode->anime->allow_download) {
            return back()->with('error', 'Download not allowed for this anime.');
        }

        // In a real implementation, this would stream the video file
        return response()->json([
            'success' => true,
            'download_url' => $episode->video_url,
            'filename' => $episode->anime->title . ' - Episode ' . $episode->episode_number . '.mp4'
        ]);
    }
}