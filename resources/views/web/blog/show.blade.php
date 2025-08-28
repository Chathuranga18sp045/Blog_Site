@extends('layouts.web.app')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Post Header -->
    <header class="mb-8">
        <!-- Category Badge -->
        <div class="mb-4">
            <a href="{{ route('blog.category', $post->category) }}" 
               class="inline-block px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-800 text-sm font-medium rounded-full transition-colors">
                {{ $post->category->name }}
            </a>
        </div>

        <!-- Title -->
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
            {{ $post->title }}
        </h1>

        <!-- Excerpt -->
        @if($post->excerpt)
            <p class="text-xl text-gray-600 mb-8 leading-relaxed">{{ $post->excerpt }}</p>
        @endif

        <!-- Post Meta -->
        <div class="flex flex-wrap items-center gap-6 text-sm text-gray-500 border-b border-gray-200 pb-8">
            <div class="flex items-center space-x-3">
                @if($post->author->profile_photo_url)
                    <img src="{{ $post->author->profile_photo_url }}" alt="{{ $post->author->name }}" 
                         class="w-10 h-10 rounded-full">
                @else
                    <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                @endif
                <div>
                    <a href="{{ route('blog.author', $post->author->id) }}" 
                       class="text-gray-900 hover:text-blue-600 font-medium transition-colors">
                        {{ $post->author->name }}
                    </a>
                </div>
            </div>

            <time datetime="{{ $post->published_at->toISOString() }}">
                {{ $post->published_at->format('F j, Y') }}
            </time>

            <span>{{ $post->reading_time }} min read</span>

            <div class="flex items-center space-x-4">
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ number_format($post->views_count) }} views
                </span>
            </div>
        </div>

        <!-- Social Actions -->
        @auth
        <div class="flex items-center space-x-4 mt-6">
            <!-- Like Button -->
            <button onclick="toggleLike({{ $post->id }})" 
                    id="like-button"
                    class="flex items-center space-x-2 px-4 py-2 rounded-full border transition-all {{ isset($userInteractions['liked']) && $userInteractions['liked'] ? 'bg-red-50 border-red-300 text-red-600' : 'bg-gray-50 border-gray-300 text-gray-600 hover:bg-red-50 hover:border-red-300 hover:text-red-600' }}">
                <svg class="w-5 h-5" fill="{{ isset($userInteractions['liked']) && $userInteractions['liked'] ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
                <span id="like-count">{{ $post->likes()->count() }}</span>
            </button>

            <!-- Bookmark Button -->
            <button onclick="toggleBookmark({{ $post->id }})" 
                    id="bookmark-button"
                    class="flex items-center space-x-2 px-4 py-2 rounded-full border transition-all {{ isset($userInteractions['bookmarked']) && $userInteractions['bookmarked'] ? 'bg-yellow-50 border-yellow-300 text-yellow-600' : 'bg-gray-50 border-gray-300 text-gray-600 hover:bg-yellow-50 hover:border-yellow-300 hover:text-yellow-600' }}">
                <svg class="w-5 h-5" fill="{{ isset($userInteractions['bookmarked']) && $userInteractions['bookmarked'] ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                </svg>
                <span>{{ isset($userInteractions['bookmarked']) && $userInteractions['bookmarked'] ? 'Saved' : 'Save' }}</span>
            </button>

            <!-- Share Button -->
            <button onclick="sharePost()" 
                    class="flex items-center space-x-2 px-4 py-2 rounded-full border bg-gray-50 border-gray-300 text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                </svg>
                <span>Share</span>
            </button>
        </div>
        @endauth
    </header>

    <!-- Featured Image -->
    @if($post->featured_image)
    <div class="mb-8">
        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" 
             class="w-full h-64 md:h-96 object-cover rounded-lg shadow-sm">
    </div>
    @endif

    <!-- Post Content -->
    <div class="prose prose-lg max-w-none mb-12">
        {!! $post->content !!}
    </div>

    <!-- Tags -->
    @if($post->tags->count() > 0)
    <div class="mb-12">
        <h3 class="text-lg font-semibold mb-4">Tags</h3>
        <div class="flex flex-wrap gap-3">
            @foreach($post->tags as $tag)
                <a href="{{ route('blog.tag', $tag) }}" 
                   class="inline-block px-4 py-2 text-sm rounded-full border transition-all hover:shadow-sm"
                   style="border-color: {{ $tag->color }}; color: {{ $tag->color }}; background-color: {{ $tag->color }}10;">
                    {{ $tag->name }}
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Author Bio -->
    <div class="bg-gray-50 rounded-lg p-8 mb-12">
        <div class="flex items-start space-x-4">
            @if($post->author->profile_photo_url)
                <img src="{{ $post->author->profile_photo_url }}" alt="{{ $post->author->name }}" 
                     class="w-16 h-16 rounded-full">
            @else
                <div class="w-16 h-16 bg-gray-300 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            @endif
            <div class="flex-1">
                <h4 class="text-lg font-semibold">{{ $post->author->name }}</h4>
                <p class="text-gray-600 mt-1">Content writer and blogger with expertise in technology and digital trends.</p>
                <a href="{{ route('blog.author', $post->author->id) }}" 
                   class="inline-block mt-3 text-blue-600 hover:text-blue-800 font-medium transition-colors">
                    View all posts by {{ $post->author->name }} →
                </a>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <section class="mb-12">
        <h3 class="text-2xl font-bold mb-8">
            Comments ({{ $post->comments()->count() }})
        </h3>

        @auth
        <!-- Comment Form -->
        <form action="{{ route('blog.comment.store', $post) }}" method="POST" class="mb-12">
            @csrf
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="flex items-start space-x-4">
                    @if(auth()->user()->profile_photo_url)
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" 
                             class="w-10 h-10 rounded-full">
                    @else
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1">
                        <textarea name="content" rows="4" required
                                  placeholder="Share your thoughts..."
                                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                        <div class="flex items-center justify-between mt-4">
                            <p class="text-sm text-gray-500">Your comment will be reviewed before publishing.</p>
                            <button type="submit" 
                                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                                Post Comment
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        @else
        <!-- Login Prompt -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center mb-12">
            <p class="text-gray-600 mb-4">Join the conversation! Log in to share your thoughts.</p>
            <a href="{{ route('login') }}" 
               class="inline-block px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                Log In to Comment
            </a>
        </div>
        @endauth

        <!-- Comments List -->
        @if($post->comments->count() > 0)
        <div class="space-y-6">
            @foreach($post->comments as $comment)
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="flex items-start space-x-4">
                    @if($comment->user->profile_photo_url)
                        <img src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }}" 
                             class="w-10 h-10 rounded-full">
                    @else
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <h4 class="font-medium text-gray-900">{{ $comment->user->name }}</h4>
                            <time class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</time>
                        </div>
                        <div class="text-gray-700 mb-4">{{ $comment->content }}</div>
                        
                        @auth
                        <button onclick="toggleReplyForm({{ $comment->id }})" 
                                class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">
                            Reply
                        </button>
                        @endauth
                    </div>
                </div>

                <!-- Reply Form -->
                @auth
                <div id="reply-form-{{ $comment->id }}" class="hidden mt-6 ml-14">
                    <form action="{{ route('blog.comment.store', $post) }}" method="POST">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <div class="flex items-start space-x-4">
                            @if(auth()->user()->profile_photo_url)
                                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" 
                                     class="w-8 h-8 rounded-full">
                            @else
                                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <textarea name="content" rows="3" required
                                          placeholder="Write a reply..."
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                                <div class="flex items-center space-x-2 mt-2">
                                    <button type="submit" 
                                            class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded font-medium transition-colors">
                                        Reply
                                    </button>
                                    <button type="button" onclick="toggleReplyForm({{ $comment->id }})"
                                            class="px-4 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm rounded font-medium transition-colors">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                @endauth

                <!-- Replies -->
                @if($comment->replies->count() > 0)
                <div class="ml-14 mt-6 space-y-4">
                    @foreach($comment->replies as $reply)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-start space-x-3">
                            @if($reply->user->profile_photo_url)
                                <img src="{{ $reply->user->profile_photo_url }}" alt="{{ $reply->user->name }}" 
                                     class="w-8 h-8 rounded-full">
                            @else
                                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <h5 class="text-sm font-medium text-gray-900">{{ $reply->user->name }}</h5>
                                    <time class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</time>
                                </div>
                                <div class="text-sm text-gray-700">{{ $reply->content }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            <p>No comments yet. Be the first to share your thoughts!</p>
        </div>
        @endif
    </section>
</article>

<!-- Related Posts -->
@if($relatedPosts->count() > 0)
<section class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center mb-12">Related Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($relatedPosts as $relatedPost)
            <article class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                @if($relatedPost->featured_image)
                    <a href="{{ route('blog.show', $relatedPost) }}">
                        <img src="{{ Storage::url($relatedPost->featured_image) }}" alt="{{ $relatedPost->title }}" 
                             class="w-full h-48 object-cover hover:scale-105 transition-transform">
                    </a>
                @endif
                <div class="p-4">
                    <div class="mb-2">
                        <a href="{{ route('blog.category', $relatedPost->category) }}" 
                           class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            {{ $relatedPost->category->name }}
                        </a>
                    </div>
                    <h3 class="font-semibold mb-2 line-clamp-2">
                        <a href="{{ route('blog.show', $relatedPost) }}" class="hover:text-blue-600 transition-colors">
                            {{ $relatedPost->title }}
                        </a>
                    </h3>
                    <div class="flex items-center text-sm text-gray-500">
                        <span>{{ $relatedPost->author->name }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $relatedPost->published_at->format('M j, Y') }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
// Like functionality
async function toggleLike(postId) {
    try {
        const response = await fetch(`/blog/${postId}/like`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            const button = document.getElementById('like-button');
            const count = document.getElementById('like-count');
            const heart = button.querySelector('svg');
            
            if (result.liked) {
                button.className = 'flex items-center space-x-2 px-4 py-2 rounded-full border bg-red-50 border-red-300 text-red-600 transition-all';
                heart.setAttribute('fill', 'currentColor');
            } else {
                button.className = 'flex items-center space-x-2 px-4 py-2 rounded-full border bg-gray-50 border-gray-300 text-gray-600 hover:bg-red-50 hover:border-red-300 hover:text-red-600 transition-all';
                heart.setAttribute('fill', 'none');
            }
            
            count.textContent = result.likes_count;
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    }
}

// Bookmark functionality
async function toggleBookmark(postId) {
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
            const button = document.getElementById('bookmark-button');
            const text = button.querySelector('span');
            const icon = button.querySelector('svg');
            
            if (result.bookmarked) {
                button.className = 'flex items-center space-x-2 px-4 py-2 rounded-full border bg-yellow-50 border-yellow-300 text-yellow-600 transition-all';
                text.textContent = 'Saved';
                icon.setAttribute('fill', 'currentColor');
            } else {
                button.className = 'flex items-center space-x-2 px-4 py-2 rounded-full border bg-gray-50 border-gray-300 text-gray-600 hover:bg-yellow-50 hover:border-yellow-300 hover:text-yellow-600 transition-all';
                text.textContent = 'Save';
                icon.setAttribute('fill', 'none');
            }
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    }
}

// Reply form toggle
function toggleReplyForm(commentId) {
    const form = document.getElementById(`reply-form-${commentId}`);
    form.classList.toggle('hidden');
    
    if (!form.classList.contains('hidden')) {
        const textarea = form.querySelector('textarea');
        textarea.focus();
    }
}

// Share functionality
function sharePost() {
    if (navigator.share) {
        navigator.share({
            title: document.title,
            url: window.location.href
        });
    } else {
        // Fallback to copy URL
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Link copied to clipboard!');
        });
    }
}
</script>

@push('styles')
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

.prose {
    color: #374151;
    max-width: none;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
    color: #111827;
    font-weight: 600;
    line-height: 1.25;
}

.prose h2 {
    font-size: 1.875rem;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.prose h3 {
    font-size: 1.5rem;
    margin-top: 1.5rem;
    margin-bottom: 0.75rem;
}

.prose p {
    margin-bottom: 1.25rem;
    line-height: 1.75;
}

.prose img {
    border-radius: 0.5rem;
    margin: 2rem 0;
}

.prose ul, .prose ol {
    margin: 1.25rem 0;
    padding-left: 1.75rem;
}

.prose li {
    margin: 0.5rem 0;
}

.prose blockquote {
    font-style: italic;
    border-left: 4px solid #e5e7eb;
    padding-left: 1rem;
    margin: 1.5rem 0;
    color: #6b7280;
}

.prose code {
    background-color: #f3f4f6;
    padding: 0.125rem 0.375rem;
    border-radius: 0.25rem;
    font-size: 0.875rem;
    color: #dc2626;
}

.prose pre {
    background-color: #1f2937;
    color: #f9fafb;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin: 1.5rem 0;
}

.prose pre code {
    background-color: transparent;
    color: inherit;
    padding: 0;
}
</style>
@endpush
@endsection