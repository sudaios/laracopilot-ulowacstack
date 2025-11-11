@extends('layouts.app')

@section('title', 'AnimeStream - Watch Anime Online Free')
@section('description', 'Watch your favorite anime series online for free. High quality streaming with subtitles and latest episodes.')
@section('keywords', 'anime streaming, watch anime online, free anime, anime episodes, anime series')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Video/Image -->
    <div class="absolute inset-0 bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
    </div>
    
    <!-- Player Overlay Ad -->
    <div id="playerOverlayAd" class="absolute top-4 right-4 z-20" style="display: none;">
        <div id="playerOverlayAdContent" class="bg-black bg-opacity-80 rounded-lg p-4 max-w-sm">
            <!-- Ad content will be loaded here -->
        </div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-bold mb-6 bg-gradient-to-r from-pink-400 via-purple-400 to-blue-400 bg-clip-text text-transparent animate-pulse">
                Stream Anime
                <span class="block text-3xl sm:text-5xl lg:text-6xl mt-2">Anywhere, Anytime</span>
            </h1>
            
            <p class="text-xl sm:text-2xl text-gray-300 mb-8 leading-relaxed">
                Discover thousands of anime series with high-quality streaming, subtitles, and the latest episodes updated daily.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
                <a href="{{ route('anime.index') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 px-8 py-4 rounded-full text-xl font-bold hover:from-pink-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 shadow-2xl">
                    <i class="fas fa-play mr-2"></i>Start Watching
                </a>
                
                <a href="{{ route('watchlist') }}" class="border-2 border-white px-8 py-4 rounded-full text-xl font-bold hover:bg-white hover:text-purple-900 transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-heart mr-2"></i>My Watchlist
                </a>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-3xl mx-auto">
                <div class="text-center">
                    <div class="text-3xl sm:text-4xl font-bold text-pink-400 mb-2">{{ number_format($stats['total_anime']) }}</div>
                    <div class="text-gray-300 text-sm sm:text-base">Anime Series</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl sm:text-4xl font-bold text-purple-400 mb-2">{{ number_format($stats['total_episodes']) }}</div>
                    <div class="text-gray-300 text-sm sm:text-base">Episodes</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl sm:text-4xl font-bold text-blue-400 mb-2">{{ number_format($stats['total_users']) }}</div>
                    <div class="text-gray-300 text-sm sm:text-base">Users</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl sm:text-4xl font-bold text-green-400 mb-2">{{ number_format($stats['total_views']) }}</div>
                    <div class="text-gray-300 text-sm sm:text-base">Views</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-20 h-20 bg-pink-500 rounded-full opacity-20 animate-bounce"></div>
    <div class="absolute bottom-20 right-10 w-16 h-16 bg-purple-500 rounded-full opacity-20 animate-pulse"></div>
    <div class="absolute top-1/2 left-20 w-12 h-12 bg-blue-500 rounded-full opacity-20 animate-ping"></div>
</section>

<!-- Featured Anime Section -->
<section class="py-16 bg-gradient-to-r from-gray-900 via-purple-900 to-indigo-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-5xl font-bold mb-4 bg-gradient-to-r from-pink-400 to-purple-400 bg-clip-text text-transparent">
                Featured Anime
            </h2>
            <p class="text-xl text-gray-300">Handpicked series you shouldn't miss</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($featured_anime as $anime)
                <div class="group relative bg-gradient-to-br from-purple-800 to-indigo-900 rounded-2xl overflow-hidden shadow-2xl hover:shadow-purple-500/25 transition-all duration-500 transform hover:scale-105">
                    <div class="aspect-w-3 aspect-h-4 relative overflow-hidden">
                        <img src="{{ $anime['image'] }}" alt="{{ $anime['title'] }}" class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        
                        <!-- Play Button Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <a href="{{ route('anime.show', $anime['id']) }}" class="bg-pink-500 hover:bg-pink-600 text-white rounded-full p-4 transform hover:scale-110 transition-all duration-300 shadow-2xl">
                                <i class="fas fa-play text-2xl ml-1"></i>
                            </a>
                        </div>
                        
                        <!-- Rating Badge -->
                        <div class="absolute top-4 right-4 bg-yellow-500 text-black px-2 py-1 rounded-full text-sm font-bold flex items-center">
                            <i class="fas fa-star mr-1"></i>
                            {{ $anime['rating'] }}
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-2 group-hover:text-pink-300 transition-colors duration-300">
                            {{ $anime['title'] }}
                        </h3>
                        <p class="text-gray-300 text-sm mb-4 line-clamp-2">{{ $anime['description'] }}</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2 text-sm text-gray-400">
                                <i class="fas fa-calendar"></i>
                                <span>{{ $anime['year'] }}</span>
                            </div>
                            <div class="flex items-center space-x-2 text-sm text-gray-400">
                                <i class="fas fa-play-circle"></i>
                                <span>{{ $anime['episodes'] }} eps</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach(array_slice(explode(', ', $anime['genre']), 0, 2) as $genre)
                                <span class="bg-purple-600 text-white px-2 py-1 rounded-full text-xs">{{ $genre }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('anime.index') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 px-8 py-4 rounded-full text-xl font-bold hover:from-pink-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 shadow-2xl">
                <i class="fas fa-th mr-2"></i>View All Anime
            </a>
        </div>
    </div>
</section>

<!-- Popular Genres Section -->
<section class="py-16 bg-gradient-to-l from-indigo-900 via-purple-900 to-pink-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-5xl font-bold mb-4 bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                Popular Genres
            </h2>
            <p class="text-xl text-gray-300">Explore anime by your favorite categories</p>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            @foreach($genres as $genre)
                <a href="#" class="group relative bg-gradient-to-br from-purple-600 to-pink-600 rounded-xl p-6 text-center hover:from-purple-500 hover:to-pink-500 transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-purple-500/25">
                    <div class="text-4xl mb-4 group-hover:scale-110 transition-transform duration-300">
                        {{ $genre['icon'] }}
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">{{ $genre['name'] }}</h3>
                    <p class="text-sm text-purple-100">{{ $genre['count'] }} series</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Latest Episodes Section -->
<section class="py-16 bg-gradient-to-r from-gray-900 via-blue-900 to-purple-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-5xl font-bold mb-4 bg-gradient-to-r from-green-400 to-blue-400 bg-clip-text text-transparent">
                Latest Episodes
            </h2>
            <p class="text-xl text-gray-300">Fresh episodes added daily</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($latest_episodes as $episode)
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden shadow-2xl hover:shadow-blue-500/25 transition-all duration-300 transform hover:scale-105">
                    <div class="relative">
                        <img src="{{ $episode['thumbnail'] }}" alt="{{ $episode['anime_title'] }}" class="w-full h-48 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                        
                        <!-- Episode Number Badge -->
                        <div class="absolute top-4 left-4 bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            Episode {{ $episode['episode_number'] }}
                        </div>
                        
                        <!-- Duration Badge -->
                        <div class="absolute bottom-4 right-4 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">
                            {{ $episode['duration'] }}
                        </div>
                        
                        <!-- Play Button -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300">
                            <a href="{{ route('anime.episode', [$episode['anime_id'], $episode['episode_number']]) }}" class="bg-blue-500 hover:bg-blue-600 text-white rounded-full p-3 transform hover:scale-110 transition-all duration-300 shadow-2xl">
                                <i class="fas fa-play text-xl ml-1"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $episode['anime_title'] }}</h3>
                        <p class="text-gray-300 text-sm mb-4">{{ $episode['title'] }}</p>
                        
                        <div class="flex items-center justify-between text-sm text-gray-400">
                            <span><i class="fas fa-clock mr-1"></i>{{ $episode['release_date'] }}</span>
                            <span><i class="fas fa-eye mr-1"></i>{{ number_format($episode['views']) }} views</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-gradient-to-l from-purple-900 via-indigo-900 to-blue-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-5xl font-bold mb-4 bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">
                Why Choose AnimeStream?
            </h2>
            <p class="text-xl text-gray-300">The best anime streaming experience</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="text-center p-8 bg-gradient-to-br from-purple-800 to-indigo-800 rounded-2xl shadow-2xl hover:shadow-purple-500/25 transition-all duration-300 transform hover:scale-105">
                <div class="bg-gradient-to-r from-pink-500 to-purple-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-hd-video text-3xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">HD Quality</h3>
                <p class="text-gray-300 leading-relaxed">Stream in crisp 1080p HD quality with crystal clear audio for the ultimate viewing experience.</p>
            </div>
            
            <div class="text-center p-8 bg-gradient-to-br from-indigo-800 to-blue-800 rounded-2xl shadow-2xl hover:shadow-blue-500/25 transition-all duration-300 transform hover:scale-105">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-closed-captioning text-3xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Multiple Subtitles</h3>
                <p class="text-gray-300 leading-relaxed">Watch with subtitles in multiple languages including English, Spanish, French, and more.</p>
            </div>
            
            <div class="text-center p-8 bg-gradient-to-br from-blue-800 to-teal-800 rounded-2xl shadow-2xl hover:shadow-teal-500/25 transition-all duration-300 transform hover:scale-105">
                <div class="bg-gradient-to-r from-teal-500 to-blue-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-mobile-alt text-3xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Mobile Friendly</h3>
                <p class="text-gray-300 leading-relaxed">Optimized for all devices - watch on your phone, tablet, laptop, or smart TV seamlessly.</p>
            </div>
            
            <div class="text-center p-8 bg-gradient-to-br from-teal-800 to-green-800 rounded-2xl shadow-2xl hover:shadow-green-500/25 transition-all duration-300 transform hover:scale-105">
                <div class="bg-gradient-to-r from-green-500 to-teal-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clock text-3xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Daily Updates</h3>
                <p class="text-gray-300 leading-relaxed">New episodes added daily. Never miss the latest releases from your favorite ongoing series.</p>
            </div>
            
            <div class="text-center p-8 bg-gradient-to-br from-green-800 to-yellow-800 rounded-2xl shadow-2xl hover:shadow-yellow-500/25 transition-all duration-300 transform hover:scale-105">
                <div class="bg-gradient-to-r from-yellow-500 to-green-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heart text-3xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Personal Watchlist</h3>
                <p class="text-gray-300 leading-relaxed">Create your personal watchlist and track your progress through your favorite anime series.</p>
            </div>
            
            <div class="text-center p-8 bg-gradient-to-br from-yellow-800 to-orange-800 rounded-2xl shadow-2xl hover:shadow-orange-500/25 transition-all duration-300 transform hover:scale-105">
                <div class="bg-gradient-to-r from-orange-500 to-yellow-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-bolt text-3xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Fast Streaming</h3>
                <p class="text-gray-300 leading-relaxed">Lightning-fast servers ensure smooth streaming with minimal buffering and instant loading.</p>
            </div>
        </div>
    </div>
</section>

<script>
    // Load player overlay ad
    $(document).ready(function() {
        $.get('/api/ads', function(data) {
            if (data.player_overlay_ad && data.player_overlay_ad.content) {
                $('#playerOverlayAdContent').html(data.player_overlay_ad.content);
                $('#playerOverlayAd').show();
                
                // Auto-hide after 10 seconds
                setTimeout(function() {
                    $('#playerOverlayAd').fadeOut();
                }, 10000);
            }
        });
    });
</script>
@endsection