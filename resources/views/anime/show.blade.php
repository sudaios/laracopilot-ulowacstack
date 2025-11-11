@extends('layouts.app')

@section('title', $anime['title'] . ' - Watch Online | AnimeStream')
@section('description', $anime['description'])
@section('keywords', $anime['title'] . ', watch anime, ' . str_replace(', ', ', ', $anime['genre']) . ', anime episodes')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Anime Details Header -->
    <div class="bg-gradient-to-r from-purple-800 via-indigo-800 to-blue-800 rounded-2xl overflow-hidden shadow-2xl mb-8">
        <div class="flex flex-col lg:flex-row">
            <!-- Anime Poster -->
            <div class="lg:w-1/3 p-6 lg:p-8">
                <div class="relative group">
                    <img src="{{ $anime['image'] }}" alt="{{ $anime['title'] }}" 
                         class="w-full rounded-xl shadow-2xl group-hover:scale-105 transition-transform duration-300">
                    
                    <!-- Rating Badge -->
                    <div class="absolute top-4 right-4 bg-yellow-500 text-black px-3 py-2 rounded-full font-bold text-lg flex items-center shadow-lg">
                        <i class="fas fa-star mr-2"></i>
                        {{ $anime['rating'] }}
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="absolute bottom-4 left-4 bg-green-500 text-white px-4 py-2 rounded-full font-bold shadow-lg">
                        {{ $anime['status'] }}
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="mt-6 space-y-3">
                    <button onclick="addToWatchlist({{ $anime['id'] }}, '{{ $anime['title'] }}')" 
                            class="w-full bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-heart mr-2"></i>Add to Watchlist
                    </button>
                    
                    @if(count($episodes) > 0)
                        <a href="{{ route('anime.episode', [$anime['id'], 1]) }}" 
                           class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg block text-center">
                            <i class="fas fa-play mr-2"></i>Watch Episode 1
                        </a>
                    @endif
                </div>
            </div>
            
            <!-- Anime Information -->
            <div class="lg:w-2/3 p-6 lg:p-8">
                <div class="mb-6">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4 leading-tight">
                        {{ $anime['title'] }}
                    </h1>
                    
                    <!-- Quick Stats -->
                    <div class="flex flex-wrap gap-4 mb-6 text-gray-300">
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2 text-blue-400"></i>
                            <span>{{ $anime['year'] }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-play-circle mr-2 text-green-400"></i>
                            <span>{{ $anime['episodes'] }} Episodes</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-building mr-2 text-purple-400"></i>
                            <span>{{ $anime['studio'] }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-eye mr-2 text-pink-400"></i>
                            <span>{{ number_format($anime['views']) }} views</span>
                        </div>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-white mb-3">Synopsis</h3>
                    <p class="text-gray-300 leading-relaxed text-lg">{{ $anime['description'] }}</p>
                </div>
                
                <!-- Genres -->
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-white mb-3">Genres</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(', ', $anime['genre']) as $genre)
                            <span class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:from-purple-700 hover:to-pink-700 transition-all duration-300 cursor-pointer">
                                {{ $genre }}
                            </span>
                        @endforeach
                    </div>
                </div>
                
                <!-- Additional Info -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-300">
                    <div class="bg-black bg-opacity-30 rounded-lg p-4">
                        <div class="text-sm text-gray-400 mb-1">Status</div>
                        <div class="font-semibold text-white">{{ $anime['status'] }}</div>
                    </div>
                    <div class="bg-black bg-opacity-30 rounded-lg p-4">
                        <div class="text-sm text-gray-400 mb-1">Studio</div>
                        <div class="font-semibold text-white">{{ $anime['studio'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Episodes List -->
    <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 sm:p-8 shadow-2xl">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
            <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4 sm:mb-0">
                <i class="fas fa-list mr-3 text-blue-400"></i>Episodes
            </h2>
            
            <!-- Episode Search -->
            <div class="relative">
                <input type="text" id="episodeSearch" placeholder="Search episodes..." 
                       class="bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 pl-10 text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
        
        @if(count($episodes) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6" id="episodesList">
                @foreach($episodes as $episode)
                    <div class="episode-item bg-gradient-to-br from-purple-700 to-indigo-800 rounded-xl overflow-hidden shadow-lg hover:shadow-purple-500/25 transition-all duration-300 transform hover:scale-105">
                        <div class="relative">
                            <img src="{{ $episode['thumbnail'] }}" alt="Episode {{ $episode['episode_number'] }}" 
                                 class="w-full h-32 sm:h-40 object-cover">
                            
                            <!-- Episode Number Badge -->
                            <div class="absolute top-2 left-2 bg-blue-500 text-white px-2 py-1 rounded-full text-sm font-bold">
                                {{ $episode['episode_number'] }}
                            </div>
                            
                            <!-- Duration Badge -->
                            <div class="absolute bottom-2 right-2 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">
                                {{ $episode['duration'] }}
                            </div>
                            
                            <!-- Play Button Overlay -->
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300 bg-black bg-opacity-50">
                                <a href="{{ route('anime.episode', [$anime['id'], $episode['episode_number']]) }}" 
                                   class="bg-blue-500 hover:bg-blue-600 text-white rounded-full p-3 transform hover:scale-110 transition-all duration-300 shadow-2xl">
                                    <i class="fas fa-play text-lg ml-1"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <h4 class="font-bold text-white mb-2 searchable">{{ $episode['title'] }}</h4>
                            <div class="flex items-center justify-between text-sm text-gray-300">
                                <span><i class="fas fa-calendar mr-1"></i>{{ $episode['release_date'] }}</span>
                                <span><i class="fas fa-eye mr-1"></i>{{ number_format($episode['views']) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <i class="fas fa-film text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-400 mb-2">No Episodes Available</h3>
                <p class="text-gray-500">Episodes will be added soon. Check back later!</p>
            </div>
        @endif
    </div>
</div>

<script>
function addToWatchlist(animeId, animeTitle) {
    const watchlist = JSON.parse(localStorage.getItem('watchlist') || '[]');
    
    if (!watchlist.find(item => item.id === animeId)) {
        watchlist.push({
            id: animeId,
            title: animeTitle,
            added_at: new Date().toISOString()
        });
        localStorage.setItem('watchlist', JSON.stringify(watchlist));
        showWatchlistNotification(`"${animeTitle}" added to your watchlist!`);
    } else {
        showErrorNotification(`"${animeTitle}" is already in your watchlist!`);
    }
}

// Episode search functionality
$('#episodeSearch').on('input', function() {
    const searchTerm = $(this).val().toLowerCase();
    
    $('.episode-item').each(function() {
        const episodeTitle = $(this).find('.searchable').text().toLowerCase();
        const episodeNumber = $(this).find('.bg-blue-500').text().toLowerCase();
        
        if (episodeTitle.includes(searchTerm) || episodeNumber.includes(searchTerm) || searchTerm === '') {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});
</script>
@endsection