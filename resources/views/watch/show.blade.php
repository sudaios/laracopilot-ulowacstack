@extends('layouts.app')

@section('title', $episode->anime->title . ' - Episode ' . $episode->episode_number)

@section('content')
<div class="min-h-screen bg-black">
    <!-- Video Player -->
    <div class="relative">
        <video id="videoPlayer" class="w-full h-screen object-contain" controls preload="metadata">
            <source src="{{ $episode->video_url }}" type="video/mp4">
            @if($episode->subtitles)
                @foreach(json_decode($episode->subtitles, true) as $subtitle)
                <track kind="subtitles" src="{{ $subtitle['url'] }}" srclang="{{ $subtitle['lang'] }}" label="{{ $subtitle['label'] }}">
                @endforeach
            @endif
            Your browser does not support the video tag.
        </video>

        <!-- Video Controls Overlay -->
        <div id="videoControls" class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/60 opacity-0 hover:opacity-100 transition-opacity duration-300 pointer-events-none">
            <div class="absolute top-6 left-6 pointer-events-auto">
                <a href="{{ route('anime.show', $episode->anime) }}" class="inline-flex items-center text-white bg-black/50 hover:bg-black/70 px-4 py-2 rounded-lg transition-all duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Anime
                </a>
            </div>

            <div class="absolute top-6 right-6 flex space-x-3 pointer-events-auto">
                @auth
                <!-- Watchlist Toggle -->
                <button onclick="toggleWatchlist()" id="watchlistBtn" class="text-white bg-black/50 hover:bg-black/70 p-3 rounded-lg transition-all duration-200">
                    <svg class="w-5 h-5" fill="{{ $isInWatchlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </button>

                <!-- Download Button -->
                @if($episode->anime->allow_download)
                <button onclick="downloadEpisode()" class="text-white bg-black/50 hover:bg-black/70 p-3 rounded-lg transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-4-4m4 4l4-4m-6-8h8a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2z"></path>
                    </svg>
                </button>
                @endif

                <!-- Report Broken -->
                <button onclick="reportBroken()" class="text-white bg-black/50 hover:bg-black/70 p-3 rounded-lg transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </button>
                @endauth
            </div>

            <!-- Bottom Controls -->
            <div class="absolute bottom-6 left-6 right-6 pointer-events-auto">
                <div class="flex items-center justify-between text-white mb-4">
                    <div>
                        <h1 class="text-2xl font-bold">{{ $episode->anime->title }}</h1>
                        <p class="text-lg opacity-80">Episode {{ $episode->episode_number }}: {{ $episode->title }}</p>
                    </div>
                    
                    <div class="flex space-x-3">
                        <!-- Skip Intro -->
                        <button onclick="skipIntro()" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition-all duration-200">
                            Skip Intro
                        </button>

                        @if($nextEpisode)
                        <!-- Next Episode -->
                        <a href="{{ route('watch.episode', $nextEpisode) }}" class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-lg transition-all duration-200">
                            Next Episode
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Progress Bar (if user has progress) -->
                @auth
                @if($watchProgress)
                <div class="mb-4">
                    <div class="flex justify-between text-sm mb-1">
                        <span>Resume from {{ gmdate('H:i:s', $watchProgress->watch_time) }}</span>
                        <span>{{ gmdate('H:i:s', $watchProgress->total_time) }}</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($watchProgress->watch_time / $watchProgress->total_time) * 100 }}%"></div>
                    </div>
                </div>
                @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Episode Navigation -->
    <div class="bg-slate-900 p-6">
        <div class="container mx-auto">
            <h2 class="text-xl font-bold text-white mb-4">Episodes</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-3">
                @foreach($episodes as $ep)
                <a href="{{ route('watch.episode', $ep) }}" class="block p-3 rounded-lg {{ $ep->id === $episode->id ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition-all duration-200 text-center">
                    <div class="font-semibold">{{ $ep->episode_number }}</div>
                    <div class="text-xs opacity-75 truncate">{{ $ep->title }}</div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Report Modal -->
<div id="reportModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Report Broken Video</h2>
        
        <form id="reportForm">
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Description (Optional)</label>
                <textarea id="reportDescription" rows="4" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Describe the issue..."></textarea>
            </div>
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeReportModal()" class="px-6 py-3 bg-slate-200 text-slate-700 rounded-xl font-semibold hover:bg-slate-300 transition-all duration-200">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl font-semibold hover:from-red-600 hover:to-red-700 transition-all duration-200">
                    Submit Report
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const video = document.getElementById('videoPlayer');
const episodeId = {{ $episode->id }};
let progressInterval;

// Auto-resume from last position
@auth
@if($watchProgress && $watchProgress->watch_time > 30)
video.addEventListener('loadedmetadata', () => {
    video.currentTime = {{ $watchProgress->watch_time }};
});
@endif
@endauth

// Track progress
video.addEventListener('play', () => {
    progressInterval = setInterval(updateProgress, 5000);
});

video.addEventListener('pause', () => {
    clearInterval(progressInterval);
    updateProgress();
});

video.addEventListener('ended', () => {
    clearInterval(progressInterval);
    updateProgress();
    
    @if($nextEpisode && $episode->auto_play_next)
    // Auto-play next episode after 5 seconds
    setTimeout(() => {
        if (confirm('Auto-playing next episode in 5 seconds. Cancel?')) {
            return;
        }
        window.location.href = '{{ $nextEpisode ? route("watch.episode", $nextEpisode) : "#" }}';
    }, 5000);
    @endif
});

function updateProgress() {
    @auth
    if (video.currentTime > 0) {
        fetch('{{ route("watch.progress") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                episode_id: episodeId,
                watch_time: Math.floor(video.currentTime),
                total_time: Math.floor(video.duration)
            })
        });
    }
    @endauth
}

function skipIntro() {
    video.currentTime = {{ $episode->intro_end ?? 40 }};
}

@auth
function toggleWatchlist() {
    const isInWatchlist = {{ $isInWatchlist ? 'true' : 'false' }};
    const url = isInWatchlist ? 
        '{{ route("watchlist.remove", $episode->anime) }}' : 
        '{{ route("watchlist.add", $episode->anime) }}';
    const method = isInWatchlist ? 'DELETE' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function downloadEpisode() {
    fetch('{{ route("episode.download", $episode) }}')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const a = document.createElement('a');
            a.href = data.download_url;
            a.download = data.filename;
            a.click();
        }
    });
}

function reportBroken() {
    document.getElementById('reportModal').classList.remove('hidden');
    document.getElementById('reportModal').classList.add('flex');
}

function closeReportModal() {
    document.getElementById('reportModal').classList.add('hidden');
    document.getElementById('reportModal').classList.remove('flex');
}

document.getElementById('reportForm').addEventListener('submit', (e) => {
    e.preventDefault();
    
    fetch('{{ route("watch.report") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            episode_id: episodeId,
            description: document.getElementById('reportDescription').value
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeReportModal();
            alert('Report submitted successfully!');
        }
    });
});
@endauth
</script>
@endsection