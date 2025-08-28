@extends('layouts.web.app')

@section('title', 'Blog Post - Coming Soon')
@section('meta_description', 'Individual blog post view - coming soon')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Placeholder for individual blog post -->
    <article class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
        <!-- Post Header -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-8 py-12 text-white text-center">
            <div class="mb-6">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white/20 backdrop-blur-sm text-white">
                    Coming Soon
                </span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Individual Blog Post
            </h1>
            <p class="text-xl text-indigo-100 max-w-2xl mx-auto">
                This is where individual blog posts will be displayed. The blog system will be implemented in the next phase.
            </p>
        </div>

        <!-- Post Meta -->
        <div class="px-8 py-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="flex items-center space-x-4 mb-4 md:mb-0">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">Author Name</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Published Date</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="reading-time">5 min read</span>
                    </span>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        123 views
                    </span>
                </div>
            </div>
        </div>

        <!-- Post Content -->
        <div class="px-8 py-12">
            <div class="prose prose-lg dark:prose-dark max-w-none">
                <p class="text-lg text-gray-600 dark:text-gray-300 leading-relaxed mb-6">
                    This is a placeholder for the blog post content. When the blog system is fully implemented, this page will display:
                </p>

                <ul class="space-y-2 text-gray-600 dark:text-gray-300 mb-8">
                    <li>• Rich text content with formatting</li>
                    <li>• Images and media</li>
                    <li>• Code syntax highlighting</li>
                    <li>• Interactive elements</li>
                    <li>• Social sharing buttons</li>
                    <li>• Like and save functionality</li>
                </ul>

                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Coming Features:</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600 dark:text-gray-300">
                        <div>✓ Rich Text Editor (TinyMCE/Trix)</div>
                        <div>✓ Image Upload & Management</div>
                        <div>✓ Categories & Tags</div>
                        <div>✓ Comment System</div>
                        <div>✓ Like & Save Posts</div>
                        <div>✓ Social Sharing</div>
                        <div>✓ SEO Optimization</div>
                        <div>✓ Reading Progress</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Post Actions -->
        <div class="px-8 py-6 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <!-- Like Button (Placeholder) -->
                    <button class="flex items-center space-x-2 text-gray-500 dark:text-gray-400 hover:text-red-500 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span>Like (0)</span>
                    </button>

                    <!-- Save Button (Placeholder) -->
                    <button class="flex items-center space-x-2 text-gray-500 dark:text-gray-400 hover:text-yellow-500 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                        </svg>
                        <span>Save</span>
                    </button>

                    <!-- Share Button -->
                    <button class="flex items-center space-x-2 text-gray-500 dark:text-gray-400 hover:text-blue-500 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                        </svg>
                        <span>Share</span>
                    </button>
                </div>

                <!-- Categories/Tags -->
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Tags:</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                        Coming Soon
                    </span>
                </div>
            </div>
        </div>
    </article>

    <!-- Comments Section Placeholder -->
    <section class="mt-12 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Comments</h3>
        
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Comment System Coming Soon</h4>
            <p class="text-gray-600 dark:text-gray-300">
                The interactive comment system will be implemented in the next phase of development.
            </p>
        </div>
    </section>

    <!-- Related Posts Section -->
    <section class="mt-12">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Related Posts</h3>
        
        <div class="text-center py-12 bg-gray-50 dark:bg-gray-800 rounded-lg">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <p class="text-gray-600 dark:text-gray-300">
                Related posts will appear here once we have blog content.
            </p>
        </div>
    </section>

    <!-- Back to Blog Link -->
    <div class="mt-12 text-center">
        <a href="{{ route('blog.index') }}" 
           class="inline-flex items-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Blog
        </a>
    </div>
</div>
@endsection