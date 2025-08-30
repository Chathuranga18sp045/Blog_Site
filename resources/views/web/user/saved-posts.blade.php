@extends('layouts.web.app')

@section('title', 'Saved Posts')
@section('meta_description', 'Your bookmarked posts for later reading')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white flex items-center">
                    <svg class="w-8 h-8 mr-3 text-yellow-500" fill="currentColor" stroke="none" viewBox="0 0 24 24">
                        <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                    </svg>
                    Saved Posts
                </h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Your bookmarked posts for later reading</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('web.home') }}" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Discover More Posts
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    @if($posts->count() > 0)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
            <form method="GET" action="{{ route('user.saved-posts') }}">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search saved posts..." 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <select name="category" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Button -->
                    <div class="flex space-x-2">
                        <button type="submit" 
                                class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                            Filter
                        </button>
                        <a href="{{ route('user.saved-posts') }}" 
                           class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    @endif

    <!-- Saved Posts Grid -->
    @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow overflow-hidden">
                @if($post->featured_image)
                    <a href="{{ route('blog.show', $post) }}">
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" 
                             class="w-full h-48 object-cover hover:scale-105 transition-transform">
                    </a>
                @else
                    <a href="{{ route('blog.show', $post) }}">
                        <div class="h-48 bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </a>
                @endif
                
                <div class="p-6">
                    <!-- Category Badge -->
                    <div class="mb-3">
                        <span class="inline-block px-3 py-1 bg-blue-100 dark:bg-blue-900/20 text-blue-800 dark:text-blue-200 text-sm font-medium rounded-full">
                            {{ $post->category->name }}
                        </span>
                    </div>

                    <!-- Title -->
                    <h2 class="text-xl font-semibold mb-3 line-clamp-2">
                        <a href="{{ route('blog.show', $post) }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors text-gray-900 dark:text-white">
                            {{ $post->title }}
                        </a>
                    </h2>

                    <!-- Excerpt -->
                    @if($post->excerpt)
                        <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
                    @endif

                    <!-- Author and Date -->
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-4">
                        <div class="flex items-center mr-4">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ $post->author->name }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 7v2m-2-9h4a6 6 0 11-12 0h4z"></path>
                            </svg>
                            {{ $post->published_at ? $post->published_at->format('M j, Y') : $post->created_at->format('M j, Y') }}
                        </div>
                    </div>

                    <!-- Tags -->
                    @if($post->tags->count() > 0)
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($post->tags->take(3) as $tag)
                                <span class="inline-block px-2 py-1 text-xs rounded-full border transition-colors"
                                      style="border-color: {{ $tag->color }}; color: {{ $tag->color }};">
                                    #{{ $tag->name }}
                                </span>
                            @endforeach
                            @if($post->tags->count() > 3)
                                <span class="inline-block px-2 py-1 text-xs text-gray-500 dark:text-gray-400 rounded-full border border-gray-300 dark:border-gray-600">
                                    +{{ $post->tags->count() - 3 }} more
                                </span>
                            @endif
                        </div>
                    @endif

                    <!-- Meta Info -->
                    <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-4">
                        <div class="flex items-center space-x-4">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                {{ $post->likes_count ?? 0 }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                {{ $post->comments_count ?? 0 }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1 text-yellow-500" fill="currentColor" stroke="none" viewBox="0 0 24 24">
                                    <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                </svg>
                                {{ $post->bookmarks_count ?? 0 }}
                            </span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <!-- Remove Bookmark -->
                            <form method="POST" action="{{ route('user.remove-bookmark', $post) }}" class="inline-block"
                                  onsubmit="return confirm('Remove this post from your bookmarks?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="flex items-center px-3 py-1.5 text-sm bg-red-50 hover:bg-red-100 text-red-600 rounded-lg border border-red-200 transition-colors">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" stroke="none" viewBox="0 0 24 24">
                                        <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                    </svg>
                                    Remove
                                </button>
                            </form>
                        </div>

                        <!-- Read More -->
                        <a href="{{ route('blog.show', $post) }}" 
                           class="flex items-center px-4 py-1.5 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            Read Post
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $posts->links() }}
        </div>

    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                </svg>
                
                <h3 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">
                    @if(request()->hasAny(['search', 'category']))
                        No saved posts found
                    @else
                        No bookmarks yet
                    @endif
                </h3>
                
                <p class="text-gray-600 dark:text-gray-300 mb-8">
                    @if(request()->hasAny(['search', 'category']))
                        No saved posts match your current filters. Try adjusting your search criteria.
                    @else
                        Start exploring and save interesting posts for later reading. Click the bookmark icon on any post to add it to your collection.
                    @endif
                </p>

                <div class="space-y-4">
                    @if(request()->hasAny(['search', 'category']))
                        <a href="{{ route('user.saved-posts') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors">
                            Clear Filters
                        </a>
                    @endif
                    
                    <a href="{{ route('web.home') }}" 
                       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Discover Posts
                    </a>
                </div>
            </div>
        </div>

        <!-- How to Bookmark Guide -->
        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-8 mt-8">
            <div class="max-w-2xl mx-auto text-center">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-4">
                    How to bookmark posts
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-blue-800 dark:text-blue-200">
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 bg-blue-200 dark:bg-blue-800 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <p class="font-medium mb-1">1. Find a Post</p>
                        <p class="text-blue-700 dark:text-blue-300">Browse our blog and find interesting articles</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 bg-blue-200 dark:bg-blue-800 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                            </svg>
                        </div>
                        <p class="font-medium mb-1">2. Click Bookmark</p>
                        <p class="text-blue-700 dark:text-blue-300">Click the bookmark icon to save the post</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 bg-blue-200 dark:bg-blue-800 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="currentColor" stroke="none" viewBox="0 0 24 24">
                                <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                            </svg>
                        </div>
                        <p class="font-medium mb-1">3. Read Later</p>
                        <p class="text-blue-700 dark:text-blue-300">Access your saved posts anytime from here</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form when filters change
    const selects = document.querySelectorAll('select[name="category"]');
    selects.forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
});
</script>
@endsection