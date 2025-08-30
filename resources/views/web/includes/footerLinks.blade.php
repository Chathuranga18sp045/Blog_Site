<!-- Additional JavaScript Libraries -->

<!-- Prism.js for Code Syntax Highlighting (for blog posts) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-core.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>

<!-- Custom JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    
    // Initialize dark mode
    initializeDarkMode();
    
    // Initialize search functionality
    initializeSearch();
    
    // Initialize lazy loading for images
    initializeLazyLoading();
    
    // Initialize form enhancements
    initializeFormEnhancements();
    
    // Initialize reading time calculator
    initializeReadingTime();
    
    // Initialize share functionality
    initializeShareButtons();
});

// Dark mode functionality
function initializeDarkMode() {
    const darkModeToggle = document.getElementById('theme-toggle');
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
            updateDarkModeIcon();
        });
    }
}

function updateDarkModeIcon() {
    const darkIcon = document.getElementById('theme-toggle-dark-icon');
    const lightIcon = document.getElementById('theme-toggle-light-icon');
    
    if (document.documentElement.classList.contains('dark')) {
        if (lightIcon) lightIcon.classList.remove('hidden');
        if (darkIcon) darkIcon.classList.add('hidden');
    } else {
        if (lightIcon) lightIcon.classList.add('hidden');
        if (darkIcon) darkIcon.classList.remove('hidden');
    }
}

// Search functionality
function initializeSearch() {
    const searchInput = document.querySelector('input[type="text"]');
    if (searchInput && searchInput.placeholder && searchInput.placeholder.includes('Search')) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length >= 3) {
                searchTimeout = setTimeout(() => {
                    // Implement search functionality here
                    console.log('Searching for:', query);
                }, 300);
            }
        });
    }
}

// Lazy loading for images
function initializeLazyLoading() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        observer.unobserve(img);
                    }
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
}

// Form enhancements
function initializeFormEnhancements() {
    // Auto-resize textareas
    document.querySelectorAll('textarea').forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });

    // Form validation feedback
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                const originalText = submitButton.innerHTML;
                submitButton.innerHTML = `
                    <div class="loading-spinner inline-block mr-2"></div>
                    Processing...
                `;
                
                // Re-enable after 5 seconds as fallback
                setTimeout(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalText;
                }, 5000);
            }
        });
    });
}

// Reading time calculator
function initializeReadingTime() {
    const articleContent = document.querySelector('article .post-content, .blog-content, .content');
    if (articleContent) {
        const text = articleContent.textContent || articleContent.innerText || '';
        const wordsPerMinute = 200;
        const wordCount = text.split(/\s+/).length;
        const readingTime = Math.ceil(wordCount / wordsPerMinute);
        
        // Find reading time element and update it
        const readingTimeElement = document.querySelector('.reading-time');
        if (readingTimeElement) {
            readingTimeElement.textContent = `${readingTime} min read`;
        }
    }
}

// Share functionality
function initializeShareButtons() {
    document.querySelectorAll('.share-button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const platform = this.dataset.platform;
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            
            let shareUrl = '';
            
            switch(platform) {
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
                    break;
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    break;
                case 'linkedin':
                    shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
                    break;
                case 'copy':
                    navigator.clipboard.writeText(window.location.href).then(() => {
                        showNotification('Link copied to clipboard!');
                    });
                    return;
            }
            
            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        });
    });
}

// Notification system
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${
        type === 'success' ? 'bg-green-500 text-white' : 
        type === 'error' ? 'bg-red-500 text-white' : 
        'bg-blue-500 text-white'
    }`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Like/Save post functionality
function toggleLike(postId) {
    fetch(`/posts/${postId}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        const likeButton = document.querySelector(`[data-post-id="${postId}"] .like-button`);
        const likeCount = document.querySelector(`[data-post-id="${postId}"] .like-count`);
        
        if (data.liked) {
            likeButton.classList.add('text-red-500');
            likeButton.classList.remove('text-gray-500');
        } else {
            likeButton.classList.remove('text-red-500');
            likeButton.classList.add('text-gray-500');
        }
        
        if (likeCount) {
            likeCount.textContent = data.count;
        }
    })
    .catch(error => {
        showNotification('Error updating like status', 'error');
    });
}

function toggleSave(postId) {
    fetch(`/posts/${postId}/save`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        const saveButton = document.querySelector(`[data-post-id="${postId}"] .save-button`);
        
        if (data.saved) {
            saveButton.classList.add('text-yellow-500');
            saveButton.classList.remove('text-gray-500');
            showNotification('Post saved successfully!');
        } else {
            saveButton.classList.remove('text-yellow-500');
            saveButton.classList.add('text-gray-500');
            showNotification('Post removed from saved items');
        }
    })
    .catch(error => {
        showNotification('Error updating save status', 'error');
    });
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl+K or Cmd+K to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.querySelector('input[type="text"]');
        if (searchInput && searchInput.placeholder && searchInput.placeholder.includes('Search')) {
            searchInput.focus();
        }
    }
    
    // Escape to close modals/dropdowns
    if (e.key === 'Escape') {
        document.querySelectorAll('[x-data]').forEach(element => {
            // Close Alpine.js dropdowns/modals
            if (element.__x) {
                const data = element.__x.$data;
                Object.keys(data).forEach(key => {
                    if (key.includes('Open') || key.includes('Show')) {
                        data[key] = false;
                    }
                });
            }
        });
    }
});

// Performance monitoring
window.addEventListener('load', function() {
    // Log page load time
    const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
    console.log(`Page loaded in ${loadTime}ms`);
    
    // Initialize Google Analytics if available
    if (typeof gtag !== 'undefined') {
        gtag('config', 'GA_MEASUREMENT_ID', {
            page_title: document.title,
            page_location: window.location.href
        });
    }
});

// Error handling
window.addEventListener('error', function(e) {
    console.error('JavaScript error:', e.error);
    // You could send errors to a logging service here
});

window.addEventListener('unhandledrejection', function(e) {
    console.error('Unhandled promise rejection:', e.reason);
    // You could send errors to a logging service here
});
</script>

<!-- Google Analytics (if needed) -->
@if(config('services.google_analytics.id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics.id') }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{{ config("services.google_analytics.id") }}');
</script>


@endif

@stack('footer-scripts')

{{-- Delete Link alert  --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Existing init code ...

    // Attach SweetAlert delete confirmation to all elements with .delete-link
    document.querySelectorAll('.delete-link').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault(); // Stop default form submission
            const form = btn.closest('form'); // Find parent form

            if (!form) return;

        Swal.fire({
            title: 'Are you sure you want to delete this?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No',
            // IMPORTANT: turn off default styles so Tailwind classes take effect
            buttonsStyling: false,
            focusCancel: true,
            customClass: {
                popup: 'dark:bg-gray-800 dark:text-white',
                title: 'dark:text-white',
                actions: 'swal2-actions flex gap-3',
                confirmButton:
                'inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400',
                cancelButton:
                'inline-flex items-center px-4 py-2 rounded-md bg-red-600 text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400'
            }
            }).then((result) => {
            if (result.isConfirmed) form.submit();
            });

        });
    });
});
</script>