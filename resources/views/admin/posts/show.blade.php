@extends('layouts.admin.app')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">View Post</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $post->title }}</p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <a href="{{ route('admin.posts.edit', $post) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Post
                </a>
                @if($post->status === 'published')
                    <a href="{{ route('admin.posts.preview', $post) }}" 
                       target="_blank"
                       class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        View Live
                    </a>
                @endif
                <a href="{{ route('admin.posts.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Posts
                </a>
            </div>
        </div>
    </div>

    <!-- Post Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                <!-- Featured Image -->
                @if($post->featured_image)
                    <div class="aspect-w-16 aspect-h-9">
                        <img class="w-full h-64 object-cover" 
                             src="{{ Storage::url($post->featured_image) }}" 
                             alt="{{ $post->title }}">
                    </div>
                @endif

                <!-- Content -->
                <div class="p-6">
                    <!-- Title -->
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">{{ $post->title }}</h1>

                    <!-- Meta Info -->
                    <div class="flex flex-wrap items-center gap-4 mb-6 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex items-center">
                            <i class="fas fa-user mr-2"></i>
                            By {{ $post->author->name }}
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2"></i>
                            {{ $post->created_at->format('M j, Y \a\t g:i A') }}
                        </div>
                        @if($post->published_at)
                            <div class="flex items-center">
                                <i class="fas fa-eye mr-2"></i>
                                Published {{ $post->published_at->format('M j, Y \a\t g:i A') }}
                            </div>
                        @endif
                    </div>

                    <!-- Excerpt -->
                    @if($post->excerpt)
                        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Excerpt</h3>
                            <p class="text-gray-700 dark:text-gray-300">{{ $post->excerpt }}</p>
                        </div>
                    @endif

                    <!-- Content -->
                    <div class="prose prose-lg max-w-none dark:prose-invert">
                        {!! $post->content !!}
                    </div>

                    <!-- Tags -->
                    @if($post->tags->isNotEmpty())
                        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Tags</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($post->tags as $tag)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Status Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Post Status</h3>
                <div class="space-y-4">
                    <div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Status:</span>
                        @php
                            $statusClasses = [
                                'published' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                'draft' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                'archived' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$post->status] }} ml-2">
                            {{ ucfirst($post->status) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Category:</span>
                        <span class="ml-2 text-sm font-medium text-gray-900 dark:text-white">{{ $post->category->name }}</span>
                    </div>
                    <div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Slug:</span>
                        <span class="ml-2 text-sm font-mono text-gray-900 dark:text-white">{{ $post->slug }}</span>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Statistics</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Views</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($post->views_count) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Comments</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $post->comments_count }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Likes</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $post->likes_count }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Bookmarks</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $post->bookmarks_count }}</span>
                    </div>
                </div>
            </div>

            <!-- SEO Information -->
            @if($post->meta_title || $post->meta_description)
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">SEO Information</h3>
                <div class="space-y-4">
                    @if($post->meta_title)
                        <div>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Meta Title:</span>
                            <p class="text-sm font-medium text-gray-900 dark:text-white mt-1">{{ $post->meta_title }}</p>
                        </div>
                    @endif
                    @if($post->meta_description)
                        <div>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Meta Description:</span>
                            <p class="text-sm text-gray-900 dark:text-white mt-1">{{ $post->meta_description }}</p>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Actions</h3>
                <div class="space-y-3">
                    <!-- Duplicate -->
                    <form action="{{ route('admin.posts.duplicate', $post) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-copy mr-2"></i>
                            Duplicate Post
                        </button>
                    </form>

                    <!-- Delete -->
                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Are you sure you want to delete this post? This action cannot be undone.')"
                                class="w-full flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-trash mr-2"></i>
                            Delete Post
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection