<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Cache homepage data for 30 minutes to reduce database load
        $data = Cache::remember('homepage_data', 1800, function () {
            return [
                'stats' => [
                    'total_anime' => 15420,
                    'total_episodes' => 124680,
                    'total_users' => 89234,
                    'total_views' => 12456789
                ],
                
                'featured_anime' => [
                    [
                        'id' => 1,
                        'title' => 'Attack on Titan: Final Season',
                        'description' => 'The epic conclusion to humanity\'s fight against the Titans reaches its climactic end.',
                        'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                        'rating' => 9.2,
                        'year' => 2023,
                        'episodes' => 28,
                        'genre' => 'Action, Drama, Fantasy'
                    ],
                    [
                        'id' => 2,
                        'title' => 'Demon Slayer: Swordsmith Village',
                        'description' => 'Tanjiro and his friends journey to the Swordsmith Village for new weapons.',
                        'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                        'rating' => 9.0,
                        'year' => 2023,
                        'episodes' => 11,
                        'genre' => 'Action, Supernatural, Historical'
                    ],
                    [
                        'id' => 3,
                        'title' => 'Jujutsu Kaisen Season 2',
                        'description' => 'The Shibuya Incident arc brings intense battles and shocking revelations.',
                        'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                        'rating' => 8.9,
                        'year' => 2023,
                        'episodes' => 23,
                        'genre' => 'Action, School, Supernatural'
                    ],
                    [
                        'id' => 4,
                        'title' => 'Chainsaw Man',
                        'description' => 'Denji becomes the Chainsaw Devil Hunter in this dark supernatural thriller.',
                        'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                        'rating' => 8.8,
                        'year' => 2022,
                        'episodes' => 12,
                        'genre' => 'Action, Supernatural, Gore'
                    ],
                    [
                        'id' => 5,
                        'title' => 'Spy x Family Part 2',
                        'description' => 'The Forger family continues their hilarious and heartwarming adventures.',
                        'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                        'rating' => 8.7,
                        'year' => 2022,
                        'episodes' => 13,
                        'genre' => 'Comedy, Action, Family'
                    ],
                    [
                        'id' => 6,
                        'title' => 'My Hero Academia Season 6',
                        'description' => 'The Paranormal Liberation War brings heroes and villains to their limits.',
                        'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                        'rating' => 8.6,
                        'year' => 2022,
                        'episodes' => 25,
                        'genre' => 'Action, School, Superhero'
                    ],
                    [
                        'id' => 7,
                        'title' => 'One Piece: Wano Arc',
                        'description' => 'Luffy and the Straw Hats face their greatest challenge in the Land of Wano.',
                        'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop',
                        'rating' => 9.1,
                        'year' => 2023,
                        'episodes' => 120,
                        'genre' => 'Action, Adventure, Comedy'
                    ],
                    [
                        'id' => 8,
                        'title' => 'Tokyo Revengers Season 2',
                        'description' => 'Takemichi continues his time-traveling mission to save his friends.',
                        'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=400&h=600&fit=crop',
                        'rating' => 8.5,
                        'year' => 2023,
                        'episodes' => 13,
                        'genre' => 'Drama, Supernatural, Delinquents'
                    ]
                ],
                
                'genres' => [
                    ['name' => 'Action', 'icon' => '⚔️', 'count' => 2340],
                    ['name' => 'Romance', 'icon' => '💕', 'count' => 1890],
                    ['name' => 'Comedy', 'icon' => '😂', 'count' => 1560],
                    ['name' => 'Drama', 'icon' => '🎭', 'count' => 1420],
                    ['name' => 'Fantasy', 'icon' => '🧙‍♂️', 'count' => 1380],
                    ['name' => 'Adventure', 'icon' => '🗺️', 'count' => 1290],
                    ['name' => 'Sci-Fi', 'icon' => '🚀', 'count' => 890],
                    ['name' => 'Horror', 'icon' => '👻', 'count' => 670],
                    ['name' => 'Mystery', 'icon' => '🕵️', 'count' => 580],
                    ['name' => 'Slice of Life', 'icon' => '🌸', 'count' => 1120],
                    ['name' => 'Sports', 'icon' => '⚽', 'count' => 450],
                    ['name' => 'Mecha', 'icon' => '🤖', 'count' => 380]
                ],
                
                'latest_episodes' => [
                    [
                        'anime_id' => 1,
                        'anime_title' => 'Attack on Titan: Final Season',
                        'title' => 'The Battle of Heaven and Earth',
                        'episode_number' => 28,
                        'thumbnail' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=600&h=300&fit=crop',
                        'duration' => '24:15',
                        'release_date' => '2 hours ago',
                        'views' => 245680
                    ],
                    [
                        'anime_id' => 2,
                        'anime_title' => 'Demon Slayer: Swordsmith Village',
                        'title' => 'A Secret Shared Only by Swordsmen',
                        'episode_number' => 11,
                        'thumbnail' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=600&h=300&fit=crop',
                        'duration' => '23:45',
                        'release_date' => '1 day ago',
                        'views' => 189340
                    ],
                    [
                        'anime_id' => 3,
                        'anime_title' => 'Jujutsu Kaisen Season 2',
                        'title' => 'Shibuya Incident - Gate, Close',
                        'episode_number' => 23,
                        'thumbnail' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=600&h=300&fit=crop',
                        'duration' => '24:30',
                        'release_date' => '3 days ago',
                        'views' => 167890
                    ],
                    [
                        'anime_id' => 5,
                        'anime_title' => 'Spy x Family Part 2',
                        'title' => 'The Pastry of Knowledge',
                        'episode_number' => 13,
                        'thumbnail' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=600&h=300&fit=crop',
                        'duration' => '23:20',
                        'release_date' => '5 days ago',
                        'views' => 134560
                    ],
                    [
                        'anime_id' => 7,
                        'anime_title' => 'One Piece: Wano Arc',
                        'title' => 'Luffy\'s Peak - Attained! Gear 5',
                        'episode_number' => 1071,
                        'thumbnail' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=600&h=300&fit=crop',
                        'duration' => '23:50',
                        'release_date' => '1 week ago',
                        'views' => 298760
                    ],
                    [
                        'anime_id' => 8,
                        'anime_title' => 'Tokyo Revengers Season 2',
                        'title' => 'Christmas Showdown',
                        'episode_number' => 13,
                        'thumbnail' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=600&h=300&fit=crop',
                        'duration' => '23:40',
                        'release_date' => '1 week ago',
                        'views' => 112340
                    ]
                ]
            ];
        });
        
        return view('welcome', $data);
    }
}