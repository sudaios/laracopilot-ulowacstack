<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AnimeStream - Watch Anime Online')</title>
    <meta name="description" content="@yield('description', 'Watch your favorite anime series online for free. High quality streaming with subtitles.')">
    <meta name="keywords" content="@yield('keywords', 'anime, streaming, watch anime, anime online, anime episodes')">
    <meta property="og:title" content="@yield('title', 'AnimeStream - Watch Anime Online')">
    <meta property="og:description" content="@yield('description', 'Watch your favorite anime series online for free.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .loading-spinner {
            position: fixed;
            top: ;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        
        .notification.error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        
        @media (max-width: 768px) {
            .mobile-menu {
                display: none;
            }
            
            .mobile-menu.show {
                display: block;
            }
            
            .notification {
                right: 10px;
                left: 10px;
                transform: translateY(-100px);
            }
            
            .notification.show {
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-blue-900 to-purple-900 min-h-screen text-white">
    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner"></div>
    </div>
    
    <!-- Notification Container -->
    <div id="notificationContainer"></div>
    
    <!-- Header Ad -->
    <div id="headerAd" class="w-full bg-gray-800 text-center py-2" style="display: none;">
        <div id="headerAdContent"></div>
    </div>
    
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-purple-800 via-blue-800 to-indigo-800 shadow-2xl sticky top-0 z-50 backdrop-blur-sm bg-opacity-90">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-pink-400 to-purple-400 bg-clip-text text-transparent hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-play-circle mr-2"></i>AnimeStream
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="nav-link text-lg font-medium hover:text-pink-300 transition-colors duration-300 {{ request()->routeIs('home') ? 'text-pink-300 border-b-2 border-pink-300' : 'text-white' }}">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="{{ route('anime.index') }}" class="nav-link text-lg font-medium hover:text-pink-300 transition-colors duration-300 {{ request()->routeIs('anime.*') ? 'text-pink-300 border-b-2 border-pink-300' : 'text-white' }}">
                        <i class="fas fa-list mr-2"></i>Browse
                    </a>
                    <a href="{{ route('watchlist') }}" class="nav-link text-lg font-medium hover:text-pink-300 transition-colors duration-300 {{ request()->routeIs('watchlist') ? 'text-pink-300 border-b-2 border-pink-300' : 'text-white' }}">
                        <i class="fas fa-heart mr-2"></i>Watchlist
                    </a>
                    <a href="{{ route('admin.login') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 px-6 py-2 rounded-full font-semibold hover:from-pink-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-cog mr-2"></i>Admin
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white hover:text-pink-300 transition-colors duration-300" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <div class="mobile-menu md:hidden py-4 border-t border-purple-700">
                <div class="flex flex-col space-y-4">
                    <a href="{{ route('home') }}" class="text-lg font-medium hover:text-pink-300 transition-colors duration-300 {{ request()->routeIs('home') ? 'text-pink-300' : 'text-white' }} py-2">
                        <i class="fas fa-home mr-3"></i>Home
                    </a>
                    <a href="{{ route('anime.index') }}" class="text-lg font-medium hover:text-pink-300 transition-colors duration-300 {{ request()->routeIs('anime.*') ? 'text-pink-300' : 'text-white' }} py-2">
                        <i class="fas fa-list mr-3"></i>Browse
                    </a>
                    <a href="{{ route('watchlist') }}" class="text-lg font-medium hover:text-pink-300 transition-colors duration-300 {{ request()->routeIs('watchlist') ? 'text-pink-300' : 'text-white' }} py-2">
                        <i class="fas fa-heart mr-3"></i>Watchlist
                    </a>
                    <a href="{{ route('admin.login') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 px-6 py-3 rounded-full font-semibold hover:from-pink-600 hover:to-purple-700 transition-all duration-300 text-center">
                        <i class="fas fa-cog mr-2"></i>Admin
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer Ad -->
    <div id="footerAd" class="w-full bg-gray-800 text-center py-4 mt-8" style="display: none;">
        <div id="footerAdContent"></div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-900 via-purple-900 to-indigo-900 text-white py-12 mt-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold bg-gradient-to-r from-pink-400 to-purple-400 bg-clip-text text-transparent">
                        <i class="fas fa-play-circle mr-2"></i>AnimeStream
                    </h3>
                    <p class="text-gray-300 leading-relaxed">Your ultimate destination for streaming the best anime series with high-quality video and subtitles.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-pink-400 transition-colors duration-300 text-xl">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-pink-400 transition-colors duration-300 text-xl">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-pink-400 transition-colors duration-300 text-xl">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-pink-400 transition-colors duration-300 text-xl">
                            <i class="fab fa-discord"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-pink-300">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-pink-300 transition-colors duration-300 flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Home</a></li>
                        <li><a href="{{ route('anime.index') }}" class="text-gray-300 hover:text-pink-300 transition-colors duration-300 flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Browse Anime</a></li>
                        <li><a href="{{ route('watchlist') }}" class="text-gray-300 hover:text-pink-300 transition-colors duration-300 flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>My Watchlist</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-pink-300 transition-colors duration-300 flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Top Rated</a></li>
                    </ul>
                </div>
                
                <!-- Genres -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-pink-300">Popular Genres</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-pink-300 transition-colors duration-300 flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Action</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-pink-300 transition-colors duration-300 flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Adventure</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-pink-300 transition-colors duration-300 flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Romance</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-pink-300 transition-colors duration-300 flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Comedy</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-pink-300">Contact</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-300">
                            <i class="fas fa-envelope mr-3 text-pink-400"></i>
                            <span>support@animestream.com</span>
                        </li>
                        <li class="flex items-center text-gray-300">
                            <i class="fas fa-phone mr-3 text-pink-400"></i>
                            <span>+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center text-gray-300">
                            <i class="fas fa-map-marker-alt mr-3 text-pink-400"></i>
                            <span>123 Anime Street, Tokyo, Japan</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-purple-800 mt-8 pt-8 text-center">
                <p class="text-gray-400">© {{ date('Y') }} AnimeStream. All rights reserved.</p>
                <p class="text-gray-500 mt-2">Made with ❤️ by LaraCopilot</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Global loading spinner
        function showLoading() {
            $('#loadingSpinner').show();
        }
        
        function hideLoading() {
            $('#loadingSpinner').hide();
        }
        
        // Page transition loading
        $(document).on('click', 'a:not([target="_blank"]):not([href^="#"]):not([onclick])', function(e) {
            const href = $(this).attr('href');
            if (href && href !== '#' && !href.startsWith('javascript:')) {
                showLoading();
                setTimeout(() => {
                    if (window.location.href === href) {
                        hideLoading();
                    }
                }, 5000);
            }
        });
        
        // Hide loading on page load
        $(window).on('load', function() {
            hideLoading();
        });
        
        // Mobile menu toggle
        function toggleMobileMenu() {
            $('.mobile-menu').toggleClass('show');
        }
        
        // Notification system
        function showNotification(message, type = 'success') {
            const notification = $(`
                <div class="notification ${type}">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
                    ${message}
                </div>
            `);
            
            $('#notificationContainer').append(notification);
            
            setTimeout(() => {
                notification.addClass('show');
            }, 100);
            
            setTimeout(() => {
                notification.removeClass('show');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }
        
        // Load ads
        function loadAds() {
            $.get('/api/ads', function(data) {
                if (data.header_ad && data.header_ad.content) {
                    $('#headerAdContent').html(data.header_ad.content);
                    $('#headerAd').show();
                }
                
                if (data.footer_ad && data.footer_ad.content) {
                    $('#footerAdContent').html(data.footer_ad.content);
                    $('#footerAd').show();
                }
            }).fail(function() {
                // Ads failed to load, continue without them
            });
        }
        
        // Load ads on page load
        $(document).ready(function() {
            loadAds();
        });
        
        // Global notification handler for watchlist actions
        window.showWatchlistNotification = function(message) {
            showNotification(message, 'success');
        };
        
        window.showErrorNotification = function(message) {
            showNotification(message, 'error');
        };
    </script>
</body>
</html>