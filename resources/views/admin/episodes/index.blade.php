@extends('layouts.admin')

@section('title', 'Episode Management - Admin Panel')
@section('page-title', 'Episode Management')

@section('content')
<!-- Header Actions -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Episode Collection</h1>
        <p class="text-gray-600">Manage all anime episodes</p>
    </div>
    
    <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-3">
        <a href="{{ route('admin.episodes.create') }}" 
           class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
            <i class="fas fa-plus mr-2"></i>Add New Episode
        </a>
    </div>
</div>

<!-- Search and Filter -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-6">
    <form method="GET" action="{{ route('admin.episodes.index') }}" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <input type="text" name="search" value="{{ $search }}" 
                       placeholder="Search episodes by anime title or episode title..." 
                       class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
            </div>
        </div>
        
        <div class="flex gap-3">
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                <i class="fas fa-search mr-2"></i>Search
            </button>
            
            <a href="{{ route('admin.episodes.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                <i class="fas fa-times mr-2"></i>Clear
            </a>
        </div>
    </form>
</div>

<!-- Episodes Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Episode</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Anime</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Views</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($episodes as $episode)
                    <tr class="hover:bg-gray-50 searchable">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-16 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold mr-4">
                                    {{ $episode['episode_number'] }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $episode['title'] }}</div>
                                    <div class="text-xs text-gray-500">Episode {{ $episode['episode_number'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $episode['anime_title'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 flex items-center">
                                <i class="fas fa-clock text-gray-400 mr-2"></i>
                                {{ $episode['duration'] }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 flex items-center">
                                <i class="fas fa-eye text-gray-400 mr-2"></i>
                                {{ number_format($episode['views']) }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $episode['status'] === 'Published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $episode['status'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $episode['created_at'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="#" class="text-blue-600 hover:text-blue-900 transition-colors" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="#" class="text-green-600 hover:text-green-900 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="#" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="text-red-600 hover:text-red-900 transition-colors delete-btn" 
                                            data-name="{{ $episode['anime_title'] }} - Episode {{ $episode['episode_number'] }}" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <i class="fas fa-play text-4xl mb-4"></i>
                                <p class="text-lg font-medium mb-2">No episodes found</p>
                                <p class="text-sm">
                                    @if($search)
                                        No episodes match your search criteria.
                                    @else
                                        Start by adding your first episode.
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($pagination['total_pages'] > 1)
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing {{ (($pagination['current_page'] - 1) * $pagination['per_page']) + 1 }} to 
                    {{ min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) }} 
                    of {{ $pagination['total'] }} results
                </div>
                
                <div class="flex items-center space-x-2">
                    @if($pagination['has_prev'])
                        <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['prev_page']]) }}" 
                           class="bg-white border border-gray-300 text-gray-500 hover:bg-gray-50 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Previous
                        </a>
                    @endif
                    
                    @for($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++)
                        @if($i == $pagination['current_page'])
                            <span class="bg-green-500 text-white px-3 py-2 rounded-md text-sm font-medium">{{ $i }}</span>
                        @else
                            <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" 
                               class="bg-white border border-gray-300 text-gray-500 hover:bg-gray-50 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                {{ $i }}
                            </a>
                        @endif
                    @endfor
                    
                    @if($pagination['has_next'])
                        <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['next_page']]) }}" 
                           class="bg-white border border-gray-300 text-gray-500 hover:bg-gray-50 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Next
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
@endsection