<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.includes.headerlinks') <!-- Admin Header Links -->
    <link rel="icon" type="image/png" href="{{ asset('image/logo1.png') }}">
    <title>SuperAdmin Dashboard</title>

    <style>
      /* Prevent layout shift when vertical scrollbar appears */
      .content-scroll {
        scrollbar-gutter: stable both-edges;
        overscroll-behavior: contain;
      }
    </style>
</head>

<body class="h-screen overflow-hidden bg-white"> {{-- lock page scroll --}}
  <div class="flex h-full">
    @include('admin.includes.sidebar') <!-- Sidebar -->

    <!-- Main column -->
    <div class="flex flex-col flex-1 min-w-0 min-h-0 bg-white main-content">
      <!-- Header (Nav) stays fixed height, never scrolls -->
      <header class="flex-none"> 
        @include('admin.includes.nav') <!-- Header -->
      </header>

      <!-- Scrollable content area ONLY -->
      <main class="content-scroll flex-1 min-h-0 min-w-0 overflow-y-scroll overflow-x-hidden">
        <div class="px-5 py-5 h-full bg-white dark:bg-gray-800 rounded-tr-lg">
          @yield('content') <!-- Admin-specific content will go here -->
        </div>
      </main>

      <!-- Footer stays fixed under the scroll area -->
      <footer class="flex-none">
        @include('admin.includes.footer') <!-- Footer -->
      </footer>
    </div>
  </div>

  @include('admin.includes.footerlinks') <!-- Footer Scripts -->
</body>
</html>
