@extends('layouts.app')

@section('title', $anime['title'] . ' Episode ' . $episode['episode_number'] . ' - Watch Online | AnimeStream')
@section('description', 'Watch ' . $anime['title'] . ' Episode ' . $episode['episode_number'] . ' - ' . $episode['title'] . ' online for free with high quality video.')
@section('keywords', $anime['title'] . ', episode ' . $episode['episode_number'] . ', watch anime online, anime streaming')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Video Player Section -->
    <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl overflow-hidden shadow-2xl mb-8">
        <div class="relative">
            <!-- Video Player -->
            <div class="relative bg-black" style="padding-bottom: 56.25%;">
                <video id="animePlayer" class="absolute inset-0 w-full h-full" controls poster="{{ $episode['thumbnail'] }}">
                    <source src="{{ $episode['video_url'] }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
                <!-- Player Controls Overlay -->
                <div id="playerControls" class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4 opacity-0 hover:opacity-100 transition-opacity duration-300">
                    <div class="flex items-center justify-between text-white">
                        <div class="flex items-center space-x-4">
                            <button id="playPauseBtn" class="text-2xl hover:text-blue-400 transition-colors">
                                <i class="fas fa-play"></i>
                            </button>
                            
                            <button id="skipIntroBtn" class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded text-sm transition-colors">
                                Skip Intro
                            </button>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <button id="pipBtn" class="hover:text-blue-400 transition-colors" title="Picture in Picture">
                                <i class="fas fa-external-link-alt"></i>
                            </button>
                            
                            <button id="fullscreenBtn" class="hover:text-blue-400 transition-colors" title="Fullscreen">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Next Episode Button -->
                @if(isset($episodes) && count($episodes) > $episode['episode_number'])
                    <div class="absolute top-4 right-4">
                        <a href="{{ route('anime.episode', [$anime['id'], $episode['episode_number'] + 1]) }}" 
                           id="nextEpisodeBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-semibold transition-colors shadow-lg">
                            <i class="fas fa-forward mr-2"></i>Next Episode
                        </a>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Episode Info -->
        <div class="p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                <div class="flex-1">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-2">
                        {{ $anime['title'] }}
                    </h1>
                    <h2 class="text-lg sm:text-xl text-blue-400 mb-4">
                        Episode {{ $episode['episode_number'] }}: {{ $episode['title'] }}
                    </h2>
                    
                    <div class="flex flex-wrap gap-4 text-gray-300 mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-2 text-green-400"></i>
                            <span>{{ $episode['duration'] }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2 text-blue-400"></i>
                            <span>{{ $episode['release_date'] }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-eye mr-2 text-purple-400"></i>
                            <span>{{ number_format($episode['views']) }} views</span>
                        </div>
                    </div>
                    
                    <p class="text-gray-300 leading-relaxed">{{ $episode['description'] }}</p>
                </div>
                
                <div class="mt-6 lg:mt-0 lg:ml-8">
                    <div class="flex flex-col space-y-3">
                        <button onclick="addToWatchlist({{ $anime['id'] }}, '{{ $anime['title'] }}')" 
                                class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-heart mr-2"></i>Add to Watchlist
                        </button>
                        
                        <a href="{{ route('anime.show', $anime['id']) }}" 
                           class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition-colors text-center">
                            <i class="fas fa-list mr-2"></i>All Episodes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Episode Navigation -->
    @if(isset($episodes) && count($episodes) > 1)
        <div class="bg-gradient-to-r from-purple-800 to-indigo-800 rounded-2xl p-6 sm:p-8 shadow-2xl mb-8">
            <h3 class="text-xl sm:text-2xl font-bold text-white mb-6">
                <i class="fas fa-list mr-3"></i>Episode List
            </h3>
            
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 xl:grid-cols-10 gap-3">
                @foreach($episodes as $ep)
                    <a href="{{ route('anime.episode', [$anime['id'], $ep['episode_number']]) }}" 
                       class="episode-nav-btn {{ $ep['episode_number'] == $episode['episode_number'] ? 'bg-pink-500 text-white' : 'bg-gray-700 hover:bg-gray-600 text-gray-300' }} 
                              px-4 py-3 rounded-lg text-center font-semibold transition-all duration-300 transform hover:scale-105">
                        {{ $ep['episode_number'] }}
                    </a>
                @endforeach
            </div>
            
            <!-- Navigation Buttons -->
            <div class="flex justify-between mt-6">
                @if($episode['episode_number'] > 1)
                    <a href="{{ route('anime.episode', [$anime['id'], $episode['episode_number'] - 1]) }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-chevron-left mr-2"></i>Previous Episode
                    </a>
                @else
                    <div></div>
                @endif
                
                @if($episode['episode_number'] < count($episodes))
                    <a href="{{ route('anime.episode', [$anime['id'], $episode['episode_number'] + 1]) }}" 
                       class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        Next Episode<i class="fas fa-chevron-right ml-2"></i>
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>

<script>
$(document).ready(function() {
    const player = document.getElementById('animePlayer');
    const playPauseBtn = document.getElementById('playPauseBtn');
    const fullscreenBtn = document.getElementById('fullscreenBtn');
    const pipBtn = document.getElementById('pipBtn');
    const skipIntroBtn = document.getElementById('skipIntroBtn');
    const nextEpisodeBtn = document.getElementById('nextEpisodeBtn');
    
    // Play/Pause functionality
    playPauseBtn.addEventListener('click', function() {
        if (player.paused) {
            player.play();
            this.innerHTML = '<i class="fas fa-pause"></i>';
        } else {
            player.pause();
            this.innerHTML = '<i class="fas fa-play"></i>';
        }
    });
    
    // Update play/pause button based on player state
    player.addEventListener('play', function() {
        playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
    });
    
    player.addEventListener('pause', function() {
        playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
    });
    
    // Fullscreen functionality
    fullscreenBtn.addEventListener('click', function() {
        if (player.requestFullscreen) {
            player.requestFullscreen();
        } else if (player.webkitRequestFullscreen) {
            player.webkitRequestFullscreen();
        } else if (player.msRequestFullscreen) {
            player.msRequestFullscreen();
        }
    });
    
    // Picture-in-Picture functionality
    pipBtn.addEventListener('click', function() {
        if (document.pictureInPictureEnabled && !player.disablePictureInPicture) {
            if (document.pictureInPictureElement) {
                document.exitPictureInPicture();
            } else {
                player.requestPictureInPicture();
            }
        }
    });
    
    // Skip intro functionality (skip 90 seconds)
    skipIntroBtn.addEventListener('click', function() {
        player.currentTime += 90;
        showNotification('Skipped intro!', 'success');
    });
    
    // Auto-play next episode when current episode ends
    player.addEventListener('ended', function() {
        if (nextEpisodeBtn) {
            showNotification('Episode finished! Playing next episode in 5 seconds...', 'success');
            setTimeout(function() {
                window.location.href = nextEpisodeBtn.href;
            }, 5000);
        }
    });
    
    // Save episode progress
    let progressTimer;
    player.addEventListener('timeupdate', function() {
        clearTimeout(progressTimer);
        progressTimer = setTimeout(function() {
            const progress = {
                anime_id: {{ $anime['id'] }},
                episode_number: {{ $episode['episode_number'] }},
                current_time: player.currentTime,
                duration: player.duration,
                progress_percentage: (player.currentTime / player.duration) * 100,
                updated_at: new Date().toISOString()
            };
            
            localStorage.setItem(`episode_progress_{{ $anime['id'] }}_{{ $episode['episode_number'] }}`, JSON.stringify(progress));
        }, 1000);
    });
    
    // Load saved progress
    const savedProgress = localStorage.getItem(`episode_progress_{{ $anime['id'] }}_{{ $episode['episode_number'] }}`);
    if (savedProgress) {
        const progress = JSON.parse(savedProgress);
        if (progress.progress_percentage > 10 && progress.progress_percentage < 90) {
            const resumeTime = Math.floor(progress.current_time);
            if (confirm(`Resume from ${Math.floor(resumeTime / 60)}:${String(resumeTime % 60).padStart(2, '0')}?`)) {
                player.currentTime = progress.current_time;
            }
        }
    }
    
    // Keyboard shortcuts
    $(document).keydown(function(e) {
        if (e.target.tagName.toLowerCase() !== 'input') {
            switch(e.keyCode) {
                case 32: // Space bar - play/pause
                    e.preventDefault();
                    playPauseBtn.click();
                    break;
                case 70: // F key - fullscreen
                    e.preventDefault();
                    fullscreenBtn.click();
                    break;
                case 77: // M key - mute
                    e.preventDefault();
                    player.muted = !player.muted;
                    break;
                case 37: // Left arrow - rewind 10 seconds
                    e.preventDefault();
                    player.currentTime -= 10;
                    break;
                case 39: // Right arrow - forward 10 seconds
                    e.preventDefault();
                    player.currentTime += 10;
                    break;
            }
        }
    });
});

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
</script>
@endsection