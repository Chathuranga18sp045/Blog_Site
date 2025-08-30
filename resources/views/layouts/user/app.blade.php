<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.includes.headerlinks') 
    <link rel="icon" type="image/png" href="{{ asset('image/logo1.png') }}">

    <title>SuperAdmin Dashboard</title>
</head>
<body class="flex h-screen bg-gray-100">
    @include('admin.includes.sidebar') <!-- Sidebar -->
    <div class="flex flex-col flex-grow bg-gray-100 main-content">
        @include('admin.includes.nav') <!-- Header -->
        <div class="px-5 flex-grow overflow-x-auto bg-white dark:bg-gray-800" style="border-top-right-radius: 10px; margin-top: -42px;">
            @yield('content') <!-- User-specific content will go here -->
        </div>
        @include('admin.includes.footer') <!-- Footer -->
    </div>
    @include('admin.includes.footerlinks') <!-- Footer Scripts -->
</body>
</html>
