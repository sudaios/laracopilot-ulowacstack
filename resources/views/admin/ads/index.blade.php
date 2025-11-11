@extends('layouts.admin')

@section('title', 'Ad Management - Admin Panel')
@section('page-title', 'Ad Management')

@section('content')
<!-- Header Actions -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Advertisement Management</h1>
        <p class="text-gray-600">Manage ads displayed across the platform</p>
    </div>
    
    <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-3">
        <a href="{{ route('admin.ads.create') }}" 
           class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
            <i class="fas fa-plus mr-2"></i>Create New Ad
        </a>
    </div>
</div>

<!-- Ad Types Overview -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm">Header Ads</p>
                <p class="text-2xl font-bold">1</p>
            </div>
            <i class="fas fa-arrow-up text-3xl text-blue-200"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm">Footer Ads</p>
                <p class="text-2xl font-bold">1</p>
            </div>
            <i class="fas fa-arrow-down text-3xl text-green-200"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm">Player Overlay</p>
                <p class="text-2xl font-bold">1</p>
            </div>
            <i class="fas fa-play text-3xl text-purple-200"></i>
        </div>
    </div>
</div>

<!-- Ads Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ad Name</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preview</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($ads as $ad)
                    <tr class="hover:bg-gray-50 searchable">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center text-white font-bold mr-4">
                                    <i class="fas fa-ad"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $ad['name'] }}</div>
                                    <div class="text-xs text-gray-500">ID: {{ $ad['id'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $ad['type'] === 'header_ad' ? 'bg-blue-100 text-blue-800' : 
                                   ($ad['type'] === 'footer_ad' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                {{ ucfirst(str_replace('_', ' ', $ad['type'])) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $ad['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($ad['status']) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs">
                                <div class="text-xs text-gray-500 bg-gray-100 p-2 rounded border overflow-hidden" style="max-height: 60px;">
                                    {!! Str::limit(strip_tags($ad['content']), 50) !!}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $ad['created_at'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <button onclick="previewAd({{ json_encode($ad) }})" class="text-blue-600 hover:text-blue-900 transition-colors" title="Preview">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="#" class="text-green-600 hover:text-green-900 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="#" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="text-red-600 hover:text-red-900 transition-colors delete-btn" 
                                            data-name="{{ $ad['name'] }}" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <button onclick="toggleAdStatus({{ $ad['id'] }}, '{{ $ad['status'] }}')" 
                                        class="text-{{ $ad['status'] === 'active' ? 'orange' : 'green' }}-600 hover:text-{{ $ad['status'] === 'active' ? 'orange' : 'green' }}-900 transition-colors" 
                                        title="{{ $ad['status'] === 'active' ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $ad['status'] === 'active' ? 'pause' : 'play' }}"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Ad Preview Modal -->
<div id="adPreviewModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl p-6 max-w-2xl w-full mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Ad Preview</h3>
            <button onclick="closeAdPreview()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="mb-4">
            <div class="text-sm text-gray-600 mb-2">Ad Name: <span id="previewAdName" class="font-semibold"></span></div>
            <div class="text-sm text-gray-600 mb-4">Type: <span id="previewAdType" class="font-semibold"></span></div>
        </div>
        
        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
            <div class="text-xs text-gray-500 mb-2">Preview:</div>
            <div id="previewAdContent" class="bg-white p-4 rounded border"></div>
        </div>
        
        <div class="mt-6 flex justify-end">
            <button onclick="closeAdPreview()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                Close
            </button>
        </div>
    </div>
</div>

<script>
function previewAd(ad) {
    $('#previewAdName').text(ad.name);
    $('#previewAdType').text(ad.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()));
    $('#previewAdContent').html(ad.content);
    $('#adPreviewModal').show();
}

function closeAdPreview() {
    $('#adPreviewModal').hide();
}

function toggleAdStatus(adId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    const action = newStatus === 'active' ? 'activate' : 'deactivate';
    
    if (confirm(`Are you sure you want to ${action} this ad?`)) {
        // Simulate status toggle
        showNotification(`Ad ${action}d successfully!`, 'success');
        setTimeout(() => {
            location.reload();
        }, 1000);
    }
}

// Close modal when clicking outside
$(document).click(function(e) {
    if (e.target.id === 'adPreviewModal') {
        closeAdPreview();
    }
});
</script>
@endsection