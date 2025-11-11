<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - AnimeStream')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .sidebar {
            transition: transform 0.3s ease;
        }
        
        .sidebar.mobile-hidden {
            transform: translateX(-100%);
        }
        
        .confirmation-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .confirmation-modal.show {
            display: flex;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 50;
                height: 100vh;
            }
            
            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Confirmation Modal -->
    <div id="confirmationModal" class="confirmation-modal">
        <div class="bg-white rounded-lg shadow-xl p-6 max-w-md mx-4">
            <div class="flex items-center mb-4">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl mr-3"></i>
                <h3 class="text-lg font-semibold text-gray-900">Confirm Action</h3>
            </div>
            <p id="confirmationMessage" class="text-gray-600 mb-6">Are you sure you want to proceed?</p>
            <div class="flex justify-end space-x-3">
                <button onclick="closeConfirmation()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors">
                    Cancel
                </button>
                <button id="confirmButton" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Confirm
                </button>
            </div>
        </div>
    </div>
    
    <div class="flex">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-gradient-to-b from-purple-800 to-indigo-900 text-white min-h-screen">
            <div class="p-6">
                <div class="flex items-center mb-8">
                    <i class="fas fa-play-circle text-3xl text-pink-400 mr-3"></i>
                    <div>
                        <h1 class="text-xl font-bold">AnimeStream</h1>
                        <p class="text-sm text-purple-300">Admin Panel</p>
                    </div>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-purple-700 border-r-4 border-pink-400' : '' }}">
                        <i class="fas fa-chart-bar mr-3"></i>
                        Dashboard
                    </a>
                    
                    <a href="{{ route('admin.anime.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors {{ request()->routeIs('admin.anime.*') ? 'bg-purple-700 border-r-4 border-pink-400' : '' }}">
                        <i class="fas fa-film mr-3"></i>
                        Anime Management
                    </a>
                    
                    <a href="{{ route('admin.episodes.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors {{ request()->routeIs('admin.episodes.*') ? 'bg-purple-700 border-r-4 border-pink-400' : '' }}">
                        <i class="fas fa-play mr-3"></i>
                        Episodes
                    </a>
                    
                    <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors {{ request()->routeIs('admin.users') ? 'bg-purple-700 border-r-4 border-pink-400' : '' }}">
                        <i class="fas fa-users mr-3"></i>
                        Users
                    </a>
                    
                    <a href="{{ route('admin.ads.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors {{ request()->routeIs('admin.ads.*') ? 'bg-purple-700 border-r-4 border-pink-400' : '' }}">
                        <i class="fas fa-ad mr-3"></i>
                        Ad Management
                    </a>
                    
                    <a href="{{ route('admin.settings') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors {{ request()->routeIs('admin.settings') ? 'bg-purple-700 border-r-4 border-pink-400' : '' }}">
                        <i class="fas fa-cog mr-3"></i>
                        Settings
                    </a>
                </nav>
                
                <div class="mt-8 pt-8 border-t border-purple-700">
                    <a href="{{ route('home') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors text-purple-300">
                        <i class="fas fa-arrow-left mr-3"></i>
                        Back to Website
                    </a>
                    
                    <form action="{{ route('admin.logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-3 rounded-lg hover:bg-red-700 transition-colors text-red-300">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content flex-1 ml-64">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <button class="md:hidden mr-4 text-gray-600 hover:text-gray-900" onclick="toggleSidebar()">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h2 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Admin Dashboard')</h2>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Search Bar -->
                        <div class="relative hidden md:block">
                            <input type="text" id="adminSearch" placeholder="Search..." class="bg-gray-100 border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <div class="flex items-center space-x-2 text-gray-600">
                            <i class="fas fa-user-circle text-2xl"></i>
                            <span class="hidden md:block">{{ session('admin_user.name', 'Admin') }}</span>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <script>
        // Toggle sidebar on mobile
        function toggleSidebar() {
            $('.sidebar').toggleClass('mobile-hidden');
        }
        
        // Confirmation dialog
        let confirmCallback = null;
        
        function showConfirmation(message, callback) {
            $('#confirmationMessage').text(message);
            confirmCallback = callback;
            $('#confirmationModal').addClass('show');
        }
        
        function closeConfirmation() {
            $('#confirmationModal').removeClass('show');
            confirmCallback = null;
        }
        
        $('#confirmButton').click(function() {
            if (confirmCallback) {
                confirmCallback();
            }
            closeConfirmation();
        });
        
        // Delete confirmation
        $('.delete-btn').click(function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const itemName = $(this).data('name') || 'this item';
            
            showConfirmation(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`, function() {
                form.submit();
            });
        });
        
        // Search functionality
        $('#adminSearch').on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            const searchableElements = $('.searchable');
            
            searchableElements.each(function() {
                const text = $(this).text().toLowerCase();
                const row = $(this).closest('tr, .card, .item');
                
                if (text.includes(searchTerm) || searchTerm === '') {
                    row.show();
                } else {
                    row.hide();
                }
            });
        });
        
        // Auto-hide alerts
        setTimeout(function() {
            $('.alert, .bg-green-100, .bg-red-100').fadeOut();
        }, 5000);
    </script>
</body>
</html>