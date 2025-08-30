<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('image/logo1.png') }}">

   @include('web.includes.headerlinks')
</head>
<body class="bg-gray-50 dark:bg-gray-900" >
    @include('web.includes.nav')

    <main>
        @yield('content')
    </main>

    @include('web.includes.footer')

    @include('web.includes.footerNav')

    @include('web.includes.footerlinks')
    @stack('scripts')
</body>
</html>