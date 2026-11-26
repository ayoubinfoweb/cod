@include('client.partials.header')

<body>
    @include('client.partials.nav')

    <main>
        @yield('content')
    </main>

    @include('client.partials.footer')
</body>

</html>
