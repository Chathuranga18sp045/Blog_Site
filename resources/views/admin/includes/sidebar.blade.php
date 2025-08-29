<!-- =========================
     ADMIN SIDEBAR (FIXED + COLLAPSIBLE)
     ========================= -->
<div class="relative">
  <!-- CHANGE: Floating Toggle uses CSS var for perfect positioning -->
  <button
    id="sidebarExternalToggle"
    class="fixed top-6 z-50 w-10 h-10 rounded-full 
           bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm
           text-gray-700 dark:text-gray-200 flex items-center justify-center 
           shadow-lg border border-gray-200/50 dark:border-gray-700/50
           hover:scale-110 hover:rotate-180 hover:shadow-xl 
           transition-all duration-300 ease-out group"
    onclick="toggleSidebar()"
    title="Toggle sidebar"
    style="left: calc(var(--sidebar-w, 18rem) - 2.5rem);"
  >
    <i class="fa-solid fa-bars text-sm group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors"></i>
  </button>

  <!-- Sidebar -->
  <aside
    id="sidebar"
    class="fixed top-0 left-0 h-screen shrink-0 
           bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl
           border-r border-gray-200/60 dark:border-gray-800/60
           text-gray-800 dark:text-gray-100 flex flex-col 
           transition-[width] duration-500 ease-out overflow-hidden
           shadow-2xl shadow-gray-900/10 dark:shadow-black/20"
    style="width: var(--sidebar-w, 18rem);"
  >
    <!-- Brand / Header -->
    <div class="relative p-4 flex items-center gap-3 
                border-b border-gray-200/60 dark:border-gray-800/60
                bg-gradient-to-r from-gray-50/50 to-white/50 
                dark:from-gray-800/50 dark:to-gray-900/50 min-h-[80px]">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0 group w-full">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gray-600 via-gray-700 to-gray-800
                   flex items-center justify-center text-white font-bold text-lg
                   shadow-lg group-hover:shadow-xl group-hover:scale-105 
                   transition-all duration-300 ring-2 ring-gray-300/20 shrink-0">
          <img src="{{ asset('image/logo2.png') }}" alt="Logo" class="w-8 h-8 rounded-xl object-contain">
        </div>
        <div class="logo-text overflow-hidden">
          <div class="font-bold text-lg leading-5 truncate 
                     bg-gradient-to-r from-gray-800 to-gray-600 dark:from-gray-200 dark:to-gray-400 
                     bg-clip-text text-transparent">
            Admin Console
          </div>
          <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">
            Management Panel
          </div>
        </div>
      </a>
    </div>

    <!-- Nav -->
    <nav id="sidebarNav" class="flex-1 py-6 px-4 space-y-8 overflow-y-auto overflow-x-hidden
                               scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600 
                               scrollbar-track-transparent">
      <!-- Section: Menu -->
      <div>
        <div class="section-label uppercase text-[11px] font-semibold tracking-widest px-3 mb-4 
                   text-gray-500 dark:text-gray-400 relative overflow-hidden whitespace-nowrap">
          Menu
          <div class="absolute -bottom-1 left-0 w-8 h-0.5 bg-gradient-to-r from-gray-400 to-transparent rounded-full"></div>
        </div>

        <ul class="space-y-2">
          <!-- Dashboard -->
          <li>
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} 
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]"
               title="Dashboard">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-house text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">Dashboard</span>

              <!-- Tooltip (visible in collapsed) -->
              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                Dashboard
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>

          <!-- Blog Posts -->
          <li>
            <a href="{{ route('admin.posts.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]"
               title="Blog Posts">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-blog text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">Blog Posts</span>

              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                Blog Posts
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>

          <!-- Categories -->
          <li>
            <a href="{{ route('admin.categories.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]"
               title="Categories">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-tags text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">Categories</span>

              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                Categories
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>

          <!-- Tags -->
          <li>
            <a href="{{ route('admin.tags.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]"
               title="Tags">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-hashtag text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">Tags</span>

              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                Tags
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>

          <!-- Comments -->
          <li>
            <a href="{{ route('admin.comments.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]"
               title="Comments">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-comments text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">Comments</span>

              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                Comments
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>
        </ul>
      </div>

      <!-- Section: User Management -->
      <div>
        <div class="section-label uppercase text-[11px] font-semibold tracking-widest px-3 mb-4 
                   text-gray-500 dark:text-gray-400 relative overflow-hidden whitespace-nowrap">
          User Management
          <div class="absolute -bottom-1 left-0 w-12 h-0.5 bg-gradient-to-r from-gray-400 to-transparent rounded-full"></div>
        </div>
        <ul class="space-y-2">
          @role('admin')
          <!-- Users -->
          <li>
            <a href="{{ route('all.users') }}"
               class="sidebar-link {{ request()->routeIs('all.users') || request()->routeIs('users.*') || request()->routeIs('user.*') ? 'active' : '' }}
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]"
               title="Users">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-users text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">Users</span>

              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                Users
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>

          <!-- Roles & Permissions -->
          <li>
            <a href="{{ route('all.role') }}"
               class="sidebar-link {{ request()->routeIs('all.role') || request()->routeIs('store.role') || request()->routeIs('update.role') || request()->routeIs('delete.role') || request()->routeIs('setPermission') ? 'active' : '' }}
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]"
               title="Roles & Permissions">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-shield-halved text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">Roles & Permissions</span>

              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                Roles & Permissions
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>
          @endrole
        </ul>
      </div>

      <!-- Section: Settings -->
      <div>
        <div class="section-label uppercase text-[11px] font-semibold tracking-widest px-3 mb-4 
                   text-gray-500 dark:text-gray-400 relative overflow-hidden whitespace-nowrap">
          Settings
          <div class="absolute -bottom-1 left-0 w-8 h-0.5 bg-gradient-to-r from-gray-400 to-transparent rounded-full"></div>
        </div>
        <ul class="space-y-2">
          <!-- Site Settings -->
          <li>
            <a href="#"
               class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]"
               title="Site Settings">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-gear text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">Site Settings</span>

              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                Site Settings
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>

          <!-- View Website -->
          <li>
            <a href="{{ route('home') }}" class="sidebar-link
                      group relative flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-medium
                      transition-all duration-300 ease-out overflow-hidden
                      hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50
                      dark:hover:from-gray-800 dark:hover:to-gray-700/50
                      hover:shadow-md hover:transform hover:translate-x-1 hover:scale-[1.02]" 
               target="_blank" title="Open website">
              <span class="icon-wrap relative w-10 h-10 rounded-xl 
                          bg-gray-100 dark:bg-gray-800 
                          flex items-center justify-center shrink-0 
                          ring-1 ring-gray-200/50 dark:ring-gray-700/50
                          group-hover:bg-gradient-to-br group-hover:from-gray-200 group-hover:to-gray-100
                          dark:group-hover:from-gray-700 dark:group-hover:to-gray-800
                          group-hover:shadow-lg group-hover:scale-110 group-hover:rotate-3
                          transition-all duration-300">
                <i class="fa-solid fa-arrow-up-right-from-square text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-gray-100"></i>
              </span>
              <span class="sidebar-text flex-1 transition-all duration-300 overflow-hidden whitespace-nowrap">View Website</span>

              <span class="tooltip absolute left-full ml-3 top-1/2 -translate-y-1/2
                          px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-sm rounded-lg
                          opacity-0 invisible group-hover:opacity-100 group-hover:visible
                          transition-all duration-300 whitespace-nowrap z-50 pointer-events-none
                          shadow-xl border border-gray-700">
                View Website
                <div class="absolute right-full top-1/2 -translate-y-1/2 
                           border-4 border-transparent border-r-gray-900 dark:border-r-gray-800"></div>
              </span>
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Footer mini info -->
    <div class="mt-auto p-4 border-t border-gray-200/60 dark:border-gray-800/60">
      <div class="sidebar-text text-[11px] text-gray-500 dark:text-gray-400 overflow-hidden whitespace-nowrap">
        © {{ date('Y') }} Fling Fish
      </div>
    </div>
  </aside>
</div>

<!-- ===============
     STYLES
     =============== -->
<style>
  /* CHANGE: Sidebar width variable (open by default) */
  :root { --sidebar-w: 18rem; } /* w-72 */

  /* CHANGE: Content wrapper that accounts for sidebar width */
  .with-sidebar {
    padding-left: var(--sidebar-w);
    transition: padding-left .5s ease;
  }

  /* Collapsed state - FIXED */
  .sidebar-collapsed { 
    width: 5rem !important; 
  }
  
  /* Hide text elements when collapsed */
  .sidebar-collapsed .logo-text,
  .sidebar-collapsed .sidebar-text,
  .sidebar-collapsed .section-label {
    opacity: 0;
    visibility: hidden;
    width: 0;
    transform: translateX(-20px);
    transition: all 0.3s ease;
  }
  
  /* Center content when collapsed */
  .sidebar-collapsed .sidebar-link { 
    justify-content: center;
    padding-left: 0.75rem;
    padding-right: 0.75rem;
  }
  
  /* Keep icons centered and properly sized */
  .sidebar-collapsed .icon-wrap { 
    margin-left: 0;
    margin-right: 0;
  }
  
  /* Center header content */
  .sidebar-collapsed .min-h-\\[80px\\] a {
    justify-content: center;
  }
  
  /* Hide footer text */
  .sidebar-collapsed .mt-auto .sidebar-text {
    opacity: 0;
    visibility: hidden;
  }
  
  /* Show tooltips on collapsed state */
  .sidebar-collapsed .tooltip { 
    display: block; 
  }

  /* Ensure no horizontal scrollbar */
  .sidebar-collapsed nav {
    overflow-x: hidden;
  }

  /* Active State Styles (kept from your design) */
  .sidebar-link.active {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
    color: #374151;
    border: 1px solid rgba(148, 163, 184, 0.3);
    box-shadow: 0 8px 25px rgba(148, 163, 184, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.6);
    transform: translateX(2px);
  }
  .dark .sidebar-link.active {
    background: linear-gradient(135deg, #1f2937 0%, #374151 50%, #4b5563 100%);
    color: #f9fafb;
    border: 1px solid rgba(75, 85, 99, 0.5);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  }
  .sidebar-link.active .icon-wrap {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(75, 85, 99, 0.4), inset 0 1px 2px rgba(255, 255, 255, 0.2);
    transform: scale(1.05);
  }

  .sidebar-link.active .icon-wrap i {
    color: #fff !important;
  }
  .sidebar-link.active::before {
    content: '';
    position: absolute;
    left: -1px;
    top: 50%;
    transform: translateY(-50%);
    height: 60%;
    width: 4px;
    background: linear-gradient(180deg, #4b5563, #6b7280, #4b5563);
    border-radius: 0 4px 4px 0;
    box-shadow: 0 0 12px rgba(75, 85, 99, 0.6);
  }

  /* Base link look & shimmer */
  .sidebar-link::after {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease; pointer-events: none;
  }
  .sidebar-link:hover::after { left: 100%; }

  /* Smooth scrollbar */
  .scrollbar-thin::-webkit-scrollbar { width: 6px; }
  .scrollbar-thumb-gray-300::-webkit-scrollbar-thumb { background-color: #d1d5db; border-radius: 3px; }
  .dark .scrollbar-thumb-gray-600::-webkit-scrollbar-thumb { background-color: #4b5563; }
  .scrollbar-track-transparent::-webkit-scrollbar-track { background: transparent; }

  /* Prevent horizontal scrolling in collapsed state */
  .sidebar-collapsed {
    overflow-x: hidden !important;
  }
  
  .sidebar-collapsed * {
    overflow-x: hidden;
  }
</style>

<!-- ===============
     SCRIPT
     =============== -->
<script>
  /* CHANGE: Persisted collapse + CSS var for width */
  const SIDEBAR_KEY = 'sidebarCollapsed';
  const OPEN_W = '18rem';      // w-72
  const COLLAPSED_W = '5rem';  // ~ w-20

  function setSidebarWidthVar(value) {
    document.documentElement.style.setProperty('--sidebar-w', value);
  }

  function applySidebarState(collapsed) {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarExternalToggle');
    if (!sidebar || !toggleBtn) return;

    if (collapsed) {
      sidebar.classList.add('sidebar-collapsed');
      setSidebarWidthVar(COLLAPSED_W);
    } else {
      sidebar.classList.remove('sidebar-collapsed');
      setSidebarWidthVar(OPEN_W);
    }

    // Keep button hugging the sidebar edge in both states
    toggleBtn.style.left = `calc(var(--sidebar-w) - 2.5rem)`;
  }

  function toggleSidebar() {
    const current = localStorage.getItem(SIDEBAR_KEY) === 'true';
    const next = !current;
    localStorage.setItem(SIDEBAR_KEY, String(next));
    applySidebarState(next);
  }

  (function initSidebar() {
    const collapsed = localStorage.getItem(SIDEBAR_KEY) === 'true';
    setSidebarWidthVar(collapsed ? COLLAPSED_W : OPEN_W);  // set before first paint
    applySidebarState(collapsed);
  })();
</script>