@extends('layouts.admin')

@section('title', 'Admin Dashboard - AnimeStream')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm">Total Anime</p>
                <p class="text-2xl font-bold">{{ number_format($stats['total_anime']) }}</p>
            </div>
            <i class="fas fa-film text-3xl text-blue-200"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm">Total Episodes</p>
                <p class="text-2xl font-bold">{{ number_format($stats['total_episodes']) }}</p>
            </div>
            <i class="fas fa-play text-3xl text-green-200"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm">Total Users</p>
                <p class="text-2xl font-bold">{{ number_format($stats['total_users']) }}</p>
            </div>
            <i class="fas fa-users text-3xl text-purple-200"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-sm">Total Views</p>
                <p class="text-2xl font-bold">{{ number_format($stats['total_views']) }}</p>
            </div>
            <i class="fas fa-eye text-3xl text-orange-200"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-pink-500 to-pink-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-pink-100 text-sm">Monthly Revenue</p>
                <p class="text-2xl font-bold">${{ number_format($stats['monthly_revenue']) }}</p>
            </div>
            <i class="fas fa-dollar-sign text-3xl text-pink-200"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-indigo-100 text-sm">Active Today</p>
                <p class="text-2xl font-bold">{{ number_format($stats['active_users_today']) }}</p>
            </div>
            <i class="fas fa-chart-line text-3xl text-indigo-200"></i>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Views Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-area mr-2 text-blue-500"></i>Daily Views
        </h3>
        <div class="h-64 flex items-end justify-between space-x-2">
            <div class="bg-blue-500 rounded-t" style="height: 60%; width: 30px;" title="Monday: 45K views"></div>
            <div class="bg-blue-500 rounded-t" style="height: 80%; width: 30px;" title="Tuesday: 52K views"></div>
            <div class="bg-blue-500 rounded-t" style="height: 70%; width: 30px;" title="Wednesday: 48K views"></div>
            <div class="bg-blue-500 rounded-t" style="height: 90%; width: 30px;" title="Thursday: 58K views"></div>
            <div class="bg-blue-500 rounded-t" style="height: 85%; width: 30px;" title="Friday: 55K views"></div>
            <div class="bg-blue-500 rounded-t" style="height: 95%; width: 30px;" title="Saturday: 62K views"></div>
            <div class="bg-blue-500 rounded-t" style="height: 75%; width: 30px;" title="Sunday: 49K views"></div>
        </div>
        <div class="flex justify-between text-xs text-gray-500 mt-2">
            <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
        </div>
    </div>
    
    <!-- Popular Genres -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-pie mr-2 text-green-500"></i>Popular Genres
        </h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Action</span>
                <div class="flex items-center">
                    <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                        <div class="bg-red-500 h-2 rounded-full" style="width: 85%"></div>
                    </div>
                    <span class="text-sm text-gray-500">85%</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Romance</span>
                <div class="flex items-center">
                    <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                        <div class="bg-pink-500 h-2 rounded-full" style="width: 72%"></div>
                    </div>
                    <span class="text-sm text-gray-500">72%</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Comedy</span>
                <div class="flex items-center">
                    <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: 68%"></div>
                    </div>
                    <span class="text-sm text-gray-500">68%</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Drama</span>
                <div class="flex items-center">
                    <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                        <div class="bg-purple-500 h-2 rounded-full" style="width: 58%"></div>
                    </div>
                    <span class="text-sm text-gray-500">58%</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Fantasy</span>
                <div class="flex items-center">
                    <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: 45%"></div>
                    </div>
                    <span class="text-sm text-gray-500">45%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Anime -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-film mr-2 text-purple-500"></i>Recent Anime
            </h3>
            <a href="{{ route('admin.anime.index') }}" class="text-blue-500 hover:text-blue-600 text-sm">View All</a>
        </div>
        
        <div class="space-y-3">
            @foreach($recent_anime as $anime)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg searchable">
                    <div>
                        <h4 class="font-medium text-gray-800">{{ $anime['title'] }}</h4>
                        <p class="text-sm text-gray-500">{{ $anime['episodes'] }} episodes • Rating: {{ $anime['rating'] }}</p>
                    </div>
                    <span class="px-3 py-1 text-xs rounded-full {{ $anime['status'] === 'Completed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ $anime['status'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
    
    <!-- Recent Users -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-users mr-2 text-green-500"></i>New Users
            </h3>
            <a href="{{ route('admin.users') }}" class="text-blue-500 hover:text-blue-600 text-sm">View All</a>
        </div>
        
        <div class="space-y-3">
            @foreach($recent_users as $user)
                <div class="flex items-center p-3 bg-gray-50 rounded-lg searchable">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                        {{ strtoupper(substr($user['name'], 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-800">{{ $user['name'] }}</h4>
                        <p class="text-sm text-gray-500">{{ $user['email'] }}</p>
                    </div>
                    <span class="text-xs text-gray-400">{{ $user['joined'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection