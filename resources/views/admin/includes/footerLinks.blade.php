<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Flowbite JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

<!-- Axios for AJAX requests -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<!-- Main Application Scripts -->
<script>
// Configure Axios defaults
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Set up CSRF token for all requests
let token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found');
}

// Global utility functions
window.AdminUtils = {
    // Show confirmation dialog
    showConfirm: function(title, text, confirmText = 'Yes', cancelText = 'No') {
        return Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: confirmText,
            cancelButtonText: cancelText,
            customClass: {
                popup: 'dark:bg-gray-800 dark:text-white',
                title: 'dark:text-white',
                confirmButton: 'hover:bg-blue-700',
                cancelButton: 'hover:bg-red-700'
            }
        });
    },
    
    // Show success message
    showSuccess: function(title, text = '') {
        return Swal.fire({
            title: title,
            text: text,
            icon: 'success',
            timer: 3000,
            timerProgressBar: true,
            customClass: {
                popup: 'dark:bg-gray-800 dark:text-white',
                title: 'dark:text-white'
            }
        });
    },
    
    // Show error message
    showError: function(title, text = '') {
        return Swal.fire({
            title: title,
            text: text,
            icon: 'error',
            customClass: {
                popup: 'dark:bg-gray-800 dark:text-white',
                title: 'dark:text-white'
            }
        });
    },
    
    // Show loading
    showLoading: function(title = 'Loading...') {
        return Swal.fire({
            title: title,
            allowOutsideClick: false,
            allowEscapeKey: false,
            allowEnterKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            },
            customClass: {
                popup: 'dark:bg-gray-800 dark:text-white',
                title: 'dark:text-white'
            }
        });
    },
    
    // Close loading
    closeLoading: function() {
        Swal.close();
    },
    
    // Format date
    formatDate: function(date, options = {}) {
        const defaultOptions = {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        return new Date(date).toLocaleDateString('en-US', {...defaultOptions, ...options});
    },
    
    // Copy to clipboard
    copyToClipboard: function(text) {
        return navigator.clipboard.writeText(text).then(() => {
            this.showToast('Copied to clipboard!', 'success');
        }).catch(err => {
            console.error('Failed to copy: ', err);
            this.showToast('Failed to copy to clipboard', 'error');
        });
    },
    
    // Show toast notification
    showToast: function(message, type = 'success') {
        if (window.showToast) {
            window.showToast(message, type);
        } else {
            // Fallback to SweetAlert toast
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
            
            Toast.fire({
                icon: type,
                title: message
            });
        }
    }
};

// Dark mode management
window.DarkModeManager = {
    init: function() {
        // Listen for system preference changes
        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        mediaQuery.addListener(this.handleSystemPreferenceChange.bind(this));
        
        // Update SweetAlert2 theme based on current mode
        this.updateSweetAlertTheme();
    },
    
    handleSystemPreferenceChange: function(e) {
        // Only change if user hasn't set a preference
        if (!localStorage.getItem('darkMode')) {
            if (e.matches) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            this.updateSweetAlertTheme();
        }
    },
    
    updateSweetAlertTheme: function() {
        const isDark = document.documentElement.classList.contains('dark');
        // Update any existing SweetAlert modals
        const swalContainer = document.querySelector('.swal2-container');
        if (swalContainer) {
            if (isDark) {
                swalContainer.classList.add('dark');
            } else {
                swalContainer.classList.remove('dark');
            }
        }
    },
    
    toggle: function() {
        const html = document.documentElement;
        const isDark = html.classList.toggle('dark');
        localStorage.setItem('darkMode', isDark);
        this.updateSweetAlertTheme();
        return isDark;
    }
};

// Enhanced error handling
window.addEventListener('error', function(e) {
    console.error('Global error:', e.error);
    if (window.AdminUtils) {
        window.AdminUtils.showError(
            'An unexpected error occurred',
            'Please refresh the page and try again. If the problem persists, contact support.'
        );
    }
});

// Handle unhandled promise rejections
window.addEventListener('unhandledrejection', function(e) {
    console.error('Unhandled promise rejection:', e.reason);
    if (window.AdminUtils) {
        window.AdminUtils.showError(
            'Network Error',
            'There was a problem connecting to the server. Please check your internet connection and try again.'
        );
    }
});

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize dark mode manager
    window.DarkModeManager.init();
    
    // Initialize tooltips if Flowbite is available
    if (typeof initTooltips === 'function') {
        initTooltips();
    }
    
    // Initialize dropdowns if Flowbite is available
    if (typeof initDropdowns === 'function') {
        initDropdowns();
    }
    
    // Add loading states to forms
    const forms = document.querySelectorAll('form[data-loading]');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
            }
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('[role="alert"]');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
    
    console.log('Admin Dashboard initialized successfully');
});

// Make functions globally available for backwards compatibility
window.showConfirm = (title, text, confirmText, cancelText) => 
    window.AdminUtils.showConfirm(title, text, confirmText, cancelText);
window.showSuccess = (title, text) => window.AdminUtils.showSuccess(title, text);
window.showError = (title, text) => window.AdminUtils.showError(title, text);
window.showLoading = (title) => window.AdminUtils.showLoading(title);
window.closeLoading = () => window.AdminUtils.closeLoading();
</script>

<!-- Performance monitoring -->
<script>
// Monitor page load performance
window.addEventListener('load', function() {
    if ('performance' in window) {
        const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
        if (loadTime > 3000) {
            console.warn('Page load time is slow:', loadTime + 'ms');
        }
    }
});

</script>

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
