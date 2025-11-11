@extends('layouts.app')

@section('title', 'My Dashboard - AniStream')

@section('content')
<!-- Dashboard Header -->
<section class="bg-gradient-to-r from-slate-900 via-purple-900 to-slate-900 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl font-bold text-white">A</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Welcome Back, AnimeUser!</h1>
            <p class="text-xl text-purple-300">Continue your anime journey</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 text-center border border-purple-800/50">
                <div class="text-3xl font-bold text-pink-400 mb-2">47</div>
                <div class="text-purple-300">Anime Watched</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 text-center border border-purple-800/50">
                <div class="text-3xl font-bold text-purple-400 mb-2">23</div>
                <div class="text-purple-300">In Watchlist</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 text-center border border-purple-800/50">
                <div class="text-3xl font-bold text-green-400 mb-2">156</div>
                <div class="text-purple-300">Hours Watched</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 text-center border border-purple-800/50">
                <div class="text-3xl font-bold text-yellow-400 mb-2">8.7</div>
                <div class="text-purple-300">Avg. Rating</div>
            </div>
        </div>
    </div>
</section>

<!-- Continue Watching Section -->
<section class="py-16 bg-slate-900">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-white">Continue Watching</h2>
            <a href="#" onclick="alert('View all coming soon!')" class="text-purple-400 hover:text-purple-300 font-semibold">View All</a>
        </div>

        <!-- Continue Watching Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Continue Card 1 -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl overflow-hidden shadow-2xl border border-purple-800/50">
                <div class="relative">
                    <div class="w-full h-48 bg-gradient-to-br from-purple-600 to-pink-600 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M12 5v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-2 bg-gray-700">
                        <div class="h-full bg-gradient-to-r from-pink-500 to-purple-600" style="width: 65%"></div>
                    </div>
                    <div class="absolute top-4 left-4 bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                        Episode 15
                    </div>
                    <div class="absolute top-4 right-4 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                        65%
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-white mb-2">Attack on Titan</h3>
                    <p class="text-purple-300 text-sm mb-4">8 minutes left • Last watched 2 days ago</p>
                    <a href="{{ route('episode.watch', ['anime' => 1, 'episode' => 15]) }}" class="w-full bg-gradient-to-r from-pink-500 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-pink-600 hover:to-purple-700 transition-all duration-300 block text-center">
                        Continue Watching
                    </a>
                </div>
            </div>

            <!-- Continue Card 2 -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl overflow-hidden shadow-2xl border border-purple-800/50">
                <div class="relative">
                    <div class="w-full h-48 bg-gradient-to-br from-blue-600 to-cyan-600 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-2 bg-gray-700">
                        <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-600" style="width: 30%"></div>
                    </div>
                    <div class="absolute top-4 left-4 bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                        Episode 8
                    </div>
                    <div class="absolute top-4 right-4 bg-orange-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                        30%
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-white mb-2">Demon Slayer</h3>
                    <p class="text-purple-300 text-sm mb-4">16 minutes left • Last watched yesterday</p>
                    <a href="{{ route('episode.watch', ['anime' => 2, 'episode' => 8]) }}" class="w-full bg-gradient-to-r from-blue-500 to-cyan-600 text-white py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-cyan-700 transition-all duration-300 block text-center">
                        Continue Watching
                    </a>
                </div>
            </div>

            <!-- Continue Card 3 -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl overflow-hidden shadow-2xl border border-purple-800/50">
                <div class="relative">
                    <div class="w-full h-48 bg-gradient-to-br from-green-600 to-teal-600 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/>
                        </svg>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-2 bg-gray-700">
                        <div class="h-full bg-gradient-to-r from-green-500 to-teal-600" style="width: 85%"></div>
                    </div>
                    <div class="absolute top-4 left-4 bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                        Episode 22
                    </div>
                    <div class="absolute top-4 right-4 bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                        85%
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-white mb-2">My Hero Academia</h3>
                    <p class="text-purple-300 text-sm mb-4">3 minutes left • Last watched today</p>
                    <a href="{{ route('episode.watch', ['anime' => 3, 'episode' => 22]) }}" class="w-full bg-gradient-to-r from-green-500 to-teal-600 text-white py-3 rounded-lg font-semibold hover:from-green-600 hover:to-teal-700 transition-all duration-300 block text-center">
                        Continue Watching
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- My Watchlist Section -->
<section class="py-16 bg-gradient-to-r from-slate-800 to-purple-800">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-white">My Watchlist</h2>
            <a href="#" onclick="alert('Manage watchlist coming soon!')" class="text-purple-300 hover:text-white font-semibold">Manage List</a>
        </div>

        <!-- Watchlist Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            <!-- Watchlist Item 1 -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl overflow-hidden anime-card-hover shadow-2xl border border-purple-700/50">
                <div class="relative">
                    <div class="w-full h-64 bg-gradient-to-br from-red-600 to-orange-600 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        </svg>
                    </div>
                    <div class="absolute top-2 right-2">
                        <button onclick="alert('Removed from watchlist!')" class="bg-red-500 hover:bg-red-600 text-white p-1 rounded-full transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="absolute bottom-2 left-2 bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                        ⭐ 8.9
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-sm font-bold text-white mb-1 truncate">Jujutsu Kaisen</h3>
                    <p class="text-purple-300 text-xs mb-2">24 Episodes</p>
                    <a href="{{ route('anime.show', 4) }}" class="w-full bg-gradient-to-r from-red-500 to-orange-600 text-white py-2 rounded-lg text-xs font-semibold hover:from-red-600 hover:to-orange-700 transition-all duration-300 block text-center">
                        Start Watching
                    </a>
                </div>
            </div>

            <!-- Watchlist Item 2 -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl overflow-hidden anime-card-hover shadow-2xl border border-purple-700/50">
                <div class="relative">
                    <div class="w-full h-64 bg-gradient-to-br from-yellow-600 to-orange-600 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div class="absolute top-2 right-2">
                        <button onclick="alert('Removed from watchlist!')" class="bg-red-500 hover:bg-red-600 text-white p-1 rounded-full transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="absolute bottom-2 left-2 bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                        ⭐ 9.0
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-sm font-bold text-white mb-1 truncate">Death Note</h3>
                    <p class="text-purple-300 text-xs mb-2">37 Episodes</p>
                    <a href="{{ route('anime.show', 5) }}" class="w-full bg-gradient-to-r from-yellow-500 to-orange-600 text-white py-2 rounded-lg text-xs font-semibold hover:from-yellow-600 hover:to-orange-700 transition-all duration-300 block text-center">
                        Start Watching
                    </a>
                </div>
            </div>

            <!-- Watchlist Item 3 -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl overflow-hidden anime-card-hover shadow-2xl border border-purple-700/50">
                <div class="relative">
                    <div class="w-full h-64 bg-gradient-to-br from-pink-600 to-rose-600 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <div class="absolute top-2 right-2">
                        <button onclick="alert('Removed from watchlist!')" class="bg-red-500 hover:bg-red-600 text-white p-1 rounded-full transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="absolute bottom-2 left-2 bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                        ⭐ 8.7
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-sm font-bold text-white mb-1 truncate">Your Name</h3>
                    <p class="text-purple-300 text-xs mb-2">Movie</p>
                    <a href="{{ route('anime.show', 6) }}" class="w-full bg-gradient-to-r from-pink-500 to-rose-600 text-white py-2 rounded-lg text-xs font-semibold hover:from-pink-600 hover:to-rose-700 transition-all duration-300 block text-center">
                        Watch Movie
                    </a>
                </div>
            </div>

            <!-- Watchlist Item 4 -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl overflow-hidden anime-card-hover shadow-2xl border border-purple-700/50">
                <div class="relative">
                    <div class="w-full h-64 bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                    <div class="absolute top-2 right-2">
                        <button onclick="alert('Removed from watchlist!')" class="bg-red-500 hover:bg-red-600 text-white p-1 rounded-full transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="absolute bottom-2 left-2 bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                        ⭐ 8.5
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-sm font-bold text-white mb-1 truncate">Naruto</h3>
                    <p class="text-purple-300 text-xs mb-2">720 Episodes</p>
                    <a href="#" onclick="alert('Anime details coming soon!')" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-2 rounded-lg text-xs font-semibold hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 block text-center">
                        Start Watching
                    </a>
                </div>
            </div>

            <!-- Add More Button -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl border-2 border-dashed border-purple-600/50 hover:border-purple-500/70 transition-all duration-300 flex items-center justify-center h-80 cursor-pointer">
                <div class="text-center text-purple-400 hover:text-purple-300">
                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <p class="font-semibold">Add More</p>
                    <p class="text-sm">Browse Anime</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recently Watched Section -->
<section class="py-16 bg-slate-900">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-white">Recently Watched</h2>
            <a href="#" onclick="alert('View history coming soon!')" class="text-purple-400 hover:text-purple-300 font-semibold">View History</a>
        </div>

        <!-- Recently Watched List -->
        <div class="space-y-4">
            <!-- Recent Item 1 -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-purple-800/50 hover:border-purple-600/50 transition-all duration-300">
                <div class="flex items-center space-x-4">
                    <div class="w-20 h-14 bg-gradient-to-br from-purple-600 to-pink-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M12 5v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-white font-semibold">Attack on Titan - Episode 15</h3>
                        <p class="text-purple-300 text-sm">Watched 2 hours ago • 65% completed</p>
                    </div>
                    <div class="text-right">
                        <div class="text-green-400 text-sm font-semibold">⭐ 9.5</div>
                        <div class="text-purple-400 text-xs">24 min</div>
                    </div>
                    <a href="{{ route('episode.watch', ['anime' => 1, 'episode' => 15]) }}" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 flex-shrink-0">
                        Continue
                    </a>
                </div>
            </div>

            <!-- Recent Item 2 -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-purple-800/50 hover:border-purple-600/50 transition-all duration-300">
                <div class="flex items-center space-x-4">
                    <div class="w-20 h-14 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-white font-semibold">Demon Slayer - Episode 7</h3>
                        <p class="text-purple-300 text-sm">Watched yesterday • Completed</p>
                    </div>
                    <div class="text-right">
                        <div class="text-green-400 text-sm font-semibold">⭐ 9.3</div>
                        <div class="text-purple-400 text-xs">24 min</div>
                    </div>
                    <a href="{{ route('episode.watch', ['anime' => 2, 'episode' => 8]) }}" class="bg-gradient-to-r from-blue-500 to-cyan-600 hover:from-blue-600 hover:to-cyan-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 flex-shrink-0">
                        Next Ep
                    </a>
                </div>
            </div>

            <!-- Recent Item 3 -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-purple-800/50 hover:border-purple-600/50 transition-all duration-300">
                <div class="flex items-center space-x-4">
                    <div class="w-20 h-14 bg-gradient-to-br from-green-600 to-teal-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-white font-semibold">My Hero Academia - Episode 21</h3>
                        <p class="text-purple-300 text-sm">Watched 3 days ago • Completed</p>
                    </div>
                    <div class="text-right">
                        <div class="text-green-400 text-sm font-semibold">⭐ 9.1</div>
                        <div class="text-purple-400 text-xs">24 min</div>
                    </div>
                    <a href="{{ route('episode.watch', ['anime' => 3, 'episode' => 22]) }}" class="bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 flex-shrink-0">
                        Next Ep
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection