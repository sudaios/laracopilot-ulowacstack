<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_anime' => 1247,
            'total_episodes' => 15680,
            'total_users' => 45230,
            'total_views' => 2456789,
            'monthly_revenue' => 125400,
            'active_users_today' => 3420
        ];
        
        $recent_anime = [
            ['id' => 1, 'title' => 'Attack on Titan Final', 'episodes' => 28, 'status' => 'Completed', 'rating' => 9.2],
            ['id' => 2, 'title' => 'Demon Slayer Village', 'episodes' => 11, 'status' => 'Completed', 'rating' => 9.0],
            ['id' => 3, 'title' => 'Jujutsu Kaisen S2', 'episodes' => 23, 'status' => 'Ongoing', 'rating' => 8.9]
        ];
        
        $recent_users = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'joined' => '2 hours ago'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'joined' => '5 hours ago'],
            ['name' => 'Mike Wilson', 'email' => 'mike@example.com', 'joined' => '1 day ago']
        ];
        
        return view('admin.dashboard', compact('stats', 'recent_anime', 'recent_users'));
    }
    
    public function animeIndex(Request $request)
    {
        $search = $request->get('search', '');
        $page = $request->get('page', 1);
        $perPage = 10;
        
        // Simulate paginated anime data
        $allAnime = $this->getAllAnimeData();
        
        if ($search) {
            $allAnime = array_filter($allAnime, function($anime) use ($search) {
                return stripos($anime['title'], $search) !== false;
            });
        }
        
        $total = count($allAnime);
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        $anime = array_slice($allAnime, $offset, $perPage);
        
        $pagination = [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'per_page' => $perPage,
            'total' => $total,
            'has_prev' => $page > 1,
            'has_next' => $page < $totalPages,
            'prev_page' => $page > 1 ? $page - 1 : null,
            'next_page' => $page < $totalPages ? $page + 1 : null
        ];
        
        return view('admin.anime.index', compact('anime', 'pagination', 'search'));
    }
    
    public function animeCreate()
    {
        return view('admin.anime.create');
    }
    
    public function animeStore(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'genre' => 'required',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'episodes' => 'required|integer|min:1',
            'rating' => 'required|numeric|min:0|max:10',
            'image_url' => 'required|url'
        ]);
        
        // Simulate storing anime
        return redirect()->route('admin.anime.index')->with('success', 'Anime "' . $request->title . '" created successfully!');
    }
    
    public function episodesIndex(Request $request)
    {
        $search = $request->get('search', '');
        $page = $request->get('page', 1);
        $perPage = 15;
        
        // Simulate episode data
        $allEpisodes = $this->getAllEpisodesData();
        
        if ($search) {
            $allEpisodes = array_filter($allEpisodes, function($episode) use ($search) {
                return stripos($episode['anime_title'], $search) !== false || 
                       stripos($episode['title'], $search) !== false;
            });
        }
        
        $total = count($allEpisodes);
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        $episodes = array_slice($allEpisodes, $offset, $perPage);
        
        $pagination = [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'per_page' => $perPage,
            'total' => $total,
            'has_prev' => $page > 1,
            'has_next' => $page < $totalPages,
            'prev_page' => $page > 1 ? $page - 1 : null,
            'next_page' => $page < $totalPages ? $page + 1 : null
        ];
        
        return view('admin.episodes.index', compact('episodes', 'pagination', 'search'));
    }
    
    public function adsIndex()
    {
        $ads = [
            [
                'id' => 1,
                'name' => 'Header Banner',
                'type' => 'header_ad',
                'content' => '<div class="text-center"><a href="#" class="text-blue-400 hover:text-blue-300">Premium Anime Subscription - 50% Off!</a></div>',
                'status' => 'active',
                'created_at' => '2024-01-15'
            ],
            [
                'id' => 2,
                'name' => 'Footer Promotion',
                'type' => 'footer_ad',
                'content' => '<div class="text-center"><img src="https://via.placeholder.com/728x90/4F46E5/FFFFFF?text=Anime+Merchandise+Store" alt="Merchandise Ad" class="mx-auto rounded"></div>',
                'status' => 'active',
                'created_at' => '2024-01-14'
            ],
            [
                'id' => 3,
                'name' => 'Player Overlay',
                'type' => 'player_overlay_ad',
                'content' => '<div class="text-center"><p class="text-white mb-2">Enjoying the show?</p><button class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded text-white">Subscribe for Ad-Free!</button></div>',
                'status' => 'active',
                'created_at' => '2024-01-13'
            ]
        ];
        
        return view('admin.ads.index', compact('ads'));
    }
    
    public function adCreate()
    {
        return view('admin.ads.create');
    }
    
    public function adStore(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'type' => 'required|in:header_ad,footer_ad,player_overlay_ad',
            'content' => 'required',
            'status' => 'required|in:active,inactive'
        ]);
        
        return redirect()->route('admin.ads.index')->with('success', 'Ad "' . $request->name . '" created successfully!');
    }
    
    public function getAds()
    {
        // Return cached ad data for frontend
        return Cache::remember('active_ads', 300, function () {
            return [
                'header_ad' => [
                    'content' => '<div class="text-center"><a href="#" class="text-blue-400 hover:text-blue-300 text-sm">🎉 Premium Anime Subscription - 50% Off This Month! <strong>Get Started</strong></a></div>'
                ],
                'footer_ad' => [
                    'content' => '<div class="text-center"><img src="https://via.placeholder.com/728x90/4F46E5/FFFFFF?text=Anime+Merchandise+Store+-+Shop+Now" alt="Merchandise Ad" class="mx-auto rounded-lg shadow-lg"></div>'
                ],
                'player_overlay_ad' => [
                    'content' => '<div class="text-center"><p class="text-white mb-2 text-sm">Enjoying ad-free anime?</p><button class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 px-4 py-2 rounded-lg text-white text-sm transition-all duration-300">Subscribe Premium!</button></div>'
                ]
            ];
        });
    }
    
    public function users()
    {
        $users = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'joined' => '2024-01-15', 'status' => 'Active', 'watchlist_count' => 25],
            ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'joined' => '2024-01-14', 'status' => 'Active', 'watchlist_count' => 18],
            ['id' => 3, 'name' => 'Mike Wilson', 'email' => 'mike@example.com', 'joined' => '2024-01-13', 'status' => 'Inactive', 'watchlist_count' => 7],
            ['id' => 4, 'name' => 'Sarah Johnson', 'email' => 'sarah@example.com', 'joined' => '2024-01-12', 'status' => 'Active', 'watchlist_count' => 42],
            ['id' => 5, 'name' => 'David Brown', 'email' => 'david@example.com', 'joined' => '2024-01-11', 'status' => 'Active', 'watchlist_count' => 31]
        ];
        
        return view('admin.users', compact('users'));
    }
    
    public function settings()
    {
        $settings = [
            'site_name' => 'AnimeStream',
            'site_description' => 'Your ultimate destination for streaming anime',
            'maintenance_mode' => false,
            'user_registration' => true,
            'email_notifications' => true,
            'cache_duration' => 30,
            'max_upload_size' => 100,
            'supported_video_formats' => ['mp4', 'webm', 'avi']
        ];
        
        return view('admin.settings', compact('settings'));
    }
    
    private function getAllAnimeData()
    {
        return [
            ['id' => 1, 'title' => 'Attack on Titan: Final Season', 'episodes' => 28, 'status' => 'Completed', 'rating' => 9.2, 'year' => 2023, 'genre' => 'Action, Drama', 'views' => 2456789],
            ['id' => 2, 'title' => 'Demon Slayer: Swordsmith Village', 'episodes' => 11, 'status' => 'Completed', 'rating' => 9.0, 'year' => 2023, 'genre' => 'Action, Supernatural', 'views' => 1987654],
            ['id' => 3, 'title' => 'Jujutsu Kaisen Season 2', 'episodes' => 23, 'status' => 'Ongoing', 'rating' => 8.9, 'year' => 2023, 'genre' => 'Action, School', 'views' => 1876543],
            ['id' => 4, 'title' => 'Chainsaw Man', 'episodes' => 12, 'status' => 'Completed', 'rating' => 8.8, 'year' => 2022, 'genre' => 'Action, Supernatural', 'views' => 1654321],
            ['id' => 5, 'title' => 'Spy x Family Part 2', 'episodes' => 13, 'status' => 'Completed', 'rating' => 8.7, 'year' => 2022, 'genre' => 'Comedy, Action', 'views' => 1543210],
            ['id' => 6, 'title' => 'My Hero Academia Season 6', 'episodes' => 25, 'status' => 'Completed', 'rating' => 8.6, 'year' => 2022, 'genre' => 'Action, School', 'views' => 1432109],
            ['id' => 7, 'title' => 'One Piece: Wano Arc', 'episodes' => 120, 'status' => 'Ongoing', 'rating' => 9.1, 'year' => 2023, 'genre' => 'Action, Adventure', 'views' => 3456789],
            ['id' => 8, 'title' => 'Tokyo Revengers Season 2', 'episodes' => 13, 'status' => 'Completed', 'rating' => 8.5, 'year' => 2023, 'genre' => 'Drama, Supernatural', 'views' => 1321098],
            ['id' => 9, 'title' => 'Mob Psycho 100 III', 'episodes' => 12, 'status' => 'Completed', 'rating' => 9.3, 'year' => 2022, 'genre' => 'Action, Comedy', 'views' => 1210987],
            ['id' => 10, 'title' => 'Bleach: Thousand-Year Blood War', 'episodes' => 13, 'status' => 'Ongoing', 'rating' => 8.9, 'year' => 2022, 'genre' => 'Action, Supernatural', 'views' => 1567890],
            ['id' => 11, 'title' => 'Kaguya-sama: Love is War', 'episodes' => 12, 'status' => 'Completed', 'rating' => 8.8, 'year' => 2022, 'genre' => 'Comedy, Romance', 'views' => 987654],
            ['id' => 12, 'title' => 'Violet Evergarden: The Movie', 'episodes' => 1, 'status' => 'Movie', 'rating' => 9.0, 'year' => 2020, 'genre' => 'Drama, Fantasy', 'views' => 876543]
        ];
    }
    
    private function getAllEpisodesData()
    {
        $episodes = [];
        $animeData = $this->getAllAnimeData();
        
        foreach ($animeData as $anime) {
            for ($i = 1; $i <= min($anime['episodes'], 5); $i++) {
                $episodes[] = [
                    'id' => ($anime['id'] * 100) + $i,
                    'anime_id' => $anime['id'],
                    'anime_title' => $anime['title'],
                    'episode_number' => $i,
                    'title' => "Episode {$i}",
                    'duration' => rand(20, 28) . ':' . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT),
                    'views' => rand(10000, 500000),
                    'status' => 'Published',
                    'created_at' => now()->subDays(rand(1, 30))->format('M d, Y')
                ];
            }
        }
        
        return $episodes;
    }
}