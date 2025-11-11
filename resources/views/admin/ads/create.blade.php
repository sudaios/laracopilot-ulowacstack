@extends('layouts.admin')

@section('title', 'Create New Ad - Admin Panel')
@section('page-title', 'Create New Ad')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center mb-4">
            <a href="{{ route('admin.ads.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Create New Advertisement</h1>
        </div>
        <p class="text-gray-600">Create and configure a new ad to display on your platform.</p>
    </div>
    
    <!-- Form -->
    <div class="bg-white rounded-xl shadow-lg p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.ads.store') }}" id="adForm">
            @csrf
            
            <div class="space-y-8">
                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>Basic Information
                    </h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Ad Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Ad Name *
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300"
                                   placeholder="Enter ad name">
                            @error('name')
                                <p class="text-red-500 text-sm mt-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                        
                        <!-- Ad Type -->
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                                Ad Placement *
                            </label>
                            <select id="type" name="type" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                                <option value="">Select ad placement</option>
                                <option value="header_ad" {{ old('type') === 'header_ad' ? 'selected' : '' }}>Header Ad</option>
                                <option value="footer_ad" {{ old('type') === 'footer_ad' ? 'selected' : '' }}>Footer Ad</option>
                                <option value="player_overlay_ad" {{ old('type') === 'player_overlay_ad' ? 'selected' : '' }}>Player Overlay Ad</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-sm mt-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                        
                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Status *
                            </label>
                            <select id="status" name="status" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                                <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Ad Content -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-code mr-2 text-green-500"></i>Ad Content
                    </h3>
                    
                    <!-- Content Editor -->
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            HTML Content *
                        </label>
                        <textarea id="content" name="content" rows="10" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300 font-mono text-sm"
                                  placeholder="Enter HTML content for your ad">{{ old('content') }}</textarea>
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            You can use HTML, CSS, and JavaScript. Make sure your content is responsive.
                        </p>
                        @error('content')
                            <p class="text-red-500 text-sm mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Quick Templates -->
                    <div class="mt-6">
                        <h4 class="text-md font-medium text-gray-700 mb-3">Quick Templates</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <button type="button" onclick="useTemplate('text')" class="bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-4 text-left transition-colors">
                                <div class="font-semibold text-blue-800 mb-2">Text Banner</div>
                                <div class="text-sm text-blue-600">Simple text-based advertisement</div>
                            </button>
                            
                            <button type="button" onclick="useTemplate('image')" class="bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-4 text-left transition-colors">
                                <div class="font-semibold text-green-800 mb-2">Image Banner</div>
                                <div class="text-sm text-green-600">Image-based advertisement with link</div>
                            </button>
                            
                            <button type="button" onclick="useTemplate('button')" class="bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg p-4 text-left transition-colors">
                                <div class="font-semibold text-purple-800 mb-2">Call-to-Action</div>
                                <div class="text-sm text-purple-600">Button-style promotional ad</div>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Preview Section -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-eye mr-2 text-orange-500"></i>Live Preview
                    </h3>
                    
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                        <div class="text-sm text-gray-600 mb-2">Preview:</div>
                        <div id="adPreview" class="bg-white p-4 rounded border min-h-16">
                            <div class="text-gray-400 text-center py-8">
                                <i class="fas fa-eye-slash text-2xl mb-2"></i>
                                <p>Enter content above to see preview</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row gap-4 justify-end">
                    <a href="{{ route('admin.ads.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold transition-colors text-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    
                    <button type="submit" id="submitBtn"
                            class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-save mr-2"></i>Create Ad
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // Live preview
    $('#content').on('input', function() {
        const content = $(this).val();
        if (content.trim()) {
            $('#adPreview').html(content);
        } else {
            $('#adPreview').html(`
                <div class="text-gray-400 text-center py-8">
                    <i class="fas fa-eye-slash text-2xl mb-2"></i>
                    <p>Enter content above to see preview</p>
                </div>
            `);
        }
    });
    
    // Form validation
    $('#adForm').on('submit', function(e) {
        const name = $('#name').val().trim();
        const type = $('#type').val();
        const content = $('#content').val().trim();
        const status = $('#status').val();
        
        if (!name || !type || !content || !status) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }
        
        // Show loading state
        $('#submitBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Creating...').prop('disabled', true);
    });
});

// Template functions
function useTemplate(type) {
    let template = '';
    
    switch(type) {
        case 'text':
            template = `<div class="text-center py-2">
    <a href="#" class="text-blue-500 hover:text-blue-600 font-semibold">
        🎉 Special Offer - Get 50% Off Premium Subscription! Click Here
    </a>
</div>`;
            break;
            
        case 'image':
            template = `<div class="text-center">
    <a href="#" target="_blank">
        <img src="https://via.placeholder.com/728x90/4F46E5/FFFFFF?text=Your+Advertisement+Here" 
             alt="Advertisement" class="mx-auto rounded-lg shadow-lg hover:shadow-xl transition-shadow">
    </a>
</div>`;
            break;
            
        case 'button':
            template = `<div class="text-center py-3">
    <p class="text-white mb-3">Enjoying our content?</p>
    <button class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 px-6 py-2 rounded-lg text-white font-semibold transition-all duration-300 transform hover:scale-105">
        Subscribe Now - 30% Off!
    </button>
</div>`;
            break;
    }
    
    $('#content').val(template);
    $('#adPreview').html(template);
}
</script>
@endsection