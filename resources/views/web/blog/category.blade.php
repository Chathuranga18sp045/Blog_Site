@extends('layouts.web.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Category Header -->
    <div class="mb-12">
        <div class="text-center mb-8">
            @if($category->image)
            <div class="mb-6">
                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" 
                     class="w-32 h-32 mx-auto rounded-full object-cover shadow-lg">
            </div>
            @endif

            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $category->name }}</h1>
            
            @if($category->description)
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    {{ $category->description }}
                </p>
            @endif

            <div class="mt-6 flex items-center justify-center space-x-6 text-sm text-gray-500">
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
                    Updated {{ $category->updated_at->diffForHumans() }}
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
                        <span class="ml-4 text-sm font-medium text-gray-900">{{ $category->name }}</span>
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
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">
                    No posts in this category yet
                </h3>
                
                <p class="text-gray-600 mb-8">
                    This category doesn't have any published posts yet. Check back later or explore other categories.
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

    <!-- Related Categories -->
    @if($posts->count() > 0)
    <div class="mt-16 bg-gray-50 rounded-lg p-8">
        <h3 class="text-2xl font-semibold text-center mb-8">Explore Other Categories</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @php
                $otherCategories = \App\Models\Category::active()
                    ->where('id', '!=', $category->id)
                    ->withCount('activePosts')
                    ->orderBy('active_posts_count', 'desc')
                    ->limit(12)
                    ->get();
            @endphp
            
            @foreach($otherCategories as $otherCategory)
                <a href="{{ route('blog.category', $otherCategory) }}" 
                   class="group text-center p-4 bg-white rounded-lg hover:shadow-md transition-all border border-gray-200 hover:border-blue-300">
                    @if($otherCategory->image)
                        <img src="{{ Storage::url($otherCategory->image) }}" alt="{{ $otherCategory->name }}" 
                             class="w-12 h-12 mx-auto rounded-full object-cover mb-3 group-hover:scale-110 transition-transform">
                    @else
                        <div class="w-12 h-12 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                    @endif
                    <h4 class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors mb-1">
                        {{ $otherCategory->name }}
                    </h4>
                    <p class="text-sm text-gray-500">{{ $otherCategory->active_posts_count }} posts</p>
                </a>
            @endforeach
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
<meta name="description" content="{{ $category->meta_description ?: $category->description }}">
<meta name="keywords" content="{{ $category->name }}, blog, articles">

<!-- Open Graph -->
<meta property="og:title" content="{{ $category->meta_title ?: $category->name }} - Blog">
<meta property="og:description" content="{{ $category->meta_description ?: $category->description }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ route('blog.category', $category) }}">
@if($category->image)
<meta property="og:image" content="{{ Storage::url($category->image) }}">
@endif

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $category->meta_title ?: $category->name }} - Blog">
<meta name="twitter:description" content="{{ $category->meta_description ?: $category->description }}">
@if($category->image)
<meta name="twitter:image" content="{{ Storage::url($category->image) }}">
@endif
@endpush
@endsection