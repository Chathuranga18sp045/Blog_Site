@extends('layouts.web.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Bookmarks</h1>
                <p class="text-gray-600 mt-2">Posts you've saved for later reading</p>
            </div>
            
            @if($posts->count() > 0)
            <div class="text-sm text-gray-500">
                {{ $posts->total() }} {{ Str::plural('post', $posts->total()) }} saved
            </div>
            @endif
        </div>

        <!-- Navigation Breadcrumb -->
        <nav class="flex" aria-label="Breadcrumb">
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
                        <span class="ml-4 text-sm font-medium text-gray-500">My Bookmarks</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    @if($posts->count() > 0)
        <!-- Bookmarked Posts -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow overflow-hidden">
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
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('blog.author', $post->author->id) }}" class="hover:text-blue-600 transition-colors">
                                {{ $post->author->name }}
                            </a>
                            <span>{{ $post->published_at->format('M j, Y') }}</span>
                        </div>
                        <span>{{ $post->reading_time }} min read</span>
                    </div>

                    <!-- Actions -->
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
                                {{ number_format($post->likes->count()) }}
                            </span>
                        </div>

                        <div class="flex items-center space-x-2">
                            <!-- Remove Bookmark -->
                            <button onclick="toggleBookmark({{ $post->id }}, this)" 
                                    class="flex items-center px-3 py-1.5 text-sm bg-red-50 hover:bg-red-100 text-red-600 rounded-lg border border-red-200 transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" stroke="none" viewBox="0 0 24 24">
                                    <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                </svg>
                                Remove
                            </button>

                            <!-- Read More -->
                            <a href="{{ route('blog.show', $post) }}" 
                               class="flex items-center px-3 py-1.5 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                                Read
                            </a>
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
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                </svg>
                
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">
                    No bookmarks yet
                </h3>
                
                <p class="text-gray-600 mb-8">
                    Start exploring and save interesting posts for later reading. Click the bookmark icon on any post to add it to your collection.
                </p>

                <div class="space-y-4">
                    <a href="{{ route('blog.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Discover Posts
                    </a>
                </div>
            </div>
        </div>

        <!-- How to Bookmark -->
        <div class="bg-blue-50 rounded-lg p-8 mt-8">
            <div class="max-w-2xl mx-auto text-center">
                <h3 class="text-lg font-semibold text-blue-900 mb-4">
                    How to bookmark posts
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-blue-800">
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 bg-blue-200 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <p class="font-medium mb-1">1. Find a Post</p>
                        <p class="text-blue-700">Browse our blog and find interesting articles</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 bg-blue-200 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                            </svg>
                        </div>
                        <p class="font-medium mb-1">2. Click Bookmark</p>
                        <p class="text-blue-700">Click the bookmark icon to save the post</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 bg-blue-200 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="currentColor" stroke="none" viewBox="0 0 24 24">
                                <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                            </svg>
                        </div>
                        <p class="font-medium mb-1">3. Read Later</p>
                        <p class="text-blue-700">Access your saved posts anytime from here</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
// Remove bookmark functionality
async function toggleBookmark(postId, button) {
    try {
        const response = await fetch(`/blog/${postId}/bookmark`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Remove the post card from the page with animation
            const postCard = button.closest('article');
            postCard.style.transition = 'all 0.3s ease';
            postCard.style.opacity = '0';
            postCard.style.transform = 'scale(0.95)';
            
            setTimeout(() => {
                postCard.remove();
                
                // Check if there are no more posts
                const remainingPosts = document.querySelectorAll('article').length;
                if (remainingPosts === 0) {
                    location.reload(); // Reload to show empty state
                }
            }, 300);
            
            // Show success message
            showNotification('Post removed from bookmarks', 'success');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    }
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white z-50 transition-all duration-300 ${
        type === 'success' ? 'bg-green-600' : 
        type === 'error' ? 'bg-red-600' : 'bg-blue-600'
    }`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}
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
@endsection