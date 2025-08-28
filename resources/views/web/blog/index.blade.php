@extends('layouts.web.app')

@section('content')
<!-- Hero Section -->
@if($featuredPosts->count() > 0)
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-6xl font-bold mb-4">Welcome to Our Blog</h1>
            <p class="text-xl opacity-90">Discover amazing stories, insights, and knowledge</p>
        </div>
        
        <!-- Featured Posts -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featuredPosts as $post)
            <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-lg overflow-hidden hover:bg-opacity-20 transition-all">
                @if($post->featured_image)
                    <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" 
                         class="w-full h-48 object-cover">
                @endif
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">
                        <a href="{{ route('blog.show', $post) }}" class="hover:text-yellow-300 transition-colors">
                            {{ $post->title }}
                        </a>
                    </h3>
                    <p class="text-sm opacity-75 mb-3">{{ $post->excerpt }}</p>
                    <div class="flex items-center justify-between text-sm opacity-75">
                        <span>{{ $post->author->name }}</span>
                        <span>{{ $post->published_at->format('M j, Y') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Content -->
        <div class="flex-1">
            <!-- Search and Filters -->
            <div class="mb-8 bg-white rounded-lg shadow-sm p-6">
                <form method="GET" action="{{ route('blog.index') }}" class="space-y-4 md:space-y-0 md:flex md:items-center md:space-x-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Search posts..." 
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->active_posts_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort -->
                    <div>
                        <select name="sort" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Viewed</option>
                            <option value="most_liked" {{ request('sort') === 'most_liked' ? 'selected' : '' }}>Most Liked</option>
                            <option value="most_commented" {{ request('sort') === 'most_commented' ? 'selected' : '' }}>Most Commented</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'category', 'tag', 'sort']))
                        <a href="{{ route('blog.index') }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            <!-- Posts Grid -->
            @if($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                    <article class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow overflow-hidden">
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
                                           class="inline-block px-2 py-1 text-xs rounded-full border transition-colors"
                                           style="border-color: {{ $tag->color }}; color: {{ $tag->color }};">
                                            {{ $tag->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Meta Info -->
                            <div class="flex items-center justify-between text-sm text-gray-500">
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('blog.author', $post->author->id) }}" class="hover:text-blue-600 transition-colors">
                                        {{ $post->author->name }}
                                    </a>
                                    <span>{{ $post->published_at->format('M j, Y') }}</span>
                                    <span>{{ $post->reading_time }} min read</span>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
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
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @else
                <!-- No Posts Found -->
                <div class="text-center py-12">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">No posts found</h3>
                    <p class="text-gray-500">Try adjusting your search or filter criteria.</p>
                    @if(request()->hasAny(['search', 'category', 'tag']))
                        <a href="{{ route('blog.index') }}" 
                           class="inline-block mt-4 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            View All Posts
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <aside class="w-full lg:w-80 space-y-8">
            <!-- Recent Posts -->
            @if($recentPosts->count() > 0)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold mb-4">Recent Posts</h3>
                <div class="space-y-4">
                    @foreach($recentPosts as $recentPost)
                    <div class="flex space-x-3">
                        @if($recentPost->featured_image)
                            <img src="{{ Storage::url($recentPost->featured_image) }}" alt="{{ $recentPost->title }}" 
                                 class="w-16 h-16 object-cover rounded">
                        @else
                            <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium line-clamp-2">
                                <a href="{{ route('blog.show', $recentPost) }}" class="hover:text-blue-600 transition-colors">
                                    {{ $recentPost->title }}
                                </a>
                            </h4>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $recentPost->published_at->format('M j, Y') }} • {{ $recentPost->comments_count }} comments
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Popular Tags -->
            @if($popularTags->count() > 0)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold mb-4">Popular Tags</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($popularTags as $tag)
                        <a href="{{ route('blog.tag', $tag) }}" 
                           class="inline-block px-3 py-1 text-sm rounded-full border transition-colors hover:shadow-sm"
                           style="border-color: {{ $tag->color }}; color: {{ $tag->color }};">
                            {{ $tag->name }} ({{ $tag->active_posts_count }})
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Categories -->
            @if($categories->count() > 0)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold mb-4">Categories</h3>
                <div class="space-y-2">
                    @foreach($categories as $category)
                        <a href="{{ route('blog.category', $category) }}" 
                           class="flex items-center justify-between py-2 px-3 rounded hover:bg-gray-50 transition-colors">
                            <span class="text-gray-700 hover:text-blue-600">{{ $category->name }}</span>
                            <span class="text-sm text-gray-500">{{ $category->active_posts_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </aside>
    </div>
</div>
@endsection