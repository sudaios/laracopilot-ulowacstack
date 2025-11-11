<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AnimeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $genre = $request->get('genre', '');
        $sort = $request->get('sort', 'popular');
        $page = $request->get('page', 1);
        $perPage = 12;
        
        // Cache key based on search parameters
        $cacheKey = "anime_list_{$search}_{$genre}_{$sort}_{$page}";
        
        $data = Cache::remember($cacheKey, 900, function () use ($search, $genre, $sort, $page, $perPage) {
            // Simulate database query with eager loading
            $allAnime = $this->getAllAnimeData();
            
            // Filter by search
            if ($search) {
                $allAnime = array_filter($allAnime, function($anime) use ($search) {
                    return stripos($anime['title'], $search) !== false || 
                           stripos($anime['description'], $search) !== false;
                });
            }
            
            // Filter by genre
            if ($genre) {
                $allAnime = array_filter($allAnime, function($anime) use ($genre) {
                    return stripos($anime['genre'], $genre) !== false;
                });
            }
            
            // Sort anime
            switch ($sort) {
                case 'rating':
                    usort($allAnime, function($a, $b) {
                        return $b['rating'] <=> $a['rating'];
                    });
                    break;
                case 'year':
                    usort($allAnime, function($a, $b) {
                        return $b['year'] <=> $a['year'];
                    });
                    break;
                case 'title':
                    usort($allAnime, function($a, $b) {
                        return strcmp($a['title'], $b['title']);
                    });
                    break;
                default: // popular
                    usort($allAnime, function($a, $b) {
                        return $b['views'] <=> $a['views'];
                    });
                    break;
            }
            
            // Pagination
            $total = count($allAnime);
            $totalPages = ceil($total / $perPage);
            $offset = ($page - 1) * $perPage;
            $anime = array_slice($allAnime, $offset, $perPage);
            
            return [
                'anime' => $anime,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                    'per_page' => $perPage,
                    'total' => $total,
                    'has_prev' => $page > 1,
                    'has_next' => $page < $totalPages,
                    'prev_page' => $page > 1 ? $page - 1 : null,
                    'next_page' => $page < $totalPages ? $page + 1 : null
                ]
            ];
        });
        
        $genres = [
            'Action', 'Adventure', 'Comedy', 'Drama', 'Fantasy', 'Horror',
            'Mystery', 'Romance', 'Sci-Fi', 'Slice of Life', 'Sports', 'Supernatural'
        ];
        
        return view('anime.index', array_merge($data, [
            'genres' => $genres,
            'current_search' => $search,
            'current_genre' => $genre,
            'current_sort' => $sort
        ]));
    }
    
    public function show($id)
    {
        // Cache anime details for 1 hour
        $anime = Cache::remember("anime_detail_{$id}", 3600, function () use ($id) {
            $allAnime = $this->getAllAnimeData();
            return collect($allAnime)->firstWhere('id', (int)$id);
        });
        
        if (!$anime) {
            abort(404);
        }
        
        // Get episodes for this anime
        $episodes = $this->getAnimeEpisodes($id);
        
        return view('anime.show', [
            'anime' => $anime,
            'episodes' => $episodes
        ]);
    }
    
    public function episode($animeId, $episodeNumber)
    {
        // Cache episode data
        $cacheKey = "episode_{$animeId}_{$episodeNumber}";
        $data = Cache::remember($cacheKey, 3600, function () use ($animeId, $episodeNumber) {
            $anime = collect($this->getAllAnimeData())->firstWhere('id', (int)$animeId);
            if (!$anime) return null;
            
            $episodes = $this->getAnimeEpisodes($animeId);
            $episode = collect($episodes)->firstWhere('episode_number', (int)$episodeNumber);
            
            return ['anime' => $anime, 'episode' => $episode, 'episodes' => $episodes];
        });
        
        if (!$data || !$data['episode']) {
            abort(404);
        }
        
        return view('anime.episode', $data);
    }
    
    private function getAllAnimeData()
    {
        return [
            [
                'id' => 1,
                'title' => 'Attack on Titan: Final Season',
                'description' => 'The epic conclusion to humanity\'s fight against the Titans reaches its climactic end with shocking revelations about the true nature of the world.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                'rating' => 9.2,
                'year' => 2023,
                'episodes' => 28,
                'status' => 'Completed',
                'genre' => 'Action, Drama, Fantasy, Military',
                'studio' => 'MAPPA',
                'views' => 2456789
            ],
            [
                'id' => 2,
                'title' => 'Demon Slayer: Swordsmith Village',
                'description' => 'Tanjiro and his friends journey to the mysterious Swordsmith Village where they encounter new allies and face powerful demons.',
                'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                'rating' => 9.0,
                'year' => 2023,
                'episodes' => 11,
                'status' => 'Completed',
                'genre' => 'Action, Supernatural, Historical, Shounen',
                'studio' => 'Ufotable',
                'views' => 1987654
            ],
            [
                'id' => 3,
                'title' => 'Jujutsu Kaisen Season 2',
                'description' => 'The Shibuya Incident arc brings intense battles and shocking revelations as Yuji and his friends face their greatest challenge yet.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                'rating' => 8.9,
                'year' => 2023,
                'episodes' => 23,
                'status' => 'Completed',
                'genre' => 'Action, School, Supernatural, Shounen',
                'studio' => 'MAPPA',
                'views' => 1876543
            ],
            [
                'id' => 4,
                'title' => 'Chainsaw Man',
                'description' => 'Denji becomes the Chainsaw Devil Hunter in this dark supernatural thriller filled with gore, humor, and unexpected emotions.',
                'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                'rating' => 8.8,
                'year' => 2022,
                'episodes' => 12,
                'status' => 'Completed',
                'genre' => 'Action, Supernatural, Gore, Shounen',
                'studio' => 'MAPPA',
                'views' => 1654321
            ],
            [
                'id' => 5,
                'title' => 'Spy x Family Part 2',
                'description' => 'The Forger family continues their hilarious and heartwarming adventures as they navigate their fake family life while hiding their true identities.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                'rating' => 8.7,
                'year' => 2022,
                'episodes' => 13,
                'status' => 'Completed',
                'genre' => 'Comedy, Action, Family, Shounen',
                'studio' => 'Wit Studio, CloverWorks',
                'views' => 1543210
            ],
            [
                'id' => 6,
                'title' => 'My Hero Academia Season 6',
                'description' => 'The Paranormal Liberation War brings heroes and villains to their limits in the most intense season yet.',
                'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                'rating' => 8.6,
                'year' => 2022,
                'episodes' => 25,
                'status' => 'Completed',
                'genre' => 'Action, School, Superhero, Shounen',
                'studio' => 'Bones',
                'views' => 1432109
            ],
            [
                'id' => 7,
                'title' => 'One Piece: Wano Arc',
                'description' => 'Luffy and the Straw Hats face their greatest challenge in the Land of Wano as they attempt to liberate the country from Kaido.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                'rating' => 9.1,
                'year' => 2023,
                'episodes' => 120,
                'status' => 'Ongoing',
                'genre' => 'Action, Adventure, Comedy, Shounen',
                'studio' => 'Toei Animation',
                'views' => 3456789
            ],
            [
                'id' => 8,
                'title' => 'Tokyo Revengers Season 2',
                'description' => 'Takemichi continues his time-traveling mission to save his friends and change the future of the Tokyo Manji Gang.',
                'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                'rating' => 8.5,
                'year' => 2023,
                'episodes' => 13,
                'status' => 'Completed',
                'genre' => 'Drama, Supernatural, Delinquents, Shounen',
                'studio' => 'Liden Films',
                'views' => 1321098
            ],
            [
                'id' => 9,
                'title' => 'Mob Psycho 100 III',
                'description' => 'Mob\'s psychic powers reach new heights as he faces his greatest emotional and supernatural challenges in the series finale.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                'rating' => 9.3,
                'year' => 2022,
                'episodes' => 12,
                'status' => 'Completed',
                'genre' => 'Action, Comedy, Supernatural, Shounen',
                'studio' => 'Bones',
                'views' => 1210987
            ],
            [
                'id' => 10,
                'title' => 'Bleach: Thousand-Year Blood War',
                'description' => 'Ichigo returns in the final arc of Bleach as the Soul Society faces its greatest threat from the Quincy army.',
                'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                'rating' => 8.9,
                'year' => 2022,
                'episodes' => 13,
                'status' => 'Ongoing',
                'genre' => 'Action, Supernatural, Shounen',
                'studio' => 'Pierrot',
                'views' => 1567890
            ],
            [
                'id' => 11,
                'title' => 'Kaguya-sama: Love is War - Ultra Romantic',
                'description' => 'The romantic comedy reaches new heights as Kaguya and Miyuki\'s relationship takes unexpected turns.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                'rating' => 8.8,
                'year' => 2022,
                'episodes' => 12,
                'status' => 'Completed',
                'genre' => 'Comedy, Romance, School, Seinen',
                'studio' => 'A-1 Pictures',
                'views' => 987654
            ],
            [
                'id' => 12,
                'title' => 'Violet Evergarden: The Movie',
                'description' => 'The beautiful conclusion to Violet\'s journey as she discovers the true meaning of love and loss.',
                'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                'rating' => 9.0,
                'year' => 2020,
                'episodes' => 1,
                'status' => 'Movie',
                'genre' => 'Drama, Fantasy, Military',
                'studio' => 'Kyoto Animation',
                'views' => 876543
            ]
        ];
    }
    
    private function getAnimeEpisodes($animeId)
    {
        // Sample episodes data
        $episodesCount = [1 => 28, 2 => 11, 3 => 23, 4 => 12, 5 => 13, 6 => 25, 7 => 120, 8 => 13, 9 => 12, 10 => 13, 11 => 12, 12 => 1];
        $count = $episodesCount[$animeId] ?? 12;
        
        $episodes = [];
        for ($i = 1; $i <= $count; $i++) {
            $episodes[] = [
                'episode_number' => $i,
                'title' => "Episode {$i}",
                'description' => "Description for episode {$i}",
                'duration' => '24:' . str_pad(rand(10, 59), 2, '0', STR_PAD_LEFT),
                'thumbnail' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=600&h=300&fit=crop',
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
                'release_date' => now()->subDays(rand(1, 30))->format('M d, Y'),
                'views' => rand(10000, 500000)
            ];
        }
        
        return $episodes;
    }
}