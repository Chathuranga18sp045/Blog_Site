<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Meta Tags for Better SEO -->
        <meta name="description" content="Join Vampior Designs - A modern blogging platform where creativity meets community.">
        <meta name="keywords" content="blog, writing, community, vampior designs">
        <meta name="author" content="Vampior Designs">
        
        <!-- Open Graph Meta Tags -->
        <meta property="og:title" content="{{ config('app.name', 'Laravel') }} - Modern Blogging Platform">
        <meta property="og:description" content="Join our community of writers and readers. Share your stories, discover amazing content.">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        
        <!-- Additional Meta Tags -->
        <meta name="theme-color" content="#4f46e5">
        <link rel="apple-touch-icon" href="/favicon.ico">

        <!-- Custom Styles -->
        <style>
            /* Custom scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
            }
            
            ::-webkit-scrollbar-track {
                background: #f1f5f9;
            }
            
            ::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 3px;
            }
            
            ::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }
            
            /* Dark mode scrollbar */
            @media (prefers-color-scheme: dark) {
                ::-webkit-scrollbar-track {
                    background: #1e293b;
                }
                
                ::-webkit-scrollbar-thumb {
                    background: #475569;
                }
                
                ::-webkit-scrollbar-thumb:hover {
                    background: #64748b;
                }
            }

            /* Animated background */
            .animated-bg {
                background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
                background-size: 400% 400%;
                animation: gradientBG 15s ease infinite;
            }
            
            @keyframes gradientBG {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            /* Floating particles effect */
            .particles {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: -1;
            }
            
            .particle {
                position: absolute;
                width: 4px;
                height: 4px;
                background: rgba(255, 255, 255, 0.5);
                border-radius: 50%;
                animation: float 6s ease-in-out infinite;
            }
            
            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 1; }
                50% { transform: translateY(-20px) rotate(180deg); opacity: 0.5; }
            }

            /* Glass morphism effect */
            .glass {
                backdrop-filter: blur(16px) saturate(180%);
                -webkit-backdrop-filter: blur(16px) saturate(180%);
                background-color: rgba(255, 255, 255, 0.75);
                border: 1px solid rgba(255, 255, 255, 0.125);
            }
            
            .glass-dark {
                backdrop-filter: blur(16px) saturate(180%);
                -webkit-backdrop-filter: blur(16px) saturate(180%);
                background-color: rgba(17, 25, 40, 0.75);
                border: 1px solid rgba(255, 255, 255, 0.125);
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Background with animated gradient -->
        <div class="fixed inset-0 animated-bg opacity-5"></div>
        
        <!-- Floating particles -->
        <div class="particles" id="particles"></div>
        
        <!-- Main content -->
        <div class="relative z-10">
            {{ $slot }}
        </div>

        <!-- Toast notifications container -->
        <div id="toast-container" class="fixed top-4 right-4 space-y-2 z-50"></div>

        <!-- Scripts -->
        <script>
            // Create floating particles
            function createParticles() {
                const particlesContainer = document.getElementById('particles');
                const particleCount = 50;
                
                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'particle';
                    particle.style.left = Math.random() * 100 + '%';
                    particle.style.animationDelay = Math.random() * 6 + 's';
                    particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
                    particlesContainer.appendChild(particle);
                }
            }
            
            // Initialize particles when page loads
            document.addEventListener('DOMContentLoaded', createParticles);
            
            // Toast notification function
            function showToast(message, type = 'info') {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                const colors = {
                    success: 'bg-green-500',
                    error: 'bg-red-500',
                    warning: 'bg-yellow-500',
                    info: 'bg-blue-500'
                };
                
                toast.className = `${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full opacity-0`;
                toast.textContent = message;
                
                container.appendChild(toast);
                
                // Animate in
                setTimeout(() => {
                    toast.classList.remove('translate-x-full', 'opacity-0');
                }, 100);
                
                // Animate out and remove
                setTimeout(() => {
                    toast.classList.add('translate-x-full', 'opacity-0');
                    setTimeout(() => container.removeChild(toast), 300);
                }, 4000);
            }

            // Dark mode detection and handling
            function handleDarkMode() {
                if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }

            // Initialize dark mode
            handleDarkMode();

            // Listen for system theme changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', handleDarkMode);

            // Form validation enhancements
            document.addEventListener('DOMContentLoaded', function() {
                // Real-time form validation
                const forms = document.querySelectorAll('form');
                forms.forEach(form => {
                    const inputs = form.querySelectorAll('input[required]');
                    inputs.forEach(input => {
                        input.addEventListener('blur', function() {
                            validateField(this);
                        });
                        
                        input.addEventListener('input', function() {
                            clearFieldError(this);
                        });
                    });
                });
            });

            function validateField(field) {
                const value = field.value.trim();
                const fieldName = field.name;
                let isValid = true;
                let errorMessage = '';

                // Basic validation
                if (field.hasAttribute('required') && !value) {
                    isValid = false;
                    errorMessage = 'This field is required.';
                } else if (field.type === 'email' && value && !isValidEmail(value)) {
                    isValid = false;
                    errorMessage = 'Please enter a valid email address.';
                } else if (fieldName === 'password' && value && value.length < 8) {
                    isValid = false;
                    errorMessage = 'Password must be at least 8 characters long.';
                }

                if (!isValid) {
                    showFieldError(field, errorMessage);
                } else {
                    clearFieldError(field);
                }

                return isValid;
            }

            function showFieldError(field, message) {
                clearFieldError(field);
                field.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
                field.classList.remove('border-gray-300', 'dark:border-gray-600');
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'field-error text-red-500 text-xs mt-1';
                errorDiv.textContent = message;
                field.parentNode.appendChild(errorDiv);
            }

            function clearFieldError(field) {
                const existingError = field.parentNode.querySelector('.field-error');
                if (existingError) {
                    existingError.remove();
                }
                field.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
                field.classList.add('border-gray-300', 'dark:border-gray-600');
            }

            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            // Enhanced loading states for buttons
            document.addEventListener('click', function(e) {
                if (e.target.matches('button[type="submit"], input[type="submit"]')) {
                    const button = e.target;
                    const form = button.closest('form');
                    
                    // Validate form before showing loading state
                    if (form) {
                        const inputs = form.querySelectorAll('input[required]');
                        let formIsValid = true;
                        
                        inputs.forEach(input => {
                            if (!validateField(input)) {
                                formIsValid = false;
                            }
                        });
                        
                        if (formIsValid) {
                            button.disabled = true;
                            const originalText = button.textContent;
                            button.innerHTML = `
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Processing...
                            `;
                            
                            // Reset button state if form submission fails
                            setTimeout(() => {
                                button.disabled = false;
                                button.textContent = originalText;
                            }, 10000);
                        } else {
                            e.preventDefault();
                        }
                    }
                }
            });

            // Accessibility enhancements
            document.addEventListener('keydown', function(e) {
                // Skip to main content with Ctrl+/
                if ((e.ctrlKey || e.metaKey) && e.key === '/') {
                    e.preventDefault();
                    const mainContent = document.querySelector('main') || document.querySelector('.main-content');
                    if (mainContent) {
                        mainContent.focus();
                    }
                }
            });

            // Performance optimization - lazy load background images
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            if (img.dataset.src) {
                                img.src = img.dataset.src;
                                img.removeAttribute('data-src');
                                observer.unobserve(img);
                            }
                        }
                    });
                });

                document.querySelectorAll('img[data-src]').forEach(img => {
                    imageObserver.observe(img);
                });
            }
        </script>
    </body>
</html>