@extends('layouts.web.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Search Header -->
    <div class="mb-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">
                Search Results
            </h1>
            <p class="text-lg text-gray-600">
                @if($posts->count() > 0)
                    Found {{ $posts->total() }} {{ Str::plural('result', $posts->total()) }} for 
                    <span class="font-semibold text-gray-900">"{{ $query }}"</span>
                @else
                    No results found for <span class="font-semibold text-gray-900">"{{ $query }}"</span>
                @endif
            </p>
        </div>

        <!-- Search Form -->
        <div class="max-w-2xl mx-auto">
            <form method="GET" action="{{ route('blog.search') }}" class="relative">
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 h-6 w-6 text-gray-400" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" 
                           name="q" 
                           value="{{ $query }}" 
                           placeholder="Search for posts, authors, topics..." 
                           class="w-full pl-12 pr-4 py-4 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <button type="submit" 
                            class="absolute right-2 top-1/2 transform -translate-y-1/2 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md transition-colors">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($posts->count() > 0)
        <!-- Search Results -->
        <div class="space-y-8">
            @foreach($posts as $post)
            <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                <div class="md:flex">
                    @if($post->featured_image)
                    <div class="md:flex-shrink-0">
                        <a href="{{ route('blog.show', $post) }}">
                            <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" 
                                 class="h-48 w-full object-cover md:h-full md:w-48 hover:scale-105 transition-transform">
                        </a>
                    </div>
                    @endif
                    
                    <div class="p-8 flex-1">
                        <!-- Category Badge -->
                        <div class="mb-3">
                            <a href="{{ route('blog.category', $post->category) }}" 
                               class="inline-block px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-800 text-sm font-medium rounded-full transition-colors">
                                {{ $post->category->name }}
                            </a>
                        </div>

                        <!-- Title -->
                        <h2 class="text-2xl font-bold mb-3">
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
                            @foreach($post->tags->take(4) as $tag)
                                <a href="{{ route('blog.tag', $tag) }}" 
                                   class="inline-block px-2 py-1 text-xs rounded-full border transition-colors hover:shadow-sm"
                                   style="border-color: {{ $tag->color }}; color: {{ $tag->color }};">
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                        @endif

                        <!-- Meta Info -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <a href="{{ route('blog.author', $post->author->id) }}" 
                                   class="hover:text-blue-600 transition-colors font-medium">
                                    {{ $post->author->name }}
                                </a>
                                <span>{{ $post->published_at->format('M j, Y') }}</span>
                                <span>{{ $post->reading_time }} min read</span>
                            </div>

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
                        </div>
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
        <!-- No Results -->
        <div class="text-center py-16">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            
            <h3 class="text-2xl font-semibold text-gray-900 mb-4">
                No results found
            </h3>
            
            <div class="max-w-md mx-auto text-gray-600 mb-8">
                <p class="mb-4">We couldn't find any posts matching your search.</p>
                
                <div class="text-left">
                    <p class="font-medium mb-2">Try:</p>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        <li>Checking your spelling</li>
                        <li>Using different keywords</li>
                        <li>Searching for broader terms</li>
                        <li>Removing filters</li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('blog.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                    </svg>
                    Browse All Posts
                </a>
                
                <button onclick="document.querySelector('input[name=q]').focus()" 
                        class="inline-flex items-center px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Try Another Search
                </button>
            </div>
        </div>

        <!-- Search Suggestions -->
        <div class="bg-gray-50 rounded-lg p-8 mt-12">
            <h3 class="text-lg font-semibold mb-4">Popular Search Terms</h3>
            <div class="flex flex-wrap gap-2">
                @php
                $popularTerms = ['Laravel', 'JavaScript', 'Web Development', 'React', 'PHP', 'CSS', 'API', 'Tutorial', 'Tips', 'Best Practices'];
                @endphp
                @foreach($popularTerms as $term)
                    <a href="{{ route('blog.search', ['q' => $term]) }}" 
                       class="inline-block px-4 py-2 bg-white hover:bg-blue-50 text-gray-700 hover:text-blue-600 border border-gray-200 hover:border-blue-300 rounded-lg text-sm transition-colors">
                        {{ $term }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

<style>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection