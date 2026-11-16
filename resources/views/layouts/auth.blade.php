<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Masuk · {{ $store['nama_toko'] }}</title>
    @unless ($branding['custom'])
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @endunless
    <link rel="icon" href="{{ $branding['favicon'] }}" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ $branding['apple'] }}">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/base.css') }}?v={{ filemtime(public_path('assets/css/base.css')) }}" rel="stylesheet">
    <link href="{{ asset('assets/css/shop.css') }}?v={{ filemtime(public_path('assets/css/shop.css')) }}" rel="stylesheet">
</head>

<body class="shop">
    <main class="auth-shell">
        @yield('content')
    </main>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
