@extends('layouts.app')

@section('title', 'Watch Attack on Titan Episode 1 - AniStream')

@section('content')
<!-- Video Player Section -->
<section class="bg-black">
    <div class="max-w-7xl mx-auto">
        <!-- Video Player Container -->
        <div class="relative bg-black" style="padding-bottom: 56.25%; height: 0; overflow: hidden;">
            <!-- Custom HTML5 Video Player Mockup -->
            <div class="absolute inset-0 bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center">
                <div class="text-center text-white">
                    <div class="w-24 h-24 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M12 5v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Video Player Interface</h3>
                    <p class="text-purple-300 mb-4">Custom HLS.js player would be integrated here</p>
                    <div class="flex items-center justify-center space-x-4">
                        <button class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                            ▶️ Play Episode
                        </button>
                        <div class="text-sm text-purple-400">
                            Quality: 1080p HD | Subtitles: English
                        </div>
                    </div>
                </div>
            </div>

            <!-- Video Controls Overlay -->
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4">
                <div class="flex items-center space-x-4">
                    <!-- Progress Bar -->
                    <div class="flex-1">
                        <div class="w-full h-2 bg-gray-700 rounded-full">
                            <div class="h-full bg-gradient-to-r from-pink-500 to-purple-600 rounded-full" style="width: 35%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-white mt-1">
                            <span>08:24</span>
                            <span>24:00</span>
                        </div>
                    </div>
                    
                    <!-- Volume and Settings -->
                    <div class="flex items-center space-x-2">
                        <button class="text-white hover:text-purple-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
                            </svg>
                        </button>
                        <button class="text-white hover:text-purple-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                        <button class="text-white hover:text-purple-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Episode Info and Navigation -->
<section class="bg-slate-900 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Episode Details -->
            <div class="lg:col-span-2">
                <!-- Episode Header -->
                <div class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-purple-800/50 mb-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">Episode 1: To You, in 2000 Years</h1>
                            <p class="text-purple-300 mb-4">Attack on Titan • Season 1</p>
                            <div class="flex items-center space-x-4 text-sm">
                                <span class="text-green-400">24 minutes</span>
                                <span class="text-yellow-400">⭐ 9.2/10</span>
                                <span class="text-purple-400">Released: April 7, 2013</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button onclick="alert('Added to watchlist!')" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white p-2 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>
                            <button onclick="alert('Share feature coming soon!')" class="bg-white/10 backdrop-blur-md border border-purple-400/50 text-white p-2 rounded-lg hover:bg-white/20 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <p class="text-purple-200 leading-relaxed">
                        For over a century, humans have lived in fear of the Titans, gigantic creatures that devour humans for no apparent reason. The story begins when the Colossal Titan breaches the wall of Shiganshina District, allowing smaller Titans to enter and attack the population. During the chaos, Eren Yeager witnesses his mother being eaten by a Titan, sparking his desire for revenge against all Titans.
                    </p>
                </div>

                <!-- Episode Navigation -->
                <div class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-purple-800/50">
                    <h3 class="text-xl font-bold text-white mb-4">Episode Navigation</h3>
                    <div class="flex items-center justify-between">
                        <button disabled class="bg-gray-600 text-gray-400 px-6 py-3 rounded-lg font-semibold cursor-not-allowed">
                            ← Previous Episode
                        </button>
                        
                        <div class="text-center">
                            <div class="text-white font-semibold">Episode 1 of 87</div>
                            <div class="text-purple-300 text-sm">Season 1</div>
                        </div>

                        <a href="{{ route('episode.watch', ['anime' => 1, 'episode' => 2]) }}" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                            Next Episode →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Quality and Subtitle Options -->
                <div class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-purple-800/50 mb-6">
                    <h3 class="text-lg font-bold text-white mb-4">Playback Options</h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-purple-300 mb-2">Quality</label>
                        <select class="w-full px-3 py-2 bg-white/5 border border-purple-400/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option>1080p HD (Recommended)</option>
                            <option>720p HD</option>
                            <option>480p</option>
                            <option>360p</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-purple-300 mb-2">Subtitles</label>
                        <select class="w-full px-3 py-2 bg-white/5 border border-purple-400/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option>English (Default)</option>
                            <option>Japanese</option>
                            <option>Spanish</option>
                            <option>French</option>
                            <option>Off</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-purple-300 mb-2">Audio</label>
                        <select class="w-full px-3 py-2 bg-white/5 border border-purple-400/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option>Japanese (Original)</option>
                            <option>English Dub</option>
                        </select>
                    </div>
                </div>

                <!-- Up Next Episodes -->
                <div class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-purple-800/50">
                    <h3 class="text-lg font-bold text-white mb-4">Up Next</h3>
                    
                    <!-- Next Episode -->
                    <div class="space-y-3">
                        <a href="{{ route('episode.watch', ['anime' => 1, 'episode' => 2]) }}" class="block bg-white/5 rounded-lg p-3 hover:bg-white/10 transition-all duration-300">
                            <div class="flex items-center space-x-3">
                                <div class="w-16 h-12 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-white text-sm font-bold">2</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-white font-semibold text-sm">That Day</h4>
                                    <p class="text-purple-300 text-xs">24 min • ⭐ 9.0</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('episode.watch', ['anime' => 1, 'episode' => 3]) }}" class="block bg-white/5 rounded-lg p-3 hover:bg-white/10 transition-all duration-300">
                            <div class="flex items-center space-x-3">
                                <div class="w-16 h-12 bg-gradient-to-br from-green-600 to-teal-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-white text-sm font-bold">3</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-white font-semibold text-sm">A Dim Light Amid Despair</h4>
                                    <p class="text-purple-300 text-xs">24 min • ⭐ 9.4</p>
                                </div>
                            </div>
                        </a>

                        <div class="text-center pt-2">
                            <a href="{{ route('anime.show', 1) }}" class="text-purple-400 hover:text-purple-300 text-sm font-semibold">
                                View All Episodes →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Auto-play Next Episode Notification -->
<div id="autoplayNotification" class="fixed bottom-4 right-4 bg-gradient-to-r from-pink-500 to-purple-600 text-white p-4 rounded-xl shadow-2xl border border-purple-400 max-w-sm hidden">
    <div class="flex items-center space-x-3">
        <div class="w-12 h-8 bg-white/20 rounded flex items-center justify-center">
            <span class="text-sm font-bold">2</span>
        </div>
        <div class="flex-1">
            <h4 class="font-semibold text-sm">Up Next</h4>
            <p class="text-xs opacity-90">Episode 2: That Day</p>
        </div>
        <div class="text-center">
            <div class="text-xs opacity-75">Auto-play in</div>
            <div class="text-lg font-bold" id="countdown">15</div>
        </div>
    </div>
    <div class="flex items-center space-x-2 mt-3">
        <button onclick="cancelAutoplay()" class="bg-white/20 text-white px-3 py-1 rounded text-xs hover:bg-white/30 transition-all duration-300">
            Cancel
        </button>
        <a href="{{ route('episode.watch', ['anime' => 1, 'episode' => 2]) }}" class="bg-white text-purple-600 px-3 py-1 rounded text-xs font-semibold hover:bg-gray-100 transition-all duration-300">
            Play Now
        </a>
    </div>
</div>

<script>
// Simulate autoplay notification after 5 seconds
setTimeout(function() {
    $('#autoplayNotification').removeClass('hidden');
    
    let countdown = 15;
    const timer = setInterval(function() {
        countdown--;
        $('#countdown').text(countdown);
        
        if (countdown <= 0) {
            clearInterval(timer);
            // window.location.href = "{{ route('episode.watch', ['anime' => 1, 'episode' => 2]) }}";
        }
    }, 1000);
}, 5000);

function cancelAutoplay() {
    $('#autoplayNotification').addClass('hidden');
}

// Track watch progress (simulation)
let watchProgress = 0;
setInterval(function() {
    watchProgress += 1;
    // Simulate sending progress to server
    console.log('Watch progress:', watchProgress, 'seconds');
}, 1000);
</script>
@endsection