<html>

@include ('parts.header')


<body>
    <div class="main-content">
        @include ('parts.head-cap')

        @yield('content')

        @include ('parts.footer')
    </div>
</body>

</html>
