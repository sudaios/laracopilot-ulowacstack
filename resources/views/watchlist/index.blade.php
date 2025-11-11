@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent mb-4">
                My Watchlist
            </h1>
            <p class="text-gray-300">Your saved anime collection</p>
        </div>

        @if($watchlist->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            @foreach($watchlist as $item)
            <div class="bg-white/10 backdrop-blur-lg rounded-xl overflow-hidden border border-white/20 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-105 group">
                <div class="relative">
                    @if($item->anime->poster)
                    <img src="{{ $item->anime->poster }}" alt="{{ $item->anime->title }}" 
                         class="w-full h-64 object-cover">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Remove from watchlist button -->
                    <button onclick="removeFromWatchlist({{ $item->anime->id }})" 
                            class="absolute top-2 right-2 bg-red-600 hover:bg-red-700 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                    
                    <div class="absolute bottom-0 left-0 right-0 p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <h3 class="font-bold text-white mb-2">{{ $item->anime->title }}</h3>
                        <div class="flex items-center justify-between">
                            <span class="text-purple-300 text-sm">{{ $item->anime->total_episodes }} Episodes</span>
                            <span class="text-yellow-400 text-sm">⭐ {{ $item->anime->rating }}</span>
                        </div>
                        <a href="{{ route('anime.show', $item->anime->slug) }}" 
                           class="bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg text-white font-medium py-2 px-4 rounded-lg mt-3 inline-block text-center w-full transition-all duration-300">
                            Watch Now
                        </a>
                    </div>
                </div>
                
                <!-- Mobile Info (always visible on mobile) -->
                <div class="p-4 md:hidden">
                    <h3 class="font-bold text-white mb-1 truncate">{{ $item->anime->title }}</h3>
                    <div class="flex items-center justify-between text-sm mb-3">
                        <span class="text-purple-300">{{ $item->anime->total_episodes }} Episodes</span>
                        <span class="text-yellow-400">⭐ {{ $item->anime->rating }}</span>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('anime.show', $item->anime->slug) }}" 
                           class="bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg text-white font-medium py-1 px-3 rounded text-sm transition-all duration-300 flex-1 text-center">
                            Watch
                        </a>
                        <button onclick="removeFromWatchlist({{ $item->anime->id }})" 
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $watchlist->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-12 border border-white/20 max-w-md mx-auto">
                <i class="fas fa-bookmark text-6xl text-purple-400 mb-6"></i>
                <h3 class="text-2xl font-bold text-white mb-4">Your watchlist is empty</h3>
                <p class="text-gray-300 mb-6">Start adding anime to your watchlist to keep track of what you want to watch.</p>
                <a href="{{ route('anime.index') }}" 
                   class="bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 inline-block">
                    Browse Anime
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
function removeFromWatchlist(animeId) {
    if (confirm('Remove this anime from your watchlist?')) {
        fetch('/watchlist/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                anime_id: animeId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>
@endsection