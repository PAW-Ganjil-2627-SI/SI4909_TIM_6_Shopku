<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ShopKu')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/ecommerce.css') }}">
    @stack('head')
</head>

<body>

    {{-- HEADER BERDASARKAN HALAMAN --}}
    @if(request()->routeIs('admin.dashboard', 'admin.products.*', 'voucher.*'))
        @include('admin.partials.header')
    @else
        @include('partials.header')
    @endif

    <main>
        @yield('content')
    </main>

    {{-- FOOTER SHOPKU --}}
    @if(!request()->routeIs('admin.dashboard', 'admin.products.*', 'voucher.*'))

        <footer class="shopku-footer">

            <div class="footer-container">

                <div class="footer-columns">

                    <div class="footer-column">
                        <h3>ShopKu</h3>
                        <a href="#">About Us</a>
                    </div>

                    <div class="footer-column">
                        <h3>Find out more</h3>
                        <a href="#">How does it work?</a>
                    </div>

                </div>

                <div class="footer-bottom">
                    <a href="#">Privacy Center</a>
                </div>

            </div>

        </footer>

    @endif

    @yield('scripts')

</body>

</html>