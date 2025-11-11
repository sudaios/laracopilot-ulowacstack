@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent mb-4">
                Welcome back, {{ Auth::user()->name }}!
            </h1>
            <p class="text-gray-300">Continue your anime journey</p>
        </div>

        <!-- Continue Watching -->
        @if($continueWatching->count() > 0)
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
                <i class="fas fa-play-circle text-purple-400 mr-3"></i>
                Continue Watching
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($continueWatching as $history)
                <div class="bg-white/10 backdrop-blur-lg rounded-xl overflow-hidden border border-white/20 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-105">
                    <div class="relative">
                        @if($history->anime->poster)
                        <img src="{{ $history->anime->poster }}" alt="{{ $history->anime->title }}" 
                             class="w-full h-48 object-cover">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="font-bold text-white mb-1">{{ $history->anime->title }}</h3>
                            <p class="text-sm text-purple-300">Episode {{ $history->episode->episode_number }}</p>
                            
                            <!-- Progress Bar -->
                            <div class="w-full bg-gray-600 rounded-full h-1 mt-2">
                                <div class="bg-purple-500 h-1 rounded-full" 
                                     style="width: {{ $history->episode->duration ? ($history->watch_time / $history->episode->duration) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                        
                        <div class="absolute top-4 right-4">
                            <div class="bg-purple-600 text-white px-2 py-1 rounded text-xs">
                                {{ gmdate("H:i:s", $history->watch_time) }}
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <a href="{{ route('episodes.show', [$history->anime->slug, $history->episode->id]) }}" 
                           class="bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg text-white font-medium py-2 px-4 rounded-lg transition-all duration-300 inline-flex items-center">
                            <i class="fas fa-play mr-2"></i>
                            Continue Watching
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- My Watchlist -->
        @if($watchlist->count() > 0)
        <div class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-bookmark text-purple-400 mr-3"></i>
                    My Watchlist
                </h2>
                <a href="{{ route('watchlist.index') }}" class="text-purple-400 hover:text-purple-300 transition-colors">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($watchlist as $item)
                <div class="bg-white/10 backdrop-blur-lg rounded-xl overflow-hidden border border-white/20 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-105">
                    <div class="relative">
                        @if($item->anime->poster)
                        <img src="{{ $item->anime->poster }}" alt="{{ $item->anime->title }}" 
                             class="w-full h-48 object-cover">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-2 left-2 right-2">
                            <h3 class="font-bold text-white text-sm mb-1 truncate">{{ $item->anime->title }}</h3>
                            <p class="text-xs text-purple-300">{{ $item->anime->total_episodes }} Episodes</p>
                        </div>
                    </div>
                    <div class="p-3">
                        <a href="{{ route('anime.show', $item->anime->slug) }}" 
                           class="bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg text-white font-medium py-1 px-3 rounded text-sm transition-all duration-300 inline-block w-full text-center">
                            Watch Now
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Watch History -->
        @if($recentHistory->count() > 0)
        <div class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-history text-purple-400 mr-3"></i>
                    Recent Watch History
                </h2>
                <a href="{{ route('watch-history.index') }}" class="text-purple-400 hover:text-purple-300 transition-colors">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-4">
                @foreach($recentHistory as $history)
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-4 border border-white/20 hover:border-purple-500/50 transition-all duration-300">
                    <div class="flex items-center space-x-4">
                        @if($history->anime->poster)
                        <img src="{{ $history->anime->poster }}" alt="{{ $history->anime->title }}" 
                             class="w-16 h-20 object-cover rounded-lg">
                        @endif
                        <div class="flex-1">
                            <h3 class="font-bold text-white">{{ $history->anime->title }}</h3>
                            <p class="text-purple-300">Episode {{ $history->episode->episode_number }}: {{ $history->episode->title }}</p>
                            <p class="text-sm text-gray-400">Watched {{ $history->updated_at->diffForHumans() }}</p>
                            
                            @if($history->episode->duration)
                            <div class="w-32 bg-gray-600 rounded-full h-1 mt-2">
                                <div class="bg-purple-500 h-1 rounded-full" 
                                     style="width: {{ ($history->watch_time / $history->episode->duration) * 100 }}%"></div>
                            </div>
                            @endif
                        </div>
                        <div class="text-right">
                            @if($history->completed)
                            <span class="bg-green-600 text-white px-2 py-1 rounded text-xs">Completed</span>
                            @else
                            <span class="bg-yellow-600 text-white px-2 py-1 rounded text-xs">In Progress</span>
                            @endif
                            <p class="text-sm text-gray-400 mt-1">{{ gmdate("H:i:s", $history->watch_time) }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('anime.index') }}" 
               class="bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-xl rounded-xl p-6 text-white transition-all duration-300 hover:transform hover:scale-105">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-search text-2xl"></i>
                    <div>
                        <h3 class="font-bold text-lg">Browse Anime</h3>
                        <p class="text-purple-200">Discover new series</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('watchlist.index') }}" 
               class="bg-gradient-to-r from-blue-600 to-cyan-600 hover:shadow-xl rounded-xl p-6 text-white transition-all duration-300 hover:transform hover:scale-105">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-bookmark text-2xl"></i>
                    <div>
                        <h3 class="font-bold text-lg">My Watchlist</h3>
                        <p class="text-blue-200">{{ $watchlist->count() }} anime saved</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('watch-history.index') }}" 
               class="bg-gradient-to-r from-green-600 to-emerald-600 hover:shadow-xl rounded-xl p-6 text-white transition-all duration-300 hover:transform hover:scale-105">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-history text-2xl"></i>
                    <div>
                        <h3 class="font-bold text-lg">Watch History</h3>
                        <p class="text-green-200">Track your progress</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection