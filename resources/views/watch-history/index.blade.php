@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent mb-4">
                Watch History
            </h1>
            <p class="text-gray-300">Your anime watching progress</p>
        </div>

        @if($watchHistory->count() > 0)
        <div class="space-y-6">
            @foreach($watchHistory as $history)
            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20 hover:border-purple-500/50 transition-all duration-300">
                <div class="flex flex-col md:flex-row items-start md:items-center space-y-4 md:space-y-0 md:space-x-6">
                    <!-- Anime Poster -->
                    @if($history->anime->poster)
                    <img src="{{ $history->anime->poster }}" alt="{{ $history->anime->title }}" 
                         class="w-20 h-28 object-cover rounded-lg flex-shrink-0">
                    @endif
                    
                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $history->anime->title }}</h3>
                        <p class="text-purple-300 mb-2">Episode {{ $history->episode->episode_number }}: {{ $history->episode->title }}</p>
                        
                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-400 mb-4">
                            <span><i class="fas fa-clock mr-1"></i>Watched {{ $history->updated_at->diffForHumans() }}</span>
                            <span><i class="fas fa-play mr-1"></i>{{ gmdate("H:i:s", $history->watch_time) }}</span>
                            @if($history->completed)
                            <span class="bg-green-600 text-white px-2 py-1 rounded">
                                <i class="fas fa-check mr-1"></i>Completed
                            </span>
                            @else
                            <span class="bg-yellow-600 text-white px-2 py-1 rounded">
                                <i class="fas fa-pause mr-1"></i>In Progress
                            </span>
                            @endif
                        </div>
                        
                        <!-- Progress Bar -->
                        @if($history->episode->duration)
                        <div class="w-full bg-gray-600 rounded-full h-2 mb-4">
                            <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full transition-all duration-300" 
                                 style="width: {{ min(($history->watch_time / $history->episode->duration) * 100, 100) }}%"></div>
                        </div>
                        <p class="text-xs text-gray-400">
                            {{ gmdate("H:i:s", $history->watch_time) }} / {{ gmdate("H:i:s", $history->episode->duration) }}
                            ({{ number_format(min(($history->watch_time / $history->episode->duration) * 100, 100), 1) }}%)
                        </p>
                        @endif
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex flex-col space-y-2">
                        <a href="{{ route('episodes.show', [$history->anime->slug, $history->episode->id]) }}" 
                           class="bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg text-white font-medium py-2 px-4 rounded-lg transition-all duration-300 text-center">
                            @if($history->completed)
                            <i class="fas fa-redo mr-2"></i>Rewatch
                            @else
                            <i class="fas fa-play mr-2"></i>Continue
                            @endif
                        </a>
                        
                        <a href="{{ route('anime.show', $history->anime->slug) }}" 
                           class="bg-white/10 hover:bg-white/20 text-white font-medium py-2 px-4 rounded-lg transition-all duration-300 text-center border border-white/20">
                            <i class="fas fa-info-circle mr-2"></i>Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $watchHistory->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-12 border border-white/20 max-w-md mx-auto">
                <i class="fas fa-history text-6xl text-purple-400 mb-6"></i>
                <h3 class="text-2xl font-bold text-white mb-4">No watch history yet</h3>
                <p class="text-gray-300 mb-6">Start watching anime to see your progress and history here.</p>
                <a href="{{ route('anime.index') }}" 
                   class="bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 inline-block">
                    Start Watching
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection