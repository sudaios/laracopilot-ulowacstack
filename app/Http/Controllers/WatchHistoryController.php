<?php

namespace App\Http\Controllers;

use App\Models\WatchHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WatchHistoryController extends Controller
{
    public function index()
    {
        $watchHistory = Auth::user()->watchHistories()
            ->with(['anime', 'episode'])
            ->orderBy('updated_at', 'desc')
            ->paginate(12);

        return view('watch-history.index', compact('watchHistory'));
    }

    public function track(Request $request)
    {
        $request->validate([
            'episode_id' => 'required|exists:episodes,id',
            'watch_time' => 'required|integer|min:0',
            'completed' => 'boolean'
        ]);

        $user = Auth::user();
        $episode = \App\Models\Episode::findOrFail($request->episode_id);

        WatchHistory::updateOrCreate(
            [
                'user_id' => $user->id,
                'episode_id' => $request->episode_id
            ],
            [
                'anime_id' => $episode->anime_id,
                'watch_time' => $request->watch_time,
                'completed' => $request->completed ?? false
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Watch progress saved'
        ]);
    }
}