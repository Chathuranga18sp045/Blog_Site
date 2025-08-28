<header class="flex items-center justify-between px-6 py-12 -mt-10 bg-gray-100 text-black shadow dark:bg-gray-900 dark:text-white">
    
    <!-- Success Toast (hidden by default) -->
    <div id="successToast" class="fixed top-4 right-4 z-50 hidden">
        <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span id="toastMessage"></span>
            </div>
        </div>
    </div>

    <!-- Left side (Logo/brand) -->
    <a href="{{ route('admin.dashboard') }}" class="flex items-center ml-6">
        <h1 class="text-2xl font-bold">Blog Admin</h1>
    </a>

    <!-- Right side (Dark mode toggle, notifications, settings, and profile dropdown) -->
    <div class="flex items-center space-x-4">
        
        <!-- Dark Mode Toggle Button -->
        <button
            id="darkModeToggle"
            title="Toggle dark mode"
            class="p-2 bg-white dark:bg-gray-700 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none transition-all duration-200"
            onclick="toggleDarkMode()"
        >
            <!-- Sun Icon (visible in dark mode) -->
            <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-yellow-500 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="4" />
                <path d="M12 2v2" />
                <path d="M12 20v2" />
                <path d="M4.93 4.93l1.41 1.41" />
                <path d="M17.66 17.66l1.41 1.41" />
                <path d="M2 12h2" />
                <path d="M20 12h2" />
                <path d="M6.34 17.66l-1.41 1.41" />
                <path d="M19.07 4.93l-1.41 1.41" />
            </svg>
            <!-- Moon Icon (visible in light mode) -->
            <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700 dark:text-gray-300 block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
            </svg>
        </button>

        <!-- Notifications Icon with Badge and Dropdown -->
        <div class="relative">
            <button 
                id="notificationsToggle"
                onclick="toggleNotifications()"
                class="p-2 bg-white dark:bg-gray-700 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none relative transition-all duration-200"
                title="Notifications"
            >
                <svg fill="currentColor" height="16px" width="16px" viewBox="0 0 611.999 611.999" xmlns="http://www.w3.org/2000/svg">
                    <g>
                        <path d="M570.107,500.254c-65.037-29.371-67.511-155.441-67.559-158.622v-84.578c0-81.402-49.742-151.399-120.427-181.203
                        C381.969,34,347.883,0,306.001,0c-41.883,0-75.968,34.002-76.121,75.849c-70.682,29.804-120.425,99.801-120.425,181.203v84.578
                        c-0.046,3.181-2.522,129.251-67.561,158.622c-7.409,3.347-11.481,11.412-9.768,19.36c1.711,7.949,8.74,13.626,16.871,13.626h164.88
                        c3.38,18.594,12.172,35.892,25.619,49.903c17.86,18.608,41.479,28.856,66.502,28.856c25.025,0,48.644-10.248,66.502-28.856
                        c13.449-14.012,22.241-31.311,25.619-49.903h164.88c8.131,0,15.159-5.676,16.872-13.626C581.586,511.664,577.516,503.6,570.107,500.254z"/>
                    </g>
                </svg>
                
                <!-- Notification Badge -->
                <span id="notificationBadge" class="absolute -top-2 -right-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full hidden">
                    0
                </span>
            </button>

            <!-- Notifications Dropdown -->
            <div 
                id="notificationsDropdown"
                class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-md shadow-lg z-50 overflow-hidden hidden border border-gray-200 dark:border-gray-700"
            >
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3">
                        <h3 class="text-lg font-semibold dark:text-white">Notifications</h3>
                        <button 
                            onclick="markAllAsRead()"
                            class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                        >
                            Mark all as read
                        </button>
                    </div>
                </div>
                
                <div class="max-h-96 overflow-y-auto" id="notificationsList">
                    <!-- Notifications will be loaded here -->
                    <div class="flex flex-col items-center justify-center py-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No notifications</p>
                    </div>
                </div>
                
                <!-- View all link -->
                <div class="p-3 border-t border-gray-200 dark:border-gray-700">
                    <a href="#" class="block w-full text-center text-sm font-medium text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-gray-700 py-2 rounded-md transition-colors duration-200">
                        View all notifications
                    </a>
                </div>
            </div>
        </div>

        <!-- Settings Icon Button -->
        <div class="relative">
            <button class="p-2 bg-white dark:bg-gray-700 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none transition-all duration-200" title="Settings">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-black dark:text-white">
                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"></circle>
                    <path d="M13.7654 2.15224C13.3978 2 12.9319 2 12 2C11.0681 2 10.6022 2 10.2346 2.15224C9.74457 2.35523 9.35522 2.74458 9.15223 3.23463C9.05957 3.45834 9.0233 3.7185 9.00911 4.09799C8.98826 4.65568 8.70226 5.17189 8.21894 5.45093C7.73564 5.72996 7.14559 5.71954 6.65219 5.45876C6.31645 5.2813 6.07301 5.18262 5.83294 5.15102C5.30704 5.08178 4.77518 5.22429 4.35436 5.5472C4.03874 5.78938 3.80577 6.1929 3.33983 6.99993C2.87389 7.80697 2.64092 8.21048 2.58899 8.60491C2.51976 9.1308 2.66227 9.66266 2.98518 10.0835C3.13256 10.2756 3.3397 10.437 3.66119 10.639C4.1338 10.936 4.43789 11.4419 4.43786 12C4.43783 12.5581 4.13375 13.0639 3.66118 13.3608C3.33965 13.5629 3.13248 13.7244 2.98508 13.9165C2.66217 14.3373 2.51966 14.8691 2.5889 15.395C2.64082 15.7894 2.87379 16.193 3.33973 17C3.80568 17.807 4.03865 18.2106 4.35426 18.4527C4.77508 18.7756 5.30694 18.9181 5.83284 18.8489C6.07289 18.8173 6.31632 18.7186 6.65204 18.5412C7.14547 18.2804 7.73556 18.27 8.2189 18.549C8.70224 18.8281 8.98826 19.3443 9.00911 19.9021C9.02331 20.2815 9.05957 20.5417 9.15223 20.7654C9.35522 21.2554 9.74457 21.6448 10.2346 21.8478C10.6022 22 11.0681 22 12 22C12.9319 22 13.3978 22 13.7654 21.8478C14.2554 21.6448 14.6448 21.2554 14.8477 20.7654C14.9404 20.5417 14.9767 20.2815 14.9909 19.902C15.0117 19.3443 15.2977 18.8281 15.781 18.549C16.2643 18.2699 16.8544 18.2804 17.3479 18.5412C17.6836 18.7186 17.927 18.8172 18.167 18.8488C18.6929 18.9181 19.2248 18.7756 19.6456 18.4527C19.9612 18.2105 20.1942 17.807 20.6601 16.9999C21.1261 16.1929 21.3591 15.7894 21.411 15.395C21.4802 14.8691 21.3377 14.3372 21.0148 13.9164C20.8674 13.7243 20.6602 13.5628 20.3387 13.3608C19.8662 13.0639 19.5621 12.558 19.5621 11.9999C19.5621 11.4418 19.8662 10.9361 20.3387 10.6392C20.6603 10.4371 20.8675 10.2757 21.0149 10.0835C21.3378 9.66273 21.4803 9.13087 21.4111 8.60497C21.3592 8.21055 21.1262 7.80703 20.6602 7C20.1943 6.19297 19.9613 5.78945 19.6457 5.54727C19.2249 5.22436 18.693 5.08185 18.1671 5.15109C17.9271 5.18269 17.6837 5.28136 17.3479 5.4588C16.8545 5.71959 16.2644 5.73002 15.7811 5.45096C15.2977 5.17191 15.0117 4.65566 14.9909 4.09794C14.9767 3.71848 14.9404 3.45833 14.8477 3.23463C14.6448 2.74458 14.2554 2.35523 13.7654 2.15224Z" stroke="currentColor" stroke-width="1.5"></path>
                </svg>
            </button>
        </div>

        <!-- Profile Dropdown -->
        <div class="relative">
            <!-- Profile Button -->
            <button
                id="profileToggle"
                onclick="toggleProfile()"
                class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full text-white font-bold focus:outline-none overflow-hidden flex items-center justify-center hover:shadow-lg transition-all duration-200"
                title="User Menu"
            >
                @if(Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar }}" alt="Profile" class="w-full h-full object-cover rounded-full" />
                @elseif(Auth::user()->profile_photo_path)
                    <img src="{{ Storage::url(Auth::user()->profile_photo_path) }}" alt="Profile" class="w-full h-full object-cover rounded-full" />
                @else
                    @php
                        $name = Auth::user()->name;
                        $words = explode(' ', $name);
                        $initials = count($words) > 1 ? $words[0][0] . $words[1][0] : $words[0][0];
                    @endphp
                    {{ strtoupper($initials) }}
                @endif
            </button>

            <!-- Dropdown Menu -->
            <div
                id="profileDropdown"
                class="absolute right-0 mt-2 z-50 w-56 bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 hidden"
            >
                <div class="px-4 py-3">
                    <span class="block text-sm text-gray-900 dark:text-white font-medium">{{ Auth::user()->name }}</span>
                    <span class="block text-sm text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</span>
                </div>
                <ul class="py-2">
                    <li>
                        <a href="{{ route('profile.show') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 transition-colors duration-200">
                            <i class="fas fa-user mr-3"></i>
                            Profile Settings
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 transition-colors duration-200">
                            <i class="fas fa-cog mr-3"></i>
                            Account Settings
                        </a>
                    </li>
                    <li class="border-t border-gray-100 dark:border-gray-700">
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 dark:text-red-400 transition-colors duration-200">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>

<script>
// Global functions for navigation functionality
window.navigationFunctions = {
    // Toggle Dark Mode
    toggleDarkMode: function() {
        const html = document.documentElement;
        const isDark = html.classList.toggle('dark');
        localStorage.setItem('darkMode', isDark);
        
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        
        if (isDark) {
            sunIcon.classList.remove('hidden');
            sunIcon.classList.add('block');
            moonIcon.classList.remove('block');
            moonIcon.classList.add('hidden');
        } else {
            sunIcon.classList.remove('block');
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
            moonIcon.classList.add('block');
        }
    },

    // Toggle Notifications Dropdown
    toggleNotifications: function() {
        const dropdown = document.getElementById('notificationsDropdown');
        const profileDropdown = document.getElementById('profileDropdown');
        
        // Close profile dropdown if open
        profileDropdown?.classList.add('hidden');
        
        dropdown?.classList.toggle('hidden');
        
        // Load notifications when opened
        if (dropdown && !dropdown.classList.contains('hidden')) {
            this.loadNotifications();
        }
    },

    // Toggle Profile Dropdown
    toggleProfile: function() {
        const dropdown = document.getElementById('profileDropdown');
        const notificationsDropdown = document.getElementById('notificationsDropdown');
        
        // Close notifications dropdown if open
        notificationsDropdown?.classList.add('hidden');
        
        dropdown?.classList.toggle('hidden');
    },

    // Load Notifications
    loadNotifications: function() {
        const list = document.getElementById('notificationsList');
        if (!list) return;
        
        // Show loading state
        list.innerHTML = `
            <div class="flex flex-col items-center justify-center py-6">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900 dark:border-white"></div>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Loading notifications...</p>
            </div>
        `;
        
        // Simulate API call - replace with actual implementation
        setTimeout(() => {
            list.innerHTML = `
                <div class="flex flex-col items-center justify-center py-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No notifications</p>
                </div>
            `;
        }, 1000);
    },

    // Mark All Notifications as Read
    markAllAsRead: function() {
        // Implementation for marking all notifications as read
        console.log('Mark all as read');
        // Add your API call here
    },

    // Show Toast Message
    showToast: function(message, type = 'success') {
        const toast = document.getElementById('successToast');
        const messageEl = document.getElementById('toastMessage');
        
        if (!toast || !messageEl) return;
        
        messageEl.textContent = message;
        
        // Update colors based on type
        const toastDiv = toast.querySelector('div');
        toastDiv.className = type === 'success' 
            ? 'bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg'
            : 'bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg';
        
        toast.classList.remove('hidden');
        
        setTimeout(() => {
            toast.classList.add('hidden');
        }, 3000);
    },

    // Initialize dark mode on page load
    initializeDarkMode: function() {
        const isDark = document.documentElement.classList.contains('dark');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        
        if (!sunIcon || !moonIcon) return;
        
        if (isDark) {
            sunIcon.classList.remove('hidden');
            sunIcon.classList.add('block');
            moonIcon.classList.remove('block');
            moonIcon.classList.add('hidden');
        } else {
            sunIcon.classList.remove('block');
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
            moonIcon.classList.add('block');
        }
    }
};

// Make functions globally available
window.toggleDarkMode = () => window.navigationFunctions.toggleDarkMode();
window.toggleNotifications = () => window.navigationFunctions.toggleNotifications();
window.toggleProfile = () => window.navigationFunctions.toggleProfile();
window.loadNotifications = () => window.navigationFunctions.loadNotifications();
window.markAllAsRead = () => window.navigationFunctions.markAllAsRead();
window.showToast = (message, type) => window.navigationFunctions.showToast(message, type);

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.navigationFunctions.initializeDarkMode();
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        const profileToggle = document.getElementById('profileToggle');
        const profileDropdown = document.getElementById('profileDropdown');
        const notificationsToggle = document.getElementById('notificationsToggle');
        const notificationsDropdown = document.getElementById('notificationsDropdown');
        
        // Close profile dropdown if clicking outside
        if (profileToggle && profileDropdown && 
            !profileToggle.contains(e.target) && !profileDropdown.contains(e.target)) {
            profileDropdown.classList.add('hidden');
        }
        
        // Close notifications dropdown if clicking outside
        if (notificationsToggle && notificationsDropdown && 
            !notificationsToggle.contains(e.target) && !notificationsDropdown.contains(e.target)) {
            notificationsDropdown.classList.add('hidden');
        }
    });
    
    // Close dropdowns with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('profileDropdown')?.classList.add('hidden');
            document.getElementById('notificationsDropdown')?.classList.add('hidden');
        }
    });
});
</script>