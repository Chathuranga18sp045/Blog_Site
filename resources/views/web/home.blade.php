@extends('layouts.web.app')

@section('content')
<!-- Hero Section -->
<section class="relative bg-slate-900 text-white overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1519389950473-47ba0277781c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')] bg-cover bg-center opacity-10"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="text-center">
            <!-- Logo -->
            <div class="flex justify-center mb-8">
                <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20">
                    <img src="{{ asset('image/logo2.png') }}" alt="Vampior Designs Logo" class="h-16 w-auto object-contain mx-auto">
                </div>
            </div>
            
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Welcome to 
                <span class="text-amber-400">
                    Vampior Designs
                </span>
            </h1>
            
            <p class="text-xl md:text-2xl mb-10 text-slate-200 max-w-3xl mx-auto leading-relaxed">
                Where creativity meets community. Discover amazing stories, share your thoughts, and connect with writers from around the world.
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('blog.index') }}" 
                   class="bg-amber-500 hover:bg-amber-600 text-slate-900 px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl">
                    <i class="fas fa-book-open mr-2"></i>
                    Explore Stories
                </a>
                
                @guest
                    <a href="{{ route('register') }}" 
                       class="border-2 border-white text-white hover:bg-white hover:text-slate-900 px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-200 hover:scale-105">
                        <i class="fas fa-pen-fancy mr-2"></i>
                        Start Writing Today
                    </a>
                @else
                    @if(Auth::user()->hasAnyRole(['editor', 'admin']))
                        <a href="{{ route('posts.create') }}" 
                           class="border-2 border-white text-white hover:bg-white hover:text-slate-900 px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-200 hover:scale-105">
                            <i class="fas fa-plus mr-2"></i>
                            Write New Post
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </div>
    
    <!-- Decorative elements -->
    <div class="absolute top-20 left-20 w-32 h-32 bg-amber-400/20 rounded-full blur-xl"></div>
    <div class="absolute bottom-20 right-20 w-24 h-24 bg-emerald-400/20 rounded-full blur-xl"></div>
    <div class="absolute top-1/2 right-1/4 w-16 h-16 bg-purple-400/20 rounded-full blur-xl"></div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
            <div class="text-center bg-slate-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-200 hover:scale-105">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-full mb-4">
                    <i class="fas fa-newspaper text-indigo-600 text-xl"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 mb-2">{{ number_format($stats['total_posts']) }}</div>
                <div class="text-sm text-slate-600 font-medium">Blog Posts</div>
            </div>
            <div class="text-center bg-slate-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-200 hover:scale-105">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-emerald-100 rounded-full mb-4">
                    <i class="fas fa-users text-emerald-600 text-xl"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 mb-2">{{ number_format($stats['total_users']) }}</div>
                <div class="text-sm text-slate-600 font-medium">Writers</div>
            </div>
            <div class="text-center bg-slate-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-200 hover:scale-105">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-purple-100 rounded-full mb-4">
                    <i class="fas fa-comments text-purple-600 text-xl"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 mb-2">{{ number_format($stats['total_comments']) }}</div>
                <div class="text-sm text-slate-600 font-medium">Comments</div>
            </div>
            <div class="text-center bg-slate-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-200 hover:scale-105">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-amber-100 rounded-full mb-4">
                    <i class="fas fa-tags text-amber-600 text-xl"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 mb-2">{{ number_format($stats['total_categories']) }}</div>
                <div class="text-sm text-slate-600 font-medium">Categories</div>
            </div>
            <div class="text-center bg-slate-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-200 hover:scale-105">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-rose-100 rounded-full mb-4">
                    <i class="fas fa-heart text-rose-600 text-xl"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 mb-2">{{ number_format($stats['total_likes']) }}</div>
                <div class="text-sm text-slate-600 font-medium">Likes</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Posts Section -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                Featured Stories
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Discover the most engaging and popular stories from our community of talented writers.
            </p>
        </div>
        
        @if(count($featuredPosts) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredPosts->take(6) as $post)
                    <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden group">
                        @if($post->featured_image)
                            <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                                <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                     alt="{{ $post->title }}"
                                     class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center gap-4 mb-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-{{ $post->category->name == 'Technology' ? 'indigo' : ($post->category->name == 'Travel' ? 'emerald' : 'purple') }}-100 text-{{ $post->category->name == 'Technology' ? 'indigo' : ($post->category->name == 'Travel' ? 'emerald' : 'purple') }}-800">
                                    {{ $post->category->name }}
                                </span>
                                <span class="text-slate-500 text-sm">{{ $post->published_at->format('M d, Y') }}</span>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-900 mb-3 group-hover:text-amber-600 transition-colors duration-200">
                                <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-slate-600 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $post->author->profile_photo_url }}" 
                                         alt="{{ $post->author->name }}"
                                         class="w-8 h-8 rounded-full object-cover">
                                    <span class="text-sm font-medium text-slate-700">{{ $post->author->name }}</span>
                                </div>
                                <div class="flex items-center gap-4 text-slate-500 text-sm">
                                    <span><i class="fas fa-heart mr-1"></i>{{ $post->likes_count }}</span>
                                    <span><i class="fas fa-comment mr-1"></i>{{ $post->comments_count }}</span>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <!-- Placeholder for when no posts exist -->
            <div class="text-center py-20">
                <div class="bg-white rounded-2xl p-12 max-w-md mx-auto shadow-sm">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 rounded-full mb-6">
                        <i class="fas fa-pen-alt text-slate-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-2">No Posts Yet</h3>
                    <p class="text-slate-600 mb-6">Be the first to share an amazing story with our community!</p>
                    @auth
                        @if(Auth::user()->hasAnyRole(['editor', 'admin']))
                            <a href="{{ route('posts.create') }}" 
                               class="inline-flex items-center px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl transition-colors duration-200">
                                <i class="fas fa-plus mr-2"></i>
                                Write First Post
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl transition-colors duration-200">
                            Join Community
                        </a>
                    @endauth
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Categories Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                Explore Categories
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Find stories that match your interests across various topics and categories.
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($popularCategories as $category)
                <a href="{{ route('blog.category', $category['slug'] ?? '#') }}" 
                   class="group bg-slate-50 hover:bg-{{ $category['color'] }}-50 rounded-2xl p-8 text-center transition-all duration-200 hover:shadow-lg hover:scale-105">
                    <div class="w-12 h-12 bg-{{ $category['color'] }}-500 rounded-xl mx-auto mb-4 flex items-center justify-center group-hover:bg-{{ $category['color'] }}-600 transition-colors duration-200">
                        @switch($category['name'])
                            @case('Technology')
                                <i class="fas fa-laptop-code text-white text-lg"></i>
                                @break
                            @case('Lifestyle')
                                <i class="fas fa-heart text-white text-lg"></i>
                                @break
                            @case('Travel')
                                <i class="fas fa-plane text-white text-lg"></i>
                                @break
                            @case('Food')
                                <i class="fas fa-utensils text-white text-lg"></i>
                                @break
                            @default
                                <i class="fas fa-bookmark text-white text-lg"></i>
                        @endswitch
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-2 group-hover:text-{{ $category['color'] }}-600 transition-colors duration-200">
                        {{ $category['name'] }}
                    </h3>
                    <p class="text-sm text-slate-500">{{ $category['count'] }} posts</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Latest Posts Section -->
@if(count($latestPosts) > 0)
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                Latest Stories
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Fresh content from our community of writers, updated regularly with new perspectives and insights.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestPosts->take(8) as $post)
                <article class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-200 overflow-hidden group">
                    @if($post->featured_image)
                        <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                            <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                 alt="{{ $post->title }}"
                                 class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                    @endif
                    <div class="p-4">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-xs font-medium text-slate-500">{{ $post->category->name }}</span>
                            <span class="text-slate-400">•</span>
                            <span class="text-xs text-slate-500">{{ $post->published_at->format('M d') }}</span>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-900 mb-2 group-hover:text-amber-600 transition-colors duration-200">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ Str::limit($post->title, 50) }}</a>
                        </h3>
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $post->author->name }}</span>
                            <div class="flex items-center gap-2">
                                <span><i class="fas fa-heart mr-1"></i>{{ $post->likes_count }}</span>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('blog.index') }}" 
               class="inline-flex items-center px-8 py-3 bg-slate-900 hover:bg-slate-800 text-white font-medium rounded-xl transition-all duration-200 hover:scale-105">
                <i class="fas fa-arrow-right mr-2"></i>
                View All Posts
            </a>
        </div>
    </div>
</section>
@endif

<!-- Writers Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                Meet Our Writers
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Talented individuals sharing their insights, experiences, and creativity with our community.
            </p>
        </div>
        
        @if(count($recentWriters) > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8">
                @foreach($recentWriters as $writer)
                    <div class="text-center group">
                        <div class="relative mb-4">
                            <img class="w-20 h-20 rounded-full mx-auto object-cover border-4 border-slate-100 group-hover:border-emerald-400 transition-all duration-200" 
                                 src="{{ $writer->avatar_url ?? $writer->profile_photo_url }}" 
                                 alt="{{ $writer->name }}">
                            <!-- Role Badge -->
                            <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2">
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold text-emerald-800 bg-emerald-100 rounded-full">
                                    <i class="fas fa-pen mr-1"></i>
                                    Editor
                                </span>
                            </div>
                        </div>
                        <h3 class="text-sm font-medium text-slate-900 group-hover:text-emerald-600 transition-colors duration-200">
                            {{ $writer->name }}
                        </h3>
                        <p class="text-xs text-slate-500 mb-1">
                            {{ $writer->published_posts_count }} {{ Str::plural('post', $writer->published_posts_count) }}
                        </p>
                        <p class="text-xs text-slate-400">
                            Joined {{ $writer->created_at->format('M Y') }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="bg-slate-50 rounded-2xl p-8 max-w-md mx-auto">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-slate-100 rounded-full mb-4">
                        <i class="fas fa-users text-slate-400 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-2">Growing Community</h3>
                    <p class="text-slate-600">Join our community of writers and start sharing your stories!</p>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-20 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                Stay Updated
            </h2>
            <p class="text-lg text-slate-300 mb-10 max-w-2xl mx-auto">
                Subscribe to our newsletter and never miss the latest stories, updates, and community highlights.
            </p>
            
            <div class="max-w-md mx-auto">
                <form action="#" method="POST" class="flex gap-3">
                    @csrf
                    <input type="email" 
                           name="email"
                           placeholder="Enter your email address"
                           required
                           class="flex-1 px-4 py-3 rounded-xl border-0 bg-slate-800 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 transition-all duration-200">
                    <button type="submit" 
                            class="bg-amber-500 hover:bg-amber-600 text-slate-900 px-6 py-3 rounded-xl font-semibold transition-all duration-200 hover:scale-105 shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 bg-amber-500 text-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">
            Ready to Share Your Story?
        </h2>
        <p class="text-lg text-slate-700 mb-10 max-w-2xl mx-auto">
            Join thousands of writers who have already discovered the power of community-driven storytelling.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            @guest
                <a href="{{ route('register') }}" 
                   class="bg-slate-900 hover:bg-slate-800 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-200 hover:scale-105 shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i>
                    Create Free Account
                </a>
                <a href="{{ route('login') }}" 
                   class="border-2 border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-200 hover:scale-105">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Sign In
                </a>
            @else
                @if(Auth::user()->hasAnyRole(['editor', 'admin']))
                    <a href="{{ route('posts.create') }}" 
                       class="bg-slate-900 hover:bg-slate-800 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-200 hover:scale-105 shadow-lg">
                        <i class="fas fa-pen mr-2"></i>
                        Write Your First Post
                    </a>
                @endif
                <a href="{{ route('blog.index') }}" 
                   class="border-2 border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-200 hover:scale-105">
                    <i class="fas fa-book-open mr-2"></i>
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
            const target = parseInt(stat.textContent.replace(/,/g, ''));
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
        
        // Observe all sections
        document.querySelectorAll('section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(section);
        });
        
        // Hover effects for category cards
        document.querySelectorAll('[class*="group"]').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
    
    function animateCounter(element, start, end, duration) {
        const startTime = Date.now();
        const range = end - start;
        
        function updateCounter() {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const current = Math.floor(start + (range * progress));
            element.textContent = current.toLocaleString();
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            }
        }
        
        updateCounter();
    }
    
    // Newsletter form handling
    document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        
        // Simple validation
        if (email) {
            // Here you would typically send the email to your backend
            alert('Thank you for subscribing! We\'ll keep you updated.');
            this.reset();
        }
    });
</script>
@endpush