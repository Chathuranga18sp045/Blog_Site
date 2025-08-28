@extends('layouts.web.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Author Header -->
    <div class="mb-12">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-8 text-white">
            <div class="max-w-4xl mx-auto">
                <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8">
                    <!-- Author Avatar -->
                    <div class="flex-shrink-0">
                        @if($author->profile_photo_url)
                            <img src="{{ $author->profile_photo_url }}" alt="{{ $author->name }}" 
                                 class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                        @else
                            <div class="w-32 h-32 bg-white bg-opacity-20 rounded-full flex items-center justify-center border-4 border-white shadow-lg">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <!-- Author Info -->
                    <div class="flex-1 text-center md:text-left">
                        <h1 class="text-4xl font-bold mb-4">{{ $author->name }}</h1>
                        
                        <div class="text-lg opacity-90 mb-6">
                            <p>Content writer and blogger passionate about technology, development, and sharing knowledge through engaging articles.</p>
                        </div>

                        <!-- Author Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                            <div>
                                <div class="text-2xl font-bold">{{ number_format($authorStats['total_posts']) }}</div>
                                <div class="text-sm opacity-75">Posts Published</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold">{{ number_format($authorStats['total_views']) }}</div>
                                <div class="text-sm opacity-75">Total Views</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold">{{ number_format($authorStats['total_likes']) }}</div>
                                <div class="text-sm opacity-75">Total Likes</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold">{{ number_format($authorStats['total_comments']) }}</div>
                                <div class="text-sm opacity-75">Comments Received</div>
                            </div>
                        </div>

                        <!-- Social Links (if available) -->
                        <div class="flex justify-center md:justify-start space-x-4 mt-6">
                            @if($author->email && filter_var($author->email, FILTER_VALIDATE_EMAIL))
                            <a href="mailto:{{ $author->email }}" 
                               class="p-2 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-full transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                </svg>
                            </a>
                            @endif
                            <!-- Add more social links here if needed -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Breadcrumb Navigation -->
        <nav class="flex justify-center mt-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-4">
                <li>
                    <div>
                        <a href="{{ route('blog.index') }}" class="text-gray-400 hover:text-gray-500">
                            <svg class="flex-shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                            </svg>
                            <span class="sr-only">Home</span>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('blog.index') }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">
                            Blog
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-4 text-sm font-medium text-gray-900">{{ $author->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    @if($posts->count() > 0)
        <!-- Filter & Sort Options -->
        <div class="mb-8 bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Posts by {{ $author->name }}
                    </h2>
                    <p class="text-sm text-gray-500">{{ $posts->total() }} articles published</p>
                </div>
                
                <!-- Sort Options -->
                <div class="flex items-center space-x-4">
                    <label for="sort" class="text-sm font-medium text-gray-700">Sort by:</label>
                    <select id="sort" onchange="sortPosts(this.value)" 
                            class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="latest">Latest</option>
                        <option value="oldest">Oldest</option>
                        <option value="popular">Most Popular</option>
                        <option value="most_liked">Most Liked</option>
                        <option value="most_commented">Most Commented</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @foreach($posts as $post)
            <article class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow overflow-hidden border border-gray-200">
                @if($post->featured_image)
                    <a href="{{ route('blog.show', $post) }}">
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" 
                             class="w-full h-48 object-cover hover:scale-105 transition-transform">
                    </a>
                @endif
                
                <div class="p-6">
                    <!-- Category Badge -->
                    <div class="mb-3">
                        <a href="{{ route('blog.category', $post->category) }}" 
                           class="inline-block px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-800 text-sm font-medium rounded-full transition-colors">
                            {{ $post->category->name }}
                        </a>
                    </div>

                    <!-- Title -->
                    <h2 class="text-xl font-semibold mb-3 line-clamp-2">
                        <a href="{{ route('blog.show', $post) }}" class="hover:text-blue-600 transition-colors">
                            {{ $post->title }}
                        </a>
                    </h2>

                    <!-- Excerpt -->
                    @if($post->excerpt)
                        <p class="text-gray-600 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
                    @endif

                    <!-- Tags -->
                    @if($post->tags->count() > 0)
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($post->tags->take(3) as $tag)
                                <a href="{{ route('blog.tag', $tag) }}" 
                                   class="inline-block px-2 py-1 text-xs rounded-full border transition-colors hover:shadow-sm"
                                   style="border-color: {{ $tag->color }}; color: {{ $tag->color }};">
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <!-- Meta Info -->
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <div class="flex items-center space-x-3">
                            <span>{{ $post->published_at->format('M j, Y') }}</span>
                            <span>{{ $post->reading_time }} min read</span>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ number_format($post->views_count) }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                {{ number_format($post->likes_count) }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                {{ number_format($post->comments_count) }}
                            </span>
                        </div>

                        <a href="{{ route('blog.show', $post) }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors">
                            Read More →
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $posts->links() }}
        </div>

    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                @if($author->profile_photo_url)
                    <img src="{{ $author->profile_photo_url }}" alt="{{ $author->name }}" 
                         class="w-20 h-20 mx-auto rounded-full object-cover mb-6 opacity-50">
                @else
                    <div class="w-20 h-20 mx-auto bg-gray-200 rounded-full flex items-center justify-center mb-6 opacity-50">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                @endif
                
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">
                    No posts published yet
                </h3>
                
                <p class="text-gray-600 mb-8">
                    {{ $author->name }} hasn't published any posts yet. Check back later to see their latest articles.
                </p>

                <a href="{{ route('blog.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                    </svg>
                    Browse All Posts
                </a>
            </div>
        </div>
    @endif

    <!-- Author's Popular Categories -->
    @if($posts->count() > 0)
    <div class="mt-16 bg-gray-50 rounded-lg p-8">
        <h3 class="text-2xl font-semibold text-center mb-8">{{ $author->name }}'s Popular Topics</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @php
                $authorCategories = $posts->groupBy('category.name')->map(function($posts, $categoryName) {
                    return [
                        'name' => $categoryName,
                        'count' => $posts->count(),
                        'category' => $posts->first()->category,
                        'total_views' => $posts->sum('views_count'),
                        'total_likes' => $posts->sum('likes_count')
                    ];
                })->sortByDesc('count')->take(8);
            @endphp
            
            @foreach($authorCategories as $categoryData)
                <a href="{{ route('blog.category', $categoryData['category']) }}" 
                   class="group bg-white rounded-lg p-4 hover:shadow-md transition-all border border-gray-200 hover:border-blue-300">
                    <div class="text-center">
                        @if($categoryData['category']->image)
                            <img src="{{ Storage::url($categoryData['category']->image) }}" 
                                 alt="{{ $categoryData['name'] }}" 
                                 class="w-12 h-12 mx-auto rounded-full object-cover mb-3 group-hover:scale-110 transition-transform">
                        @else
                            <div class="w-12 h-12 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                        @endif
                        
                        <h4 class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors mb-1">
                            {{ $categoryData['name'] }}
                        </h4>
                        <p class="text-sm text-gray-500 mb-2">{{ $categoryData['count'] }} posts</p>
                        <div class="text-xs text-gray-400 space-y-1">
                            <div>{{ number_format($categoryData['total_views']) }} views</div>
                            <div>{{ number_format($categoryData['total_likes']) }} likes</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function sortPosts(sortBy) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortBy);
    window.location.href = url.toString();
}

// Set current sort option
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const currentSort = urlParams.get('sort') || 'latest';
    document.getElementById('sort').value = currentSort;
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

@push('meta')
<meta name="description" content="Explore articles and blog posts by {{ $author->name }}. Discover {{ $authorStats['total_posts'] }} published posts covering various topics.">
<meta name="keywords" content="{{ $author->name }}, author, blog posts, articles, writer">

<!-- Open Graph -->
<meta property="og:title" content="{{ $author->name }} - Author Profile">
<meta property="og:description" content="Explore articles and blog posts by {{ $author->name }}. Discover {{ $authorStats['total_posts'] }} published posts covering various topics.">
<meta property="og:type" content="profile">
<meta property="og:url" content="{{ route('blog.author', $author->id) }}">
@if($author->profile_photo_url)
<meta property="og:image" content="{{ $author->profile_photo_url }}">
@endif

<!-- Twitter Card -->
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $author->name }} - Author Profile">
<meta name="twitter:description" content="Explore articles and blog posts by {{ $author->name }}. Discover {{ $authorStats['total_posts'] }} published posts covering various topics.">
@if($author->profile_photo_url)
<meta name="twitter:image" content="{{ $author->profile_photo_url }}">
@endif
@endpush
@endsection