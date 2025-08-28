<!DOCTYPE html>
<html lang="en">
<head>
   @include('web.includes.headerlinks')
</head>
<body class="bg-gray-50 " >
    @include('web.includes.nav')

        @yield('content')


    @include('web.includes.footer')

    @include('web.includes.footerNav')

    @include('web.includes.footerlinks')
    @stack('scripts')
</body>
</html>