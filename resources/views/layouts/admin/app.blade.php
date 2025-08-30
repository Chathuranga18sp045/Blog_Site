<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.includes.headerlinks')
    <link rel="icon" type="image/png" href="{{ asset('image/logo1.png') }}">
    <title>SuperAdmin Dashboard</title>

    <style>
      /* CHANGE: sidebar width variable used by both sidebar + content */
      :root { --sidebar-w: 18rem; } /* matches w-72 when open */

      /* CHANGE: main wrapper that reserves space for the fixed sidebar */
      .with-sidebar {
        padding-left: var(--sidebar-w);
        transition: padding-left .5s ease;
      }

      /* Optional: prevent layout shift when vertical scrollbar appears */
      .content-scroll {
        scrollbar-gutter: stable both-edges;
        overscroll-behavior: contain;
      }

      /* Optional: on small screens use off-canvas (no hard padding) */
      @media (max-width: 1024px) { /* lg breakpoint */
        .with-sidebar { padding-left: 0; }
      }
    </style>

    <!-- CHANGE: set the CSS var BEFORE first paint to avoid flicker -->
    <script>
      (function () {
        const key = 'sidebarCollapsed';
        const collapsed = localStorage.getItem(key) === 'true';
        const OPEN_W = '18rem';
        const COLLAPSED_W = '5rem';
        document.documentElement.style.setProperty('--sidebar-w', collapsed ? COLLAPSED_W : OPEN_W);
      })();
    </script>
</head>

<body class="h-screen overflow-hidden bg-white"> {{-- lock page scroll --}}
  <!-- TIP: the outer flex row is fine; the sidebar is fixed so it won't consume width.
       The .with-sidebar class on the main column reserves the visual space. -->
  <div class="flex h-full">
    @include('admin.includes.sidebar') <!-- Fixed sidebar (uses same CSS var/SIDEBAR_KEY) -->

    <!-- CHANGE: add with-sidebar so this column never sits under the sidebar -->
    <div class="with-sidebar flex flex-col flex-1 min-w-0 min-h-0 bg-white main-content">
      <!-- Header (Nav) stays fixed height, never scrolls -->
      <header class="flex-none">
        @include('admin.includes.nav')
      </header>

      <!-- Scrollable content area ONLY -->
      <main class="content-scroll flex-1 min-h-0 min-w-0 overflow-y-scroll overflow-x-hidden">
        <div class="px-5 py-5 h-full bg-white dark:bg-gray-800 rounded-tr-lg">
          @yield('content')
        </div>
      </main>

      <!-- Footer stays fixed under the scroll area -->
      <footer class="flex-none">
        @include('admin.includes.footer')
      </footer>
    </div>
  </div>

  @include('admin.includes.footerlinks')
</body>
</html>
