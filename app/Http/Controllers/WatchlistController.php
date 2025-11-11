<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use App\Models\Anime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WatchlistController extends Controller
{
    public function index()
    {
        $watchlist = Auth::user()->watchlists()
            ->with('anime')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('watchlist.index', compact('watchlist'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'anime_id' => 'required|exists:anime,id'
        ]);

        $user = Auth::user();
        $animeId = $request->anime_id;

        $watchlistItem = Watchlist::where('user_id', $user->id)
            ->where('anime_id', $animeId)
            ->first();

        if ($watchlistItem) {
            $watchlistItem->delete();
            $inWatchlist = false;
        } else {
            Watchlist::create([
                'user_id' => $user->id,
                'anime_id' => $animeId
            ]);
            $inWatchlist = true;
        }

        return response()->json([
            'success' => true,
            'in_watchlist' => $inWatchlist,
            'message' => $inWatchlist ? 'Added to watchlist' : 'Removed from watchlist'
        ]);
    }
}