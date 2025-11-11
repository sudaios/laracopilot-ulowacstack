@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                My Profile
            </h1>
            <p class="text-slate-600 mt-2">Manage your account settings and preferences</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Settings -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-slate-200 mb-8">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6">Profile Information</h2>
                    
                    <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Profile Image -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Profile Image</label>
                            <div class="flex items-center space-x-6">
                                <div class="w-24 h-24 rounded-full overflow-hidden bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white text-2xl font-bold">
                                    @if($user->profile_image)
                                    <img src="{{ Storage::url($user->profile_image) }}" alt="Profile" class="w-full h-full object-cover">
                                    @else
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <input type="file" name="profile_image" id="profileImage" class="hidden" accept="image/*">
                                    <button type="button" onclick="document.getElementById('profileImage').click()" class="bg-blue-50 hover:bg-blue-100 text-blue-600 px-4 py-2 rounded-lg font-medium transition-all duration-200">
                                        Change Photo
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Name -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ $user->email }}" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-200">
                            Update Profile
                        </button>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-slate-200">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6">Change Password</h2>
                    
                    <form method="POST" action="{{ route('user.change-password') }}">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Current Password</label>
                            <input type="password" name="current_password" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('current_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">New Password</label>
                            <input type="password" name="password" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Confirm New Password</label>
                            <input type="password" name="password_confirmation" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition-all duration-200">
                            Change Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Theme Toggle -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Preferences</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700">Dark Mode</span>
                        <button onclick="toggleTheme()" class="relative inline-flex h-6 w-11 items-center rounded-full {{ $user->theme === 'dark' ? 'bg-blue-600' : 'bg-gray-200' }} transition-colors duration-200">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200 {{ $user->theme === 'dark' ? 'translate-x-6' : 'translate-x-1' }}"></span>
                        </button>
                    </div>
                </div>

                <!-- Watchlist -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">My Watchlist ({{ $watchlist->count() }})</h3>
                    <div class="space-y-3">
                        @foreach($watchlist->take(5) as $item)
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-16 bg-slate-200 rounded-lg overflow-hidden">
                                @if($item->anime->poster_image)
                                <img src="{{ Storage::url($item->anime->poster_image) }}" alt="{{ $item->anime->title }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-800 truncate">{{ $item->anime->title }}</p>
                                <p class="text-xs text-slate-500">{{ $item->anime->genre }}</p>
                            </div>
                        </div>
                        @endforeach
                        
                        @if($watchlist->count() > 5)
                        <p class="text-sm text-slate-500 text-center">+{{ $watchlist->count() - 5 }} more</p>
                        @endif
                    </div>
                </div>

                <!-- Continue Watching -->
                @if($continueWatching->count() > 0)
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Continue Watching</h3>
                    <div class="space-y-3">
                        @foreach($continueWatching->take(3) as $progress)
                        <div class="border border-slate-200 rounded-lg p-3">
                            <p class="text-sm font-medium text-slate-800">{{ $progress->episode->anime->title }}</p>
                            <p class="text-xs text-slate-500 mb-2">Episode {{ $progress->episode->episode_number }}</p>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($progress->watch_time / $progress->total_time) * 100 }}%"></div>
                            </div>
                            <a href="{{ route('watch.episode', $progress->episode) }}" class="inline-block mt-2 text-xs text-blue-600 hover:text-blue-800">
                                Continue →
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function toggleTheme() {
    fetch('{{ route("user.toggle-theme") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        location.reload();
    });
}
</script>
@endsection