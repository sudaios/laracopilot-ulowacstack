@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen">
    <!-- Video Player Section -->
    <div class="relative">
        <!-- Ad Banner Top -->
        <div class="bg-gradient-to-r from-red-600 to-pink-600 text-white text-center py-2">
            <p class="text-sm">🎯 Premium Ad Space - Contact us for advertising opportunities</p>
        </div>

        <div class="container mx-auto px-4 py-6">
            <div class="bg-black rounded-lg overflow-hidden shadow-2xl">
                <div class="relative">
                    <video id="videoPlayer" class="w-full h-96 md:h-[500px] lg:h-[600px]" controls preload="metadata">
                        <source src="{{ $episode->video_url }}" type="video/mp4">
                        @if($episode->subtitle_url)
                            <track kind="subtitles" src="{{ $episode->subtitle_url }}" srclang="en" label="English" default>
                        @endif
                        Your browser does not support the video tag.
                    </video>
                    
                    <!-- Custom Player Controls Overlay -->
                    <div id="playerControls" class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4">
                        <div class="flex items-center justify-between text-white">
                            <div class="flex items-center space-x-4">
                                <button id="playPauseBtn" class="hover:text-purple-400 transition-colors">
                                    <i class="fas fa-play text-xl"></i>
                                </button>
                                <div class="flex items-center space-x-2">
                                    <span id="currentTime" class="text-sm">00:00</span>
                                    <div class="w-32 h-1 bg-gray-600 rounded-full overflow-hidden">
                                        <div id="progressBar" class="h-full bg-purple-500 transition-all duration-300" style="width: 0%"></div>
                                    </div>
                                    <span id="totalTime" class="text-sm">00:00</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <!-- Quality Selector -->
                                <select id="qualitySelector" class="bg-black/50 border border-gray-600 rounded px-2 py-1 text-sm">
                                    <option value="1080p">1080p HD</option>
                                    <option value="720p" selected>720p HD</option>
                                    <option value="480p">480p</option>
                                    <option value="360p">360p</option>
                                </select>
                                
                                <!-- Subtitle Toggle -->
                                @if($episode->subtitle_url)
                                <button id="subtitleBtn" class="hover:text-purple-400 transition-colors">
                                    <i class="fas fa-closed-captioning text-lg"></i>
                                </button>
                                @endif
                                
                                <!-- Next Episode -->
                                @if($nextEpisode)
                                <a href="{{ route('episodes.show', [$anime->slug, $nextEpisode->id]) }}" 
                                   class="bg-purple-600 hover:bg-purple-700 px-3 py-1 rounded text-sm font-medium transition-colors">
                                    Next Episode
                                </a>
                                @endif
                                
                                <button id="fullscreenBtn" class="hover:text-purple-400 transition-colors">
                                    <i class="fas fa-expand text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ad Overlay -->
                    <div id="adOverlay" class="absolute top-4 right-4 bg-black/80 rounded-lg p-3 text-white text-sm max-w-xs">
                        <div class="flex items-center justify-between mb-2">
                            <span>Sponsored Content</span>
                            <button id="closeAd" class="text-gray-400 hover:text-white">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <p>🚀 Upgrade to Premium for ad-free streaming!</p>
                        <button class="bg-gradient-to-r from-purple-600 to-pink-600 w-full mt-2 py-1 rounded text-xs font-medium">
                            Learn More
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Episode Info -->
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Episode Header -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h1 class="text-2xl font-bold text-white mb-2">{{ $episode->title }}</h1>
                            <p class="text-purple-300">{{ $anime->title }} - Episode {{ $episode->episode_number }}</p>
                        </div>
                        
                        @auth
                        <div class="flex space-x-2">
                            <button onclick="toggleWatchlist()" id="watchlistBtn" 
                                    class="bg-gradient-to-r {{ $inWatchlist ? 'from-green-600 to-emerald-600' : 'from-purple-600 to-pink-600' }} hover:shadow-lg px-4 py-2 rounded-lg text-white font-medium transition-all">
                                <i class="fas {{ $inWatchlist ? 'fa-check' : 'fa-plus' }} mr-2"></i>
                                {{ $inWatchlist ? 'In Watchlist' : 'Add to Watchlist' }}
                            </button>
                        </div>
                        @endauth
                    </div>
                    
                    @if($episode->description)
                    <p class="text-gray-300 leading-relaxed">{{ $episode->description }}</p>
                    @endif
                    
                    <!-- Episode Navigation -->
                    <div class="flex items-center justify-between mt-6 pt-4 border-t border-white/20">
                        @if($previousEpisode)
                        <a href="{{ route('episodes.show', [$anime->slug, $previousEpisode->id]) }}" 
                           class="flex items-center space-x-2 bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-chevron-left"></i>
                            <span>Previous Episode</span>
                        </a>
                        @else
                        <div></div>
                        @endif
                        
                        @if($nextEpisode)
                        <a href="{{ route('episodes.show', [$anime->slug, $nextEpisode->id]) }}" 
                           class="flex items-center space-x-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg px-4 py-2 rounded-lg transition-all">
                            <span>Next Episode</span>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Anime Info -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <div class="flex space-x-4">
                        @if($anime->poster)
                        <img src="{{ $anime->poster }}" alt="{{ $anime->title }}" 
                             class="w-24 h-32 object-cover rounded-lg">
                        @endif
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-white mb-2">{{ $anime->title }}</h2>
                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach($anime->genres as $genre)
                                <span class="bg-gradient-to-r from-purple-600/30 to-pink-600/30 border border-purple-500/50 px-3 py-1 rounded-full text-xs text-purple-200">
                                    {{ $genre->name }}
                                </span>
                                @endforeach
                            </div>
                            <div class="text-sm text-gray-300 space-y-1">
                                <p><span class="text-purple-300">Status:</span> {{ ucfirst($anime->status) }}</p>
                                <p><span class="text-purple-300">Episodes:</span> {{ $anime->total_episodes }}</p>
                                <p><span class="text-purple-300">Rating:</span> ⭐ {{ $anime->rating }}/10</p>
                                @if($anime->studio)
                                <p><span class="text-purple-300">Studio:</span> {{ $anime->studio }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Episode List -->
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <h3 class="text-lg font-bold text-white mb-4">All Episodes</h3>
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($allEpisodes as $ep)
                        <a href="{{ route('episodes.show', [$anime->slug, $ep->id]) }}" 
                           class="flex items-center justify-between p-3 rounded-lg transition-colors {{ $ep->id === $episode->id ? 'bg-purple-600/50 border border-purple-400' : 'bg-white/5 hover:bg-white/10' }}">
                            <div>
                                <p class="text-white font-medium">Episode {{ $ep->episode_number }}</p>
                                <p class="text-sm text-gray-300 truncate">{{ $ep->title }}</p>
                            </div>
                            @if($ep->id === $episode->id)
                            <i class="fas fa-play text-purple-400"></i>
                            @endif
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Preview Video -->
                @if($episode->preview_url)
                <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                    <h3 class="text-lg font-bold text-white mb-4">Episode Preview</h3>
                    <video class="w-full rounded-lg" controls>
                        <source src="{{ $episode->preview_url }}" type="video/mp4">
                    </video>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
const video = document.getElementById('videoPlayer');
const playPauseBtn = document.getElementById('playPauseBtn');
const progressBar = document.getElementById('progressBar');
const currentTimeSpan = document.getElementById('currentTime');
const totalTimeSpan = document.getElementById('totalTime');
const qualitySelector = document.getElementById('qualitySelector');
const subtitleBtn = document.getElementById('subtitleBtn');
const fullscreenBtn = document.getElementById('fullscreenBtn');
const adOverlay = document.getElementById('adOverlay');
const closeAdBtn = document.getElementById('closeAd');

// Play/Pause functionality
playPauseBtn.addEventListener('click', () => {
    if (video.paused) {
        video.play();
        playPauseBtn.innerHTML = '<i class="fas fa-pause text-xl"></i>';
    } else {
        video.pause();
        playPauseBtn.innerHTML = '<i class="fas fa-play text-xl"></i>';
    }
});

// Update progress bar and time
video.addEventListener('timeupdate', () => {
    const progress = (video.currentTime / video.duration) * 100;
    progressBar.style.width = progress + '%';
    currentTimeSpan.textContent = formatTime(video.currentTime);
    
    // Track watch progress
    @auth
    if (video.currentTime > 10) { // Start tracking after 10 seconds
        trackWatchProgress();
    }
    @endauth
});

video.addEventListener('loadedmetadata', () => {
    totalTimeSpan.textContent = formatTime(video.duration);
});

// Quality selector
qualitySelector.addEventListener('change', (e) => {
    const currentTime = video.currentTime;
    // In a real implementation, you would switch video sources here
    console.log('Quality changed to:', e.target.value);
    video.currentTime = currentTime;
});

// Subtitle toggle
if (subtitleBtn) {
    subtitleBtn.addEventListener('click', () => {
        const tracks = video.textTracks;
        if (tracks.length > 0) {
            const track = tracks[0];
            track.mode = track.mode === 'showing' ? 'hidden' : 'showing';
            subtitleBtn.classList.toggle('text-purple-400');
        }
    });
}

// Fullscreen
fullscreenBtn.addEventListener('click', () => {
    if (video.requestFullscreen) {
        video.requestFullscreen();
    }
});

// Close ad overlay
closeAdBtn.addEventListener('click', () => {
    adOverlay.style.display = 'none';
});

// Auto-hide ad after 10 seconds
setTimeout(() => {
    if (adOverlay) {
        adOverlay.style.display = 'none';
    }
}, 10000);

function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = Math.floor(seconds % 60);
    return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
}

@auth
let watchProgressTimer;

function trackWatchProgress() {
    clearTimeout(watchProgressTimer);
    watchProgressTimer = setTimeout(() => {
        const completed = (video.currentTime / video.duration) > 0.9;
        
        fetch('/watch-history/track', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                episode_id: {{ $episode->id }},
                watch_time: Math.floor(video.currentTime),
                completed: completed
            })
        });
    }, 5000); // Update every 5 seconds
}

function toggleWatchlist() {
    fetch('/watchlist/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            anime_id: {{ $anime->id }}
        })
    })
    .then(response => response.json())
    .then(data => {
        const btn = document.getElementById('watchlistBtn');
        if (data.in_watchlist) {
            btn.className = 'bg-gradient-to-r from-green-600 to-emerald-600 hover:shadow-lg px-4 py-2 rounded-lg text-white font-medium transition-all';
            btn.innerHTML = '<i class="fas fa-check mr-2"></i>In Watchlist';
        } else {
            btn.className = 'bg-gradient-to-r from-purple-600 to-pink-600 hover:shadow-lg px-4 py-2 rounded-lg text-white font-medium transition-all';
            btn.innerHTML = '<i class="fas fa-plus mr-2"></i>Add to Watchlist';
        }
    });
}

// Resume playback from watch history
@if($watchProgress && $watchProgress->watch_time > 30)
video.addEventListener('loadeddata', () => {
    if (confirm('Resume from where you left off ({{ gmdate("H:i:s", $watchProgress->watch_time) }})?')) {
        video.currentTime = {{ $watchProgress->watch_time }};
    }
});
@endif
@endauth
</script>
@endsection