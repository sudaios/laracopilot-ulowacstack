@extends('layouts.app')

@section('title', 'Browse Anime - AnimeStream')
@section('description', 'Browse thousands of anime series. Filter by genre, search by title, and discover your next favorite anime.')
@section('keywords', 'browse anime, anime list, anime genres, search anime, anime catalog')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Search and Filter Section -->
    <div class="bg-gradient-to-r from-purple-800 to-indigo-800 rounded-2xl p-6 sm:p-8 mb-8 shadow-2xl">
        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-6 text-center">Browse Anime Collection</h1>
        
        <form method="GET" action="{{ route('anime.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search Input -->
                <div class="relative">
                    <input type="text" name="search" value="{{ $current_search }}" 
                           placeholder="Search anime titles..." 
                           class="w-full px-4 py-3 pl-12 bg-white bg-opacity-20 backdrop-blur-sm border border-white border-opacity-30 rounded-lg text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-4 top-4 text-gray-300"></i>
                </div>
                
                <!-- Genre Filter -->
                <select name="genre" class="w-full px-4 py-3 bg-white bg-opacity-20 backdrop-blur-sm border border-white border-opacity-30 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <option value="">All Genres</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre }}" {{ $current_genre === $genre ? 'selected' : '' }} class="text-gray-900">{{ $genre }}</option>
                    @endforeach
                </select>
                
                <!-- Sort Options -->
                <select name="sort" class="w-full px-4 py-3 bg-white bg-opacity-20 backdrop-blur-sm border border-white border-opacity-30 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <option value="popular" {{ $current_sort === 'popular' ? 'selected' : '' }} class="text-gray-900">Most Popular</option>
                    <option value="rating" {{ $current_sort === 'rating' ? 'selected' : '' }} class="text-gray-900">Highest Rated</option>
                    <option value="year" {{ $current_sort === 'year' ? 'selected' : '' }} class="text-gray-900">Newest</option>
                    <option value="title" {{ $current_sort === 'title' ? 'selected' : '' }} class="text-gray-900">A-Z</option>
                </select>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-600 px-8 py-3 rounded-lg font-semibold hover:from-pink-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-search mr-2"></i>Search & Filter
                </button>
                
                <a href="{{ route('anime.index') }}" class="bg-gray-600 hover:bg-gray-700 px-8 py-3 rounded-lg font-semibold transition-colors duration-300 text-center">
                    <i class="fas fa-times mr-2"></i>Clear Filters
                </a>
            </div>
        </form>
    </div>
    
    <!-- Results Info -->
    <div class="mb-6 text-gray-300">
        <p class="text-lg">
            Showing {{ count($anime) }} of {{ $pagination['total'] }} anime
            @if($current_search)
                for "<span class="text-pink-400 font-semibold">{{ $current_search }}</span>"
            @endif
            @if($current_genre)
                in <span class="text-purple-400 font-semibold">{{ $current_genre }}</span>
            @endif
        </p>
    </div>
    
    <!-- Anime Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8 mb-12">
        @forelse($anime as $item)
            <div class="group relative bg-gradient-to-br from-purple-800 to-indigo-900 rounded-2xl overflow-hidden shadow-2xl hover:shadow-purple-500/25 transition-all duration-500 transform hover:scale-105 searchable">
                <div class="aspect-w-3 aspect-h-4 relative overflow-hidden">
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Play Button Overlay -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <a href="{{ route('anime.show', $item['id']) }}" class="bg-pink-500 hover:bg-pink-600 text-white rounded-full p-4 transform hover:scale-110 transition-all duration-300 shadow-2xl">
                            <i class="fas fa-play text-2xl ml-1"></i>
                        </a>
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        {{ $item['status'] }}
                    </div>
                    
                    <!-- Rating Badge -->
                    <div class="absolute top-4 right-4 bg-yellow-500 text-black px-2 py-1 rounded-full text-sm font-bold flex items-center">
                        <i class="fas fa-star mr-1"></i>
                        {{ $item['rating'] }}
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-pink-300 transition-colors duration-300 line-clamp-1">
                        {{ $item['title'] }}
                    </h3>
                    <p class="text-gray-300 text-sm mb-4 line-clamp-2">{{ $item['description'] }}</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-2 text-sm text-gray-400">
                            <i class="fas fa-calendar"></i>
                            <span>{{ $item['year'] }}</span>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-400">
                            <i class="fas fa-play-circle"></i>
                            <span>{{ $item['episodes'] }} eps</span>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach(array_slice(explode(', ', $item['genre']), 0, 2) as $genre)
                            <span class="bg-purple-600 text-white px-2 py-1 rounded-full text-xs">{{ $genre }}</span>
                        @endforeach
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2 text-sm text-gray-400">
                            <i class="fas fa-eye"></i>
                            <span>{{ number_format($item['views']) }}</span>
                        </div>
                        
                        <button onclick="addToWatchlist({{ $item['id'] }}, '{{ $item['title'] }}')" 
                                class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded-full text-sm transition-colors duration-300">
                            <i class="fas fa-heart mr-1"></i>Add
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16">
                <i class="fas fa-search text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-400 mb-2">No anime found</h3>
                <p class="text-gray-500 mb-4">Try adjusting your search or filter criteria</p>
                <a href="{{ route('anime.index') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 px-6 py-3 rounded-lg font-semibold hover:from-pink-600 hover:to-purple-700 transition-all duration-300">
                    Browse All Anime
                </a>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($pagination['total_pages'] > 1)
        <div class="flex flex-col sm:flex-row items-center justify-between bg-gradient-to-r from-purple-800 to-indigo-800 rounded-2xl p-6 shadow-2xl">
            <div class="text-gray-300 mb-4 sm:mb-0">
                Showing {{ (($pagination['current_page'] - 1) * $pagination['per_page']) + 1 }} to 
                {{ min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) }} 
                of {{ $pagination['total'] }} results
            </div>
            
            <div class="flex items-center space-x-2">
                <!-- Previous Page -->
                @if($pagination['has_prev'])
                    <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['prev_page']]) }}" 
                       class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-300">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @else
                    <span class="bg-gray-600 text-gray-400 px-4 py-2 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                @endif
                
                <!-- Page Numbers -->
                @for($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++)
                    @if($i == $pagination['current_page'])
                        <span class="bg-pink-500 text-white px-4 py-2 rounded-lg font-bold">{{ $i }}</span>
                    @else
                        <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" 
                           class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-300">
                            {{ $i }}
                        </a>
                    @endif
                @endfor
                
                <!-- Next Page -->
                @if($pagination['has_next'])
                    <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['next_page']]) }}" 
                       class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-300">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <span class="bg-gray-600 text-gray-400 px-4 py-2 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
    @endif
</div>

<script>
function addToWatchlist(animeId, animeTitle) {
    // Simulate adding to watchlist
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
</script>
@endsection