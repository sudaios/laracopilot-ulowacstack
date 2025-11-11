<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ApiSyncController extends Controller
{
    public function manualSync(Request $request)
    {
        try {
            $this->syncPopularAnime();
            return response()->json([
                'success' => true,
                'message' => 'Sync completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ]);
        }
    }

    private function syncPopularAnime()
    {
        $response = Http::get('https://api.jikan.moe/v4/top/anime', [
            'limit' => 10
        ]);

        if (!$response->successful()) {
            throw new \Exception('Failed to fetch anime data from Jikan API');
        }

        $animeList = $response->json()['data'];

        foreach ($animeList as $animeData) {
            $this->createOrUpdateAnime($animeData);
            sleep(1); // Rate limiting
        }
    }

    private function createOrUpdateAnime($animeData)
    {
        $anime = Anime::updateOrCreate(
            ['mal_id' => $animeData['mal_id']],
            [
                'title' => $animeData['title'],
                'slug' => Str::slug($animeData['title']),
                'description' => $animeData['synopsis'] ?? '',
                'poster' => $animeData['images']['jpg']['image_url'] ?? null,
                'banner' => $animeData['images']['jpg']['large_image_url'] ?? null,
                'total_episodes' => $animeData['episodes'] ?? 0,
                'status' => $this->mapStatus($animeData['status']),
                'release_year' => $animeData['year'],
                'studio' => $animeData['studios'][0]['name'] ?? null,
                'rating' => $animeData['score'] ?? 0,
            ]
        );

        // Sync genres
        if (isset($animeData['genres'])) {
            $genreIds = [];
            foreach ($animeData['genres'] as $genreData) {
                $genre = Genre::firstOrCreate(
                    ['name' => $genreData['name']],
                    ['slug' => Str::slug($genreData['name'])]
                );
                $genreIds[] = $genre->id;
            }
            $anime->genres()->sync($genreIds);
        }

        // Create sample episodes if anime is new
        if ($anime->wasRecentlyCreated && $anime->total_episodes > 0) {
            $this->createSampleEpisodes($anime);
        }
    }

    private function mapStatus($status)
    {
        return match(strtolower($status)) {
            'finished airing' => 'completed',
            'currently airing' => 'ongoing',
            'not yet aired' => 'upcoming',
            default => 'ongoing'
        };
    }

    private function createSampleEpisodes($anime)
    {
        $episodeCount = min($anime->total_episodes, 12); // Create max 12 sample episodes

        for ($i = 1; $i <= $episodeCount; $i++) {
            Episode::create([
                'anime_id' => $anime->id,
                'episode_number' => $i,
                'title' => "Episode {$i}",
                'description' => "Episode {$i} of {$anime->title}",
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
                'preview_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
                'subtitle_url' => null,
                'duration' => 1440 // 24 minutes in seconds
            ]);
        }
    }
}