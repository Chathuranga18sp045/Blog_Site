@extends('layouts.web.app')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="text-center">
            <!-- Logo -->
            <div class="flex justify-center mb-8">
                <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl">
                    <img src="{{ asset('image/logo.png') }}" alt="Vampior Designs Logo" class="h-16 w-auto object-contain mx-auto">
                </div>
            </div>
            
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Welcome to 
                <span class="bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">
                    Vampior Designs
                </span>
            </h1>
            
            <p class="text-xl md:text-2xl mb-8 text-gray-100 max-w-3xl mx-auto leading-relaxed">
                Where creativity meets community. Discover amazing stories, share your thoughts, and connect with writers from around the world.
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('blog.index') }}" 
                   class="bg-white text-indigo-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl">
                    <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
                    </svg>
                    Explore Stories
                </a>
                
                @guest
                    <a href="{{ route('register') }}" 
                       class="border-2 border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-200 hover:scale-105">
                        <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Start Writing Today
                    </a>
                @else
                    @if(Auth::user()->hasAnyRole(['editor', 'admin']))
                        <a href="{{ route('posts.create') }}" 
                           class="border-2 border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-200 hover:scale-105">
                            <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Write New Post
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </div>
    
    <!-- Animated background elements -->
    <div class="absolute top-20 left-20 w-32 h-32 bg-white/10 rounded-full blur-xl animate-pulse"></div>
    <div class="absolute bottom-20 right-20 w-24 h-24 bg-yellow-400/20 rounded-full blur-xl animate-pulse"></div>
    <div class="absolute top-1/2 right-1/4 w-16 h-16 bg-pink-400/20 rounded-full blur-xl animate-pulse"></div>
</section>

<!-- Stats Section -->
<section class="py-12 bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="bg-white dark:bg-gray-700 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">{{ $stats['total_posts'] }}</div>
                <div class="text-sm text-gray-600 dark:text-gray-300 font-medium">Blog Posts</div>
            </div>
            <div class="bg-white dark:bg-gray-700 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="text-3xl font-bold text-green-600 dark:text-green-400 mb-2">{{ $stats['total_users'] }}</div>
                <div class="text-sm text-gray-600 dark:text-gray-300 font-medium">Writers</div>
            </div>
            <div class="bg-white dark:bg-gray-700 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="text-3xl font-bold text-purple-600 dark:text-purple-400 mb-2">{{ $stats['total_comments'] }}</div>
                <div class="text-sm text-gray-600 dark:text-gray-300 font-medium">Comments</div>
            </div>
            <div class="bg-white dark:bg-gray-700 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="text-3xl font-bold text-pink-600 dark:text-pink-400 mb-2">{{ $stats['total_categories'] }}</div>
                <div class="text-sm text-gray-600 dark:text-gray-300 font-medium">Categories</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Posts Section -->
<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Featured Stories
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                Discover the most engaging and popular stories from our community of talented writers.
            </p>
        </div>
        
        @if(count($featuredPosts) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredPosts as $post)
                    <!-- Featured Post Card (will be implemented when we create blog posts) -->
                @endforeach
            </div>
        @else
            <!-- Placeholder for when no posts exist -->
            <div class="text-center py-16">
                <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-12 max-w-md mx-auto">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Posts Yet</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-6">Be the first to share an amazing story with our community!</p>
                    @auth
                        @if(Auth::user()->hasAnyRole(['editor', 'admin']))
                            <a href="{{ route('posts.create') }}" 
                               class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors duration-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Write First Post
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors duration-200">
                            Join Community
                        </a>
                    @endauth
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Explore Categories
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                Find stories that match your interests across various topics and categories.
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($popularCategories as $category)
                <a href="#" class="group bg-white dark:bg-gray-700 rounded-lg p-6 text-center hover:shadow-lg transition-all duration-200 hover:scale-105">
                    <div class="w-12 h-12 bg-{{ $category['color'] }}-500 rounded-lg mx-auto mb-4 flex items-center justify-center group-hover:bg-{{ $category['color'] }}-600 transition-colors duration-200">
                        @switch($category['name'])
                            @case('Technology')
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                @break
                            @case('Lifestyle')
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                @break
                            @case('Travel')
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                @break
                            @case('Food')
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                                </svg>
                                @break
                        @endswitch
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ $category['name'] }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $category['count'] }} posts</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Writers Section -->
<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Meet Our Writers
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                Talented individuals sharing their insights, experiences, and creativity with our community.
            </p>
        </div>
        
        @if(count($recentWriters) > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8">
                @foreach($recentWriters as $writer)
                    <div class="text-center group">
                        <div class="relative mb-4">
                            <img class="w-20 h-20 rounded-full mx-auto object-cover border-4 border-gray-200 dark:border-gray-600 group-hover:border-indigo-500 transition-all duration-200" 
                                 src="{{ $writer->avatar_url ?? $writer->profile_photo_url }}" 
                                 alt="{{ $writer->name }}">
                            <!-- Role Badge -->
                            <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2">
                                @if($writer->hasRole('admin'))
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 dark:bg-red-900 dark:text-red-200 rounded-full">
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 dark:bg-green-900 dark:text-green-200 rounded-full">
                                        Editor
                                    </span>
                                @endif
                            </div>
                        </div>
                        <h3 class="text-sm font-medium text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors duration-200">
                            {{ $writer->name }}
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Joined {{ $writer->created_at->format('M Y') }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-8 max-w-md mx-auto">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Growing Community</h3>
                    <p class="text-gray-600 dark:text-gray-300">Join our community of writers and start sharing your stories!</p>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-gradient-to-r from-indigo-500 to-purple-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Stay Updated
            </h2>
            <p class="text-lg text-indigo-100 mb-8 max-w-2xl mx-auto">
                Subscribe to our newsletter and never miss the latest stories, updates, and community highlights.
            </p>
            
            <div class="max-w-md mx-auto">
                <form action="#" method="POST" class="flex gap-3">
                    @csrf
                    <input type="email" 
                           name="email"
                           placeholder="Enter your email address"
                           required
                           class="flex-1 px-4 py-3 rounded-lg border-0 bg-white/20 backdrop-blur-sm text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all duration-200">
                    <button type="submit" 
                            class="bg-white text-indigo-600 hover:bg-gray-100 px-6 py-3 rounded-lg font-semibold transition-all duration-200 hover:scale-105 shadow-lg">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-16 bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">
            Ready to Share Your Story?
        </h2>
        <p class="text-lg text-gray-300 mb-8 max-w-2xl mx-auto">
            Join thousands of writers who have already discovered the power of community-driven storytelling.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            @guest
                <a href="{{ route('register') }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl">
                    <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    Create Free Account
                </a>
                <a href="{{ route('login') }}" 
                   class="border-2 border-white text-white hover:bg-white hover:text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-200 hover:scale-105">
                    Sign In
                </a>
            @else
                @if(Auth::user()->hasAnyRole(['editor', 'admin']))
                    <a href="{{ route('posts.create') }}" 
                       class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl">
                        <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Write Your First Post
                    </a>
                @endif
                <a href="{{ route('blog.index') }}" 
                   class="border-2 border-white text-white hover:bg-white hover:text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-200 hover:scale-105">
                    <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
                    </svg>
                    Explore Stories
                </a>
            @endauth
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Add smooth scrolling and animations
    document.addEventListener('DOMContentLoaded', function() {
        // Animate stats counters
        const statNumbers = document.querySelectorAll('[class*="text-3xl"]');
        statNumbers.forEach(stat => {
            const target = parseInt(stat.textContent);
            if (target > 0) {
                animateCounter(stat, 0, target, 2000);
            }
        });
        
        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Observe all section elements
        document.querySelectorAll('section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(section);
        });
    });
    
    function animateCounter(element, start, end, duration) {
        const startTime = Date.now();
        const range = end - start;
        
        function updateCounter() {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const current = Math.floor(start + (range * progress));
            element.textContent = current;
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            }
        }
        
        updateCounter();
    }
</script>
@endpush