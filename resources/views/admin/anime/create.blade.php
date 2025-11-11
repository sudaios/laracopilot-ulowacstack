@extends('layouts.admin')

@section('title', 'Add New Anime - Admin Panel')
@section('page-title', 'Add New Anime')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center mb-4">
            <a href="{{ route('admin.anime.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Add New Anime</h1>
        </div>
        <p class="text-gray-600">Fill in the information below to add a new anime to your collection.</p>
    </div>
    
    <!-- Form -->
    <div class="bg-white rounded-xl shadow-lg p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.anime.store') }}" id="animeForm">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-film mr-2 text-blue-500"></i>Anime Title *
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="Enter anime title">
                        @error('title')
                            <p class="text-red-500 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2 text-green-500"></i>Description *
                        </label>
                        <textarea id="description" name="description" rows="5" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                  placeholder="Enter anime description">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Genre -->
                    <div>
                        <label for="genre" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tags mr-2 text-purple-500"></i>Genres *
                        </label>
                        <input type="text" id="genre" name="genre" value="{{ old('genre') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="e.g., Action, Adventure, Comedy">
                        <p class="text-sm text-gray-500 mt-1">Separate multiple genres with commas</p>
                        @error('genre')
                            <p class="text-red-500 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Image URL -->
                    <div>
                        <label for="image_url" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-image mr-2 text-pink-500"></i>Cover Image URL *
                        </label>
                        <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="https://example.com/image.jpg">
                        @error('image_url')
                            <p class="text-red-500 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Year -->
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2 text-orange-500"></i>Release Year *
                        </label>
                        <input type="number" id="year" name="year" value="{{ old('year', date('Y')) }}" 
                               min="1900" max="{{ date('Y') + 1 }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="{{ date('Y') }}">
                        @error('year')
                            <p class="text-red-500 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Episodes -->
                    <div>
                        <label for="episodes" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-play-circle mr-2 text-red-500"></i>Total Episodes *
                        </label>
                        <input type="number" id="episodes" name="episodes" value="{{ old('episodes') }}" 
                               min="1" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="12">
                        @error('episodes')
                            <p class="text-red-500 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Rating -->
                    <div>
                        <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-star mr-2 text-yellow-500"></i>Rating *
                        </label>
                        <input type="number" id="rating" name="rating" value="{{ old('rating') }}" 
                               min="0" max="10" step="0.1" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="8.5">
                        <p class="text-sm text-gray-500 mt-1">Rating from 0.0 to 10.0</p>
                        @error('rating')
                            <p class="text-red-500 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-info-circle mr-2 text-indigo-500"></i>Status
                        </label>
                        <select id="status" name="status" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                            <option value="Ongoing" {{ old('status') === 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="Completed" {{ old('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Upcoming" {{ old('status') === 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
                        </select>
                    </div>
                    
                    <!-- Studio -->
                    <div>
                        <label for="studio" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-building mr-2 text-teal-500"></i>Studio
                        </label>
                        <input type="text" id="studio" name="studio" value="{{ old('studio') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="e.g., MAPPA, Ufotable, Bones">
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row gap-4 justify-end">
                    <a href="{{ route('admin.anime.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold transition-colors text-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    
                    <button type="submit" id="submitBtn"
                            class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-save mr-2"></i>Save Anime
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // Form validation
    $('#animeForm').on('submit', function(e) {
        const title = $('#title').val().trim();
        const description = $('#description').val().trim();
        const genre = $('#genre').val().trim();
        const year = $('#year').val();
        const episodes = $('#episodes').val();
        const rating = $('#rating').val();
        const imageUrl = $('#image_url').val().trim();
        
        // Basic validation
        if (!title || !description || !genre || !year || !episodes || !rating || !imageUrl) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }
        
        // Year validation
        const currentYear = new Date().getFullYear();
        if (year < 1900 || year > currentYear + 1) {
            e.preventDefault();
            alert('Please enter a valid year between 1900 and ' + (currentYear + 1));
            return false;
        }
        
        // Episodes validation
        if (episodes < 1) {
            e.preventDefault();
            alert('Number of episodes must be at least 1.');
            return false;
        }
        
        // Rating validation
        if (rating < 0 || rating > 10) {
            e.preventDefault();
            alert('Rating must be between 0.0 and 10.0');
            return false;
        }
        
        // URL validation
        try {
            new URL(imageUrl);
        } catch (e) {
            e.preventDefault();
            alert('Please enter a valid image URL.');
            return false;
        }
        
        // Show loading state
        $('#submitBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Saving...').prop('disabled', true);
    });
    
    // Live preview for image URL
    $('#image_url').on('input', function() {
        const url = $(this).val();
        if (url && isValidUrl(url)) {
            // Could add image preview here
        }
    });
    
    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }
});
</script>
@endsection