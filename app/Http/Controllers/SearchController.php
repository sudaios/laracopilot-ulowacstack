<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index()
    {
        $data = [
            'genres' => [
                'Action', 'Adventure', 'Comedy', 'Drama', 'Fantasy', 
                'Horror', 'Mystery', 'Romance', 'Sci-Fi', 'Slice of Life',
                'Sports', 'Supernatural', 'Thriller', 'Historical', 'School'
            ],
            'years' => range(2024, 1990),
            'statuses' => ['All', 'Ongoing', 'Completed', 'Upcoming'],
            'results' => []
        ];

        return view('search.index', $data);
    }

    public function search(Request $request)
    {
        // Simulate search results
        $all_anime = [
            [
                'id' => 1,
                'title' => 'Demon Slayer: Kimetsu no Yaiba',
                'poster' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=300&h=450&fit=crop',
                'rating' => 9.2,
                'year' => 2023,
                'status' => 'Ongoing',
                'genres' => ['Action', 'Supernatural', 'Historical']
            ],
            [
                'id' => 2,
                'title' => 'Attack on Titan Final Season',
                'poster' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=300&h=450&fit=crop',
                'rating' => 9.5,
                'year' => 2023,
                'status' => 'Completed',
                'genres' => ['Action', 'Drama', 'Fantasy']
            ],
            [
                'id' => 3,
                'title' => 'Jujutsu Kaisen',
                'poster' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=300&h=450&fit=crop',
                'rating' => 8.9,
                'year' => 2023,
                'status' => 'Ongoing',
                'genres' => ['Action', 'School', 'Supernatural']
            ],
            [
                'id' => 7,
                'title' => 'Frieren: Beyond Journey\'s End',
                'poster' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=300&h=450&fit=crop',
                'rating' => 9.3,
                'year' => 2024,
                'status' => 'Ongoing',
                'genres' => ['Adventure', 'Drama', 'Fantasy']
            ],
            [
                'id' => 8,
                'title' => 'Solo Leveling',
                'poster' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=300&h=450&fit=crop',
                'rating' => 8.9,
                'year' => 2024,
                'status' => 'Ongoing',
                'genres' => ['Action', 'Fantasy', 'Supernatural']
            ]
        ];

        // Filter results based on search criteria
        $results = collect($all_anime)->filter(function ($anime) use ($request) {
            $match = true;

            if ($request->query && !str_contains(strtolower($anime['title']), strtolower($request->query))) {
                $match = false;
            }

            if ($request->genre && $request->genre !== 'All' && !in_array($request->genre, $anime['genres'])) {
                $match = false;
            }

            if ($request->year && $request->year !== 'All' && $anime['year'] != $request->year) {
                $match = false;
            }

            if ($request->status && $request->status !== 'All' && $anime['status'] !== $request->status) {
                $match = false;
            }

            return $match;
        })->values()->all();

        $data = [
            'genres' => [
                'Action', 'Adventure', 'Comedy', 'Drama', 'Fantasy', 
                'Horror', 'Mystery', 'Romance', 'Sci-Fi', 'Slice of Life',
                'Sports', 'Supernatural', 'Thriller', 'Historical', 'School'
            ],
            'years' => range(2024, 1990),
            'statuses' => ['All', 'Ongoing', 'Completed', 'Upcoming'],
            'results' => $results,
            'search' => $request->all()
        ];

        return view('search.index', $data);
    }
}