<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') · {{ $store['nama_toko'] }}</title>
    <meta name="description" content="@yield('description', $store['nama_toko'] . ': katalog produk makanan, minuman, fashion, kecantikan, dan perlengkapan rumah tangga pilihan.')">
    <meta name="robots" content="@yield('robots', 'index,follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="theme-color" content="#12823f">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $store['nama_toko'] }}">
    <meta property="og:title" content="@yield('title', 'Beranda') · {{ $store['nama_toko'] }}">
    <meta property="og:description" content="@yield('description', 'Katalog produk pilihan ' . $store['nama_toko'] . '.')">
    <meta property="og:image" content="@yield('og_image', $branding['logo'])">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Beranda') · {{ $store['nama_toko'] }}">
    <meta name="twitter:description" content="@yield('description', 'Katalog produk pilihan ' . $store['nama_toko'] . '.')">
    <meta name="twitter:image" content="@yield('og_image', $branding['logo'])">
    @unless ($branding['custom'])
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @endunless
    <link rel="icon" href="{{ $branding['favicon'] }}" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ $branding['apple'] }}">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/base.css') }}?v={{ filemtime(public_path('assets/css/base.css')) }}" rel="stylesheet">
    <link href="{{ asset('assets/css/shop.css') }}?v={{ filemtime(public_path('assets/css/shop.css')) }}" rel="stylesheet">
    @stack('head')
</head>

<body class="shop">
    <a href="#konten" class="shop-skip">Lewati ke konten</a>

    <header class="shop-nav">
        <div class="shop-nav__top">
            <a href="{{ route('shop.home') }}" class="shop-brand">
                <img src="{{ $branding['logo'] }}" alt="">
                {{ $store['nama_toko'] }}
            </a>

            <nav class="shop-subnav" aria-label="Menu utama">
                <a href="{{ route('shop.home') }}" class="shop-subnav__item {{ request()->routeIs('shop.home') ? 'is-active' : '' }}" @if (request()->routeIs('shop.home')) aria-current="page" @endif><i class="bi bi-house-door-fill"></i>Beranda</a>
                <a href="{{ route('shop.products.index') }}" class="shop-subnav__item {{ request()->routeIs('shop.products.*') ? 'is-active' : '' }}" @if (request()->routeIs('shop.products.*')) aria-current="page" @endif><i class="bi bi-grid-fill"></i>Produk</a>
                <a href="{{ route('shop.reviews.index') }}" class="shop-subnav__item {{ request()->routeIs('shop.reviews.index') ? 'is-active' : '' }}" @if (request()->routeIs('shop.reviews.index')) aria-current="page" @endif><i class="bi bi-star-fill"></i>Ulasan</a>
                <a href="{{ route('shop.contact') }}" class="shop-subnav__item {{ request()->routeIs('shop.contact') ? 'is-active' : '' }}" @if (request()->routeIs('shop.contact')) aria-current="page" @endif><i class="bi bi-telephone-fill"></i>Kontak</a>
            </nav>

            <form class="shop-search" action="{{ route('shop.products.index') }}" method="GET" role="search">
                <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk di {{ $store['nama_toko'] }}" aria-label="Cari produk">
                <button type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
            </form>

            <div class="shop-account">
                @guest
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary btn-icon-text">
                    <i class="bi bi-box-arrow-in-right"></i>Masuk
                </a>
                @endguest
                @auth
                @hasanyrole('Admin|Super Admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary btn-icon-text">
                    <i class="bi bi-speedometer2"></i>Admin
                </a>
                @endhasanyrole
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary btn-icon-text">
                        <i class="bi bi-box-arrow-right"></i>Keluar
                    </button>
                </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="shop-main" id="konten">
        <x-alerts />
        @yield('content')
    </main>

    <footer class="shop-foot">
        <p class="shop-foot__text">
            @if ($store['teks_footer'])
            {{ $store['teks_footer'] }}
            @else
            &copy; {{ date('Y') }} {{ $store['nama_toko'] }}. Hak cipta dilindungi.
            @endif
        </p>
    </footer>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/base.js') }}?v={{ filemtime(public_path('assets/js/base.js')) }}"></script>
    <script src="{{ asset('assets/js/fit.js') }}?v={{ filemtime(public_path('assets/js/fit.js')) }}"></script>
</body>

</html>
