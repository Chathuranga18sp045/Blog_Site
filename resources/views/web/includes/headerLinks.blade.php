<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ config('app.name', 'Vampior Designs') }} - @yield('title', 'Modern Blogging Platform')</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

<!-- Favicon and Icons -->
<link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">

<!-- Meta Tags -->
<meta name="description" content="@yield('meta_description', 'Join Vampior Designs - A modern blogging platform where creativity meets community. Share your stories, discover amazing content.')">
<meta name="keywords" content="@yield('meta_keywords', 'blog, writing, community, vampior designs, stories, articles, creative writing')">
<meta name="author" content="Vampior Designs">
<meta name="robots" content="index, follow">

<!-- Open Graph Meta Tags -->
<meta property="og:title" content="@yield('og_title', config('app.name', 'Vampior Designs') . ' - Modern Blogging Platform')">
<meta property="og:description" content="@yield('og_description', 'Join our community of writers and readers. Share your stories, discover amazing content.')">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('image/logo.png'))">
<meta property="og:image:alt" content="Vampior Designs Logo">
<meta property="og:site_name" content="{{ config('app.name', 'Vampior Designs') }}">

<!-- Twitter Meta Tags -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('twitter_title', config('app.name', 'Vampior Designs') . ' - Modern Blogging Platform')">
<meta name="twitter:description" content="@yield('twitter_description', 'Join our community of writers and readers. Share your stories, discover amazing content.')">
<meta name="twitter:image" content="@yield('twitter_image', asset('image/logo.png'))">

<!-- Additional Meta Tags -->
<meta name="application-name" content="{{ config('app.name', 'Vampior Designs') }}">
<meta name="theme-color" content="#4f46e5">
<meta name="msapplication-TileColor" content="#4f46e5">

<!-- Canonical URL -->
<link rel="canonical" href="{{ url()->current() }}">

<!-- Scripts -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- Alpine.js -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Flowbite JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

<!-- Custom Styles -->
<style>
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f5f9;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Dark mode scrollbar */
    .dark ::-webkit-scrollbar-track {
        background: #1e293b;
    }
    
    .dark ::-webkit-scrollbar-thumb {
        background: #475569;
    }
    
    .dark ::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    /* Smooth transitions */
    * {
        transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }

    /* Loading animation */
    .loading-spinner {
        border: 2px solid #f3f4f6;
        border-top: 2px solid #4f46e5;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Hover effects */
    .hover-lift:hover {
        transform: translateY(-2px);
    }

    /* Focus styles */
    .focus-ring:focus {
        outline: 2px solid transparent;
        outline-offset: 2px;
        box-shadow: 0 0 0 2px #4f46e5;
    }
</style>

<!-- Dark mode script -->
<script>
    // Check for saved theme or default to system preference
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
        localStorage.theme = 'dark';
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.theme = 'light';
    }
</script>

@stack('head')