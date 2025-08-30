<!-- Back to Top Button -->
<div id="back-to-top" class="fixed bottom-8 right-8 z-50 opacity-0 pointer-events-none transition-all duration-300">
    <button onclick="scrollToTop()" 
            class="bg-indigo-600 hover:bg-indigo-700 text-white p-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-110">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>
</div>

<!-- Quick Action Floating Menu (for authenticated users) -->
@auth
    @if(Auth::user()->hasAnyRole(['editor', 'admin']))
        <div class="fixed bottom-8 left-8 z-40" x-data="{ quickMenuOpen: false }">
            <!-- Quick Action Button -->
            <button @click="quickMenuOpen = !quickMenuOpen" 
                    class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-110">
                <svg :class="{'rotate-45': quickMenuOpen}" class="w-6 h-6 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </button>

            <!-- Quick Menu Items -->
            <div x-show="quickMenuOpen" 
                 x-transition:enter="transition ease-out duration-200" 
                 x-transition:enter-start="opacity-0 transform scale-95" 
                 x-transition:enter-end="opacity-100 transform scale-100"
                 @click.outside="quickMenuOpen = false"
                 class="absolute bottom-16 left-0 space-y-3">
                
                <!-- Write New Post -->
                <a href="{{ route('posts.create') }}" 
                   class="flex items-center space-x-3 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-4 py-3 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105 whitespace-nowrap">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span class="font-medium">Write Post</span>
                </a>

                <!-- My Posts -->
                <a href="{{ route('posts.my-posts') }}" 
                   class="flex items-center space-x-3 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-4 py-3 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105 whitespace-nowrap">
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium">My Posts</span>
                </a>

                @if(Auth::user()->hasRole('admin'))
                    <!-- Admin Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center space-x-3 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-4 py-3 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105 whitespace-nowrap">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.012-3a7.5 7.5 0 11-9.018 9.018"></path>
                        </svg>
                        <span class="font-medium">Admin Panel</span>
                    </a>
                @endif
            </div>
        </div>
    @endif
@endauth

<!-- Reading Progress Bar (for blog posts) -->
@if(request()->routeIs('blog.show'))
    <div id="reading-progress" class="fixed top-0 left-0 w-full h-1 bg-gray-200 dark:bg-gray-700 z-50">
        <div id="reading-progress-bar" class="h-full bg-indigo-600 transition-all duration-100 ease-out" style="width: 0%"></div>
    </div>
@endif

<script>
// Back to top functionality
window.addEventListener('scroll', function() {
    const backToTopButton = document.getElementById('back-to-top');
    if (window.pageYOffset > 300) {
        backToTopButton.style.opacity = '1';
        backToTopButton.style.pointerEvents = 'auto';
    } else {
        backToTopButton.style.opacity = '0';
        backToTopButton.style.pointerEvents = 'none';
    }
});

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Reading progress bar (for blog posts)
@if(request()->routeIs('blog.show'))
window.addEventListener('scroll', function() {
    const progressBar = document.getElementById('reading-progress-bar');
    if (progressBar) {
        const article = document.querySelector('article') || document.querySelector('main');
        if (article) {
            const articleHeight = article.offsetHeight;
            const windowHeight = window.innerHeight;
            const scrollTop = window.pageYOffset;
            const scrollPercent = (scrollTop / (articleHeight - windowHeight)) * 100;
            progressBar.style.width = Math.min(100, Math.max(0, scrollPercent)) + '%';
        }
    }
});
@endif
</script>