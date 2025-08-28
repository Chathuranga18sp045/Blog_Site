<div class="relative flex">
    <!-- External Toggle Button -->
    <button
        id="sidebarToggle"
        class="absolute top-[0px] left-[260px] z-20 w-8 h-8 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white flex items-center justify-center shadow transition-all duration-300"
        onclick="toggleSidebar()"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <!-- Sidebar -->
    <aside
        id="sidebar"
        class="w-64 h-full flex flex-col transition-all duration-300 shadow bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-white"
    >
        <!-- Left side (Logo/brand) -->
        <a href="{{ route('admin.dashboard') }}" class="flex items-center">
            <img src="{{ asset('image/logo.png') }}" alt="Logo" class="w-[100px] h-auto ml-2" />
        </a>
        <nav class="flex-1 space-y-2 overflow-y-auto text-sm p-4" id="sidebarNav">
            <!-- Section Label -->
            <div class="uppercase text-xs text-gray-500 dark:text-gray-400 mt-4 ml-2 sidebar-section-label">Menu</div>

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fa-solid fa-house"></i>
                </div>
                <span class="sidebar-text">Dashboard</span>
            </a>

            <!-- Blog Posts -->
            <a href="{{ route('admin.posts.index') }}"  
                class="sidebar-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fas fa-blog"></i>
                </div>
                <span class="sidebar-text">Blog Posts</span>
            </a>

            <!-- Categories -->
            <a href="{{ route('admin.categories.index') }}"  {{-- CHANGED: link to /admin/categories --}}
                class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fas fa-tags"></i>
                </div>
                <span class="sidebar-text">Categories</span>
            </a>

            <!-- Tags -->
            <a href="{{ route('admin.tags.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fa-solid fa-hashtag"></i>
                </div>
                <span class="sidebar-text">Tags</span>
            </a>

            <!-- Comments -->
            <a href="{{ route('admin.comments.index') }}" class="sidebar-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fas fa-comments"></i>
                </div>
                <span class="sidebar-text">Comments</span>
            </a>

            <!-- User Management Section -->
            <div class="uppercase text-xs text-gray-500 dark:text-gray-400 mt-4 ml-2 sidebar-section-label">User Management</div>

            <!-- Users - Only for Admins -->
            @role('admin')
            <a href="{{ route('all.users') }}" class="sidebar-link {{ request()->routeIs('all.users') || request()->routeIs('users.*') || request()->routeIs('user.*') ? 'active' : '' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fas fa-users"></i>
                </div>
                <span class="sidebar-text">Users</span>
            </a>
            @endrole

            <!-- Roles & Permissions - Only for Admins -->
            @role('admin')
            <a href="{{ route('all.role') }}" class="sidebar-link {{ request()->routeIs('all.role') || request()->routeIs('store.role') || request()->routeIs('update.role') || request()->routeIs('delete.role') || request()->routeIs('setPermission') ? 'active' : '' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <span class="sidebar-text">Roles & Permissions</span>
            </a>
            @endrole

            <!-- Settings Section -->
            <div class="uppercase text-xs text-gray-500 dark:text-gray-400 mt-4 ml-2 sidebar-section-label">Settings</div>

            <!-- Site Settings -->
            <a href="#" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fas fa-cog"></i>
                </div>
                <span class="sidebar-text">Site Settings</span>
            </a>

            <!-- Back to Website -->
            <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 mr-2">
                    <i class="fas fa-external-link-alt"></i>
                </div>
                <span class="sidebar-text">View Website</span>
            </a>

        </nav>
    </aside>
</div>

<script>
let isCollapsed = false;

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebarTexts = document.querySelectorAll('.sidebar-text');
    const sectionLabels = document.querySelectorAll('.sidebar-section-label');
    const sidebarNav = document.getElementById('sidebarNav');
    
    isCollapsed = !isCollapsed;
    
    if (isCollapsed) {
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-14');
        toggleBtn.classList.remove('left-[260px]');
        toggleBtn.classList.add('left-[60px]');
        sidebarNav.classList.remove('p-4');
        sidebarNav.classList.add('p-1');
        
        sidebarTexts.forEach(text => text.style.display = 'none');
        sectionLabels.forEach(label => label.style.display = 'none');
    } else {
        sidebar.classList.remove('w-14');
        sidebar.classList.add('w-64');
        toggleBtn.classList.remove('left-[60px]');
        toggleBtn.classList.add('left-[260px]');
        sidebarNav.classList.remove('p-1');
        sidebarNav.classList.add('p-4');
        
        sidebarTexts.forEach(text => text.style.display = 'inline');
        sectionLabels.forEach(label => label.style.display = 'block');
    }
}
</script>

<style>
.sidebar-link {
    @apply flex items-center p-2 rounded-full transition hover:bg-gray-300 dark:hover:bg-gray-800;
}

.sidebar-link.active {
    @apply bg-black text-white dark:bg-white dark:text-black;
}

#sidebar {
    transition: width 0.3s ease;
}

#sidebarToggle {
    transition: left 0.3s ease;
}
</style>