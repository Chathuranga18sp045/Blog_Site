@extends('layouts.web.app')

@section('content')
<!-- Hero Section -->
@if($featuredPosts->count() > 0)
<section class="relative bg-slate-900 text-white py-20 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M30 30c0-11.046-8.954-20-20-20s-20 8.954-20 20 8.954 20 20 20 20-8.954 20-20zm30 0c0-11.046-8.954-20-20-20s-20 8.954-20 20 8.954 20 20 20 20-8.954 20-20z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
    
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-slate-800/90 to-slate-900/90"></div>
    
    <!-- Decorative Elements -->
    <div class="absolute top-20 left-20 w-32 h-32 bg-amber-500/10 rounded-full blur-xl"></div>
    <div class="absolute bottom-20 right-20 w-40 h-40 bg-emerald-500/10 rounded-full blur-xl"></div>
    <div class="absolute top-1/2 right-1/4 w-24 h-24 bg-purple-500/10 rounded-full blur-xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-white via-amber-100 to-white">
                Welcome to Our Blog
            </h1>
            <p class="text-xl md:text-2xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                Discover amazing stories, insights, and knowledge from our community of writers
            </p>
        </div>
        
        <!-- Featured Posts -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featuredPosts as $post)
            <div class="group bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl overflow-hidden hover:bg-white/20 hover:border-amber-400/50 transition-all duration-300 hover:scale-105">
                @if($post->featured_image)
                    <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" 
                             class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                @endif
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex items-center px-2 py-1 bg-amber-500/20 text-amber-300 text-xs font-medium rounded-full">
                            <i class="fas fa-star mr-1"></i>
                            Featured
                        </span>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 group-hover:text-amber-300 transition-colors">
                        <a href="{{ route('blog.show', $post) }}">
                            {{ $post->title }}
                        </a>
                    </h3>
                    <p class="text-sm text-slate-300 mb-4 line-clamp-2">{{ $post->excerpt }}</p>
                    <div class="flex items-center justify-between text-sm text-slate-400">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user text-emerald-400"></i>
                            <span>{{ $post->author->name }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar text-purple-400"></i>
                            <span>{{ $post->published_at->format('M j, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Main Content -->
<div class="bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Main Content -->
            <div class="flex-1">
                <!-- Search and Filters -->
                <div class="mb-12 bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-search text-amber-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900">Find Your Next Read</h3>
                    </div>
                    
                    <form method="GET" action="{{ route('blog.index') }}" class="space-y-6">
                        <!-- Search Bar -->
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-search text-slate-400"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Search for articles, topics, or authors..." 
                                   class="w-full pl-12 pr-4 py-4 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-500 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200 bg-slate-50">
                        </div>

                        <!-- Filters Row -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <!-- Category Filter -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    <i class="fas fa-folder mr-1 text-emerald-500"></i>
                                    Category
                                </label>
                                <div class="relative">
                                    <select name="category" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent appearance-none bg-white">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                                                {{ $category->name }} ({{ $category->active_posts_count }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                                </div>
                            </div>

                            <!-- Sort Filter -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    <i class="fas fa-sort mr-1 text-purple-500"></i>
                                    Sort By
                                </label>
                                <div class="relative">
                                    <select name="sort" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent appearance-none bg-white">
                                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Latest</option>
                                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Viewed</option>
                                        <option value="most_liked" {{ request('sort') === 'most_liked' ? 'selected' : '' }}>Most Liked</option>
                                        <option value="most_commented" {{ request('sort') === 'most_commented' ? 'selected' : '' }}>Most Discussed</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-3 md:col-span-2 md:items-end">
                                <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 hover:scale-105 shadow-lg">
                                    <i class="fas fa-search mr-2"></i>
                                    Filter Posts
                                </button>

                                @if(request()->hasAny(['search', 'category', 'tag', 'sort']))
                                    <a href="{{ route('blog.index') }}" class="flex-1 bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 text-center">
                                        <i class="fas fa-times mr-2"></i>
                                        Clear All
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Posts Grid -->
                @if($posts->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($posts as $post)
                        <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-slate-100 group">
                            @if($post->featured_image)
                                <div class="aspect-w-16 aspect-h-9 overflow-hidden relative">
                                    <a href="{{ route('blog.show', $post) }}">
                                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" 
                                             class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                    </a>
                                    <!-- Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>
                            @endif
                            
                            <div class="p-6">
                                <!-- Category Badge -->
                                <div class="mb-4">
                                    <a href="{{ route('blog.category', $post->category) }}" 
                                       class="inline-flex items-center px-3 py-1 bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-sm font-medium rounded-full transition-colors">
                                        <i class="fas fa-tag mr-1"></i>
                                        {{ $post->category->name }}
                                    </a>
                                </div>

                                <!-- Title -->
                                <h2 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-amber-600 transition-colors">
                                    <a href="{{ route('blog.show', $post) }}" class="line-clamp-2">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                <!-- Excerpt -->
                                @if($post->excerpt)
                                    <p class="text-slate-600 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
                                @endif

                                <!-- Tags -->
                                @if($post->tags->count() > 0)
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach($post->tags->take(3) as $tag)
                                            <a href="{{ route('blog.tag', $tag) }}" 
                                               class="inline-block px-2 py-1 text-xs rounded-full bg-slate-100 text-slate-600 hover:bg-purple-100 hover:text-purple-700 transition-colors">
                                                #{{ $tag->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Meta Info -->
                                <div class="flex items-center justify-between text-sm text-slate-500 mb-4">
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-user text-slate-400"></i>
                                            <a href="{{ route('blog.author', $post->author->id) }}" class="hover:text-amber-600 transition-colors font-medium">
                                                {{ $post->author->name }}
                                            </a>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-calendar text-slate-400"></i>
                                            <span>{{ $post->published_at->format('M j, Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-clock text-slate-400"></i>
                                            <span>{{ $post->reading_time }} min</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Stats -->
                                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                                    <div class="flex items-center gap-4 text-sm text-slate-500">
                                        <span class="flex items-center gap-1 hover:text-slate-700 transition-colors">
                                            <i class="fas fa-eye"></i>
                                            {{ number_format($post->views_count) }}
                                        </span>
                                        <span class="flex items-center gap-1 hover:text-rose-500 transition-colors">
                                            <i class="fas fa-heart"></i>
                                            {{ number_format($post->likes_count) }}
                                        </span>
                                        <span class="flex items-center gap-1 hover:text-blue-500 transition-colors">
                                            <i class="fas fa-comment"></i>
                                            {{ number_format($post->comments_count) }}
                                        </span>
                                    </div>

                                    <a href="{{ route('blog.show', $post) }}" 
                                       class="inline-flex items-center text-amber-600 hover:text-amber-700 font-medium text-sm transition-colors group">
                                        Read More 
                                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-16">
                        {{ $posts->links() }}
                    </div>
                @else
                    <!-- No Posts Found -->
                    <div class="text-center py-16">
                        <div class="bg-white rounded-2xl shadow-sm p-12 max-w-md mx-auto">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 rounded-full mb-6">
                                <i class="fas fa-search text-slate-400 text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-900 mb-2">No articles found</h3>
                            <p class="text-slate-600 mb-6">We couldn't find any posts matching your search criteria. Try adjusting your filters.</p>
                            @if(request()->hasAny(['search', 'category', 'tag']))
                                <a href="{{ route('blog.index') }}" 
                                   class="inline-flex items-center px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl transition-all duration-200 hover:scale-105">
                                    <i class="fas fa-refresh mr-2"></i>
                                    View All Posts
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <aside class="w-full lg:w-80 space-y-8">
                <!-- Recent Posts -->
                @if($recentPosts->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-900 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-amber-600"></i>
                        </div>
                        Recent Posts
                    </h3>
                    <div class="space-y-5">
                        @foreach($recentPosts as $recentPost)
                        <div class="flex gap-4 group">
                            @if($recentPost->featured_image)
                                <img src="{{ asset('storage/' . $recentPost->featured_image) }}" alt="{{ $recentPost->title }}" 
                                     class="w-16 h-16 object-cover rounded-xl flex-shrink-0 group-hover:scale-105 transition-transform duration-200">
                            @else
                                <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-file-alt text-slate-400"></i>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-slate-900 line-clamp-2 group-hover:text-amber-600 transition-colors">
                                    <a href="{{ route('blog.show', $recentPost) }}">{{ $recentPost->title }}</a>
                                </h4>
                                <div class="flex items-center gap-3 text-xs text-slate-500 mt-2">
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-calendar"></i>
                                        {{ $recentPost->published_at->format('M j, Y') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-comment"></i>
                                        {{ $recentPost->comments_count }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Popular Tags -->
                @if($popularTags->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-900 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tags text-purple-600"></i>
                        </div>
                        Popular Tags
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($popularTags as $tag)
                            <a href="{{ route('blog.tag', $tag) }}" 
                               class="inline-flex items-center px-3 py-2 text-sm rounded-full bg-slate-100 text-slate-700 hover:bg-purple-100 hover:text-purple-700 transition-all duration-200 hover:scale-105">
                                #{{ $tag->name }}
                                <span class="ml-2 text-xs bg-white rounded-full px-2 py-0.5">{{ $tag->active_posts_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Categories -->
                @if($categories->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-900 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-folder text-emerald-600"></i>
                        </div>
                        Categories
                    </h3>
                    <div class="space-y-2">
                        @foreach($categories as $category)
                            <a href="{{ route('blog.category', $category) }}" 
                               class="flex items-center justify-between py-3 px-4 rounded-xl hover:bg-slate-50 transition-colors group">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-folder-open text-emerald-500 group-hover:text-emerald-600"></i>
                                    <span class="text-slate-700 group-hover:text-emerald-600 font-medium">{{ $category->name }}</span>
                                </div>
                                <span class="text-sm text-slate-500 bg-slate-100 px-3 py-1 rounded-full group-hover:bg-emerald-100 group-hover:text-emerald-700">
                                    {{ $category->active_posts_count }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Newsletter -->
                <div class="bg-gradient-to-br from-amber-500 to-orange-500 text-white rounded-2xl p-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-envelope text-white text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-3">Stay Updated</h3>
                        <p class="text-sm text-amber-100 mb-4">Get the latest articles delivered to your inbox weekly.</p>
                        <form action="#" method="POST" class="space-y-3">
                            @csrf
                            <input type="email" 
                                   name="email" 
                                   placeholder="Your email address"
                                   required
                                   class="w-full px-4 py-3 border-0 rounded-xl text-slate-900 placeholder-slate-500 focus:ring-2 focus:ring-white/50">
                            <button type="submit" 
                                    class="w-full bg-white hover:bg-slate-100 text-amber-600 px-4 py-3 rounded-xl font-semibold transition-all duration-200 hover:scale-105">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Subscribe Now
                            </button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced animations for cards
    const cards = document.querySelectorAll('article');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Smooth scroll for pagination
    if (window.location.hash) {
        document.querySelector('.grid').scrollIntoView({ 
            behavior: 'smooth' 
        });
    }
    
    // Search input enhancement
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            this.parentElement.style.boxShadow = '0 0 0 3px rgba(245, 158, 11, 0.1)';
        });
        
        searchInput.addEventListener('blur', function() {
            this.parentElement.style.boxShadow = 'none';
        });
    }
});
</script>
@endpush