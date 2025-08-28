@extends('layouts.web.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Tag Header -->
    <div class="mb-12">
        <div class="text-center mb-8">
            <!-- Tag Badge -->
            <div class="inline-flex items-center px-6 py-3 rounded-full text-2xl font-bold border-2 mb-6"
                 style="border-color: {{ $tag->color }}; color: {{ $tag->color }}; background-color: {{ $tag->color }}10;">
                <span class="w-4 h-4 rounded-full mr-3" style="background-color: {{ $tag->color }}"></span>
                {{ $tag->name }}
            </div>

            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                Posts tagged with "{{ $tag->name }}"
            </h1>

            <div class="flex items-center justify-center space-x-6 text-sm text-gray-500">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    {{ $posts->total() }} {{ Str::plural('post', $posts->total()) }}
                </span>
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Last updated {{ $tag->updated_at->diffForHumans() }}
                </span>
            </div>
        </div>

        <!-- Breadcrumb Navigation -->
        <nav class="flex justify-center" aria-label="Breadcrumb">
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
                        <span class="ml-4 text-sm font-medium text-gray-900">{{ $tag->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    @if($posts->count() > 0)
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

                    <!-- Tags (Highlight current tag) -->
                    @if($post->tags->count() > 0)
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($post->tags->take(4) as $postTag)
                                <a href="{{ route('blog.tag', $postTag) }}" 
                                   class="inline-block px-2 py-1 text-xs rounded-full border transition-colors hover:shadow-sm {{ $postTag->id === $tag->id ? 'font-semibold' : '' }}"
                                   style="border-color: {{ $postTag->color }}; color: {{ $postTag->color }}; {{ $postTag->id === $tag->id ? 'background-color: ' . $postTag->color . '20;' : '' }}">
                                    {{ $postTag->name }}
                                    @if($postTag->id === $tag->id)
                                        <span class="ml-1">●</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <!-- Meta Info -->
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('blog.author', $post->author->id) }}" class="hover:text-blue-600 transition-colors">
                                {{ $post->author->name }}
                            </a>
                            <span>{{ $post->published_at->format('M j, Y') }}</span>
                            <span>{{ $post->reading_time }} min</span>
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
        <div class="flex justify-center">
            {{ $posts->links() }}
        </div>

    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full border-4 flex items-center justify-center"
                     style="border-color: {{ $tag->color }}20; background-color: {{ $tag->color }}10;">
                    <span class="w-8 h-8 rounded-full" style="background-color: {{ $tag->color }}"></span>
                </div>
                
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">
                    No posts with this tag yet
                </h3>
                
                <p class="text-gray-600 mb-8">
                    There are no published posts tagged with "{{ $tag->name }}" yet. Check back later or explore other tags.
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

    <!-- Related Tags -->
    @if($posts->count() > 0)
    <div class="mt-16 bg-gray-50 rounded-lg p-8">
        <h3 class="text-2xl font-semibold text-center mb-8">Explore Related Tags</h3>
        <div class="flex flex-wrap justify-center gap-3">
            @php
                // Get tags that appear in the same posts as this tag
                $relatedTags = \App\Models\Tag::active()
                    ->where('id', '!=', $tag->id)
                    ->whereHas('posts', function($query) use ($tag) {
                        $query->whereIn('posts.id', $tag->posts()->pluck('posts.id'));
                    })
                    ->withCount(['posts' => function($query) {
                        $query->published();
                    }])
                    ->orderBy('posts_count', 'desc')
                    ->limit(15)
                    ->get();
                    
                // Fill up with other popular tags if needed
                if ($relatedTags->count() < 12) {
                    $additionalTags = \App\Models\Tag::active()
                        ->where('id', '!=', $tag->id)
                        ->whereNotIn('id', $relatedTags->pluck('id'))
                        ->withCount(['posts' => function($query) {
                            $query->published();
                        }])
                        ->orderBy('posts_count', 'desc')
                        ->limit(12 - $relatedTags->count())
                        ->get();
                    
                    $relatedTags = $relatedTags->merge($additionalTags);
                }
            @endphp
            
            @foreach($relatedTags as $relatedTag)
                <a href="{{ route('blog.tag', $relatedTag) }}" 
                   class="inline-flex items-center px-4 py-2 rounded-full border-2 transition-all hover:shadow-md hover:scale-105"
                   style="border-color: {{ $relatedTag->color }}; color: {{ $relatedTag->color }}; background-color: {{ $relatedTag->color }}10;">
                    <span class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $relatedTag->color }}"></span>
                    {{ $relatedTag->name }}
                    <span class="ml-2 text-xs opacity-75">({{ $relatedTag->posts_count }})</span>
                </a>
            @endforeach
        </div>

        @if($relatedTags->count() === 0)
        <div class="text-center text-gray-500">
            <p>No related tags found. Explore all posts to discover more topics!</p>
            <a href="{{ route('blog.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                View All Posts →
            </a>
        </div>
        @endif
    </div>
    @endif

    <!-- Tag Statistics -->
    @if($posts->count() > 0)
    <div class="mt-12 bg-white rounded-lg border border-gray-200 p-8">
        <h3 class="text-xl font-semibold mb-6 text-center">Tag Statistics</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center">
            <div class="p-4">
                <div class="text-3xl font-bold mb-2" style="color: {{ $tag->color }}">
                    {{ $posts->total() }}
                </div>
                <div class="text-sm text-gray-600">Total Posts</div>
            </div>
            <div class="p-4">
                <div class="text-3xl font-bold text-gray-800 mb-2">
                    {{ $posts->sum('views_count') }}
                </div>
                <div class="text-sm text-gray-600">Total Views</div>
            </div>
            <div class="p-4">
                <div class="text-3xl font-bold text-gray-800 mb-2">
                    {{ $posts->sum('likes_count') }}
                </div>
                <div class="text-sm text-gray-600">Total Likes</div>
            </div>
            <div class="p-4">
                <div class="text-3xl font-bold text-gray-800 mb-2">
                    {{ $posts->sum('comments_count') }}
                </div>
                <div class="text-sm text-gray-600">Total Comments</div>
            </div>
        </div>
    </div>
    @endif
</div>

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
<meta name="description" content="Explore posts tagged with {{ $tag->name }}. Discover articles and content related to {{ $tag->name }}.">
<meta name="keywords" content="{{ $tag->name }}, blog, articles, posts">

<!-- Open Graph -->
<meta property="og:title" content="{{ $tag->name }} Tag - Blog Posts">
<meta property="og:description" content="Explore posts tagged with {{ $tag->name }}. Discover articles and content related to {{ $tag->name }}.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ route('blog.tag', $tag) }}">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $tag->name }} Tag - Blog Posts">
<meta name="twitter:description" content="Explore posts tagged with {{ $tag->name }}. Discover articles and content related to {{ $tag->name }}.">
@endpush
@endsection