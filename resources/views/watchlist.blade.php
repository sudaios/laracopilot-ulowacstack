@extends('layouts.app')

@section('title', 'My Watchlist - AnimeStream')
@section('description', 'Manage your personal anime watchlist. Keep track of your favorite anime series and episodes.')
@section('keywords', 'anime watchlist, my anime list, favorite anime, watch later')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl sm:text-5xl font-bold bg-gradient-to-r from-pink-400 to-purple-400 bg-clip-text text-transparent mb-4">
            <i class="fas fa-heart mr-4"></i>My Watchlist
        </h1>
        <p class="text-xl text-gray-300">Keep track of your favorite anime series</p>
    </div>
    
    <!-- Watchlist Content -->
    <div id="watchlistContent" class="min-h-96">
        <!-- Content will be loaded by JavaScript -->
    </div>
</div>

<script>
$(document).ready(function() {
    loadWatchlist();
});

function loadWatchlist() {
    const watchlist = JSON.parse(localStorage.getItem('watchlist') || '[]');
    const contentDiv = $('#watchlistContent');
    
    if (watchlist.length === 0) {
        contentDiv.html(`
            <div class="text-center py-16">
                <i class="fas fa-heart-broken text-6xl text-gray-600 mb-6"></i>
                <h3 class="text-2xl font-bold text-gray-400 mb-4">Your watchlist is empty</h3>
                <p class="text-gray-500 mb-8">Start adding anime to your watchlist to keep track of what you want to watch!</p>
                <a href="{{ route('anime.index') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 px-8 py-4 rounded-full text-xl font-bold hover:from-pink-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-search mr-2"></i>Browse Anime
                </a>
            </div>
        `);
        return;
    }
    
    let html = `
        <div class="bg-gradient-to-r from-purple-800 to-indigo-800 rounded-2xl p-6 sm:p-8 mb-8 shadow-2xl">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white mb-2">Your Collection</h2>
                    <p class="text-gray-300">${watchlist.length} anime in your watchlist</p>
                </div>
                <button onclick="clearWatchlist()" class="mt-4 sm:mt-0 bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                    <i class="fas fa-trash mr-2"></i>Clear All
                </button>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8">
    `;
    
    watchlist.forEach(function(item, index) {
        const addedDate = new Date(item.added_at).toLocaleDateString();
        html += `
            <div class="group relative bg-gradient-to-br from-purple-800 to-indigo-900 rounded-2xl overflow-hidden shadow-2xl hover:shadow-purple-500/25 transition-all duration-500 transform hover:scale-105">
                <div class="aspect-w-3 aspect-h-4 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=600&fit=crop" alt="${item.title}" class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Play Button Overlay -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <a href="/anime/${item.id}" class="bg-pink-500 hover:bg-pink-600 text-white rounded-full p-4 transform hover:scale-110 transition-all duration-300 shadow-2xl">
                            <i class="fas fa-play text-2xl ml-1"></i>
                        </a>
                    </div>
                    
                    <!-- Remove Button -->
                    <button onclick="removeFromWatchlist(${index})" class="absolute top-4 right-4 bg-red-500 hover:bg-red-600 text-white rounded-full p-2 opacity-0 group-hover:opacity-100 transition-all duration-300 shadow-lg">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-pink-300 transition-colors duration-300">
                        ${item.title}
                    </h3>
                    <p class="text-gray-300 text-sm mb-4">Added on ${addedDate}</p>
                    
                    <div class="flex items-center justify-between">
                        <a href="/anime/${item.id}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-300">
                            <i class="fas fa-play mr-1"></i>Watch Now
                        </a>
                        
                        <button onclick="removeFromWatchlist(${index})" class="text-red-400 hover:text-red-300 transition-colors duration-300">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    contentDiv.html(html);
}

function removeFromWatchlist(index) {
    const watchlist = JSON.parse(localStorage.getItem('watchlist') || '[]');
    const removedItem = watchlist[index];
    
    watchlist.splice(index, 1);
    localStorage.setItem('watchlist', JSON.stringify(watchlist));
    
    showNotification(`"${removedItem.title}" removed from watchlist`, 'success');
    loadWatchlist();
}

function clearWatchlist() {
    if (confirm('Are you sure you want to clear your entire watchlist? This action cannot be undone.')) {
        localStorage.removeItem('watchlist');
        showNotification('Watchlist cleared successfully', 'success');
        loadWatchlist();
    }
}
</script>
@endsection