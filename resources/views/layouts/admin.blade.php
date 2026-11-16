<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · {{ $store['nama_toko'] }} Admin</title>
    @unless ($branding['custom'])
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @endunless
    <link rel="icon" href="{{ $branding['favicon'] }}" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ $branding['apple'] }}">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/base.css') }}?v={{ filemtime(public_path('assets/css/base.css')) }}" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}?v={{ filemtime(public_path('assets/css/admin.css')) }}" rel="stylesheet">
</head>

<body class="adm">
    <a href="#konten" class="adm-skip">Lewati ke konten</a>

    <aside class="adm-sidebar" id="adm-sidebar" aria-label="Navigasi admin">
        <a href="{{ route('admin.dashboard') }}" class="adm-brand">
            <img src="{{ $branding['logo'] }}" alt="" class="adm-brand__logo">
            <span>{{ $store['nama_toko'] }}<small>Admin</small></span>
        </a>

        <nav class="adm-nav">
            <div class="adm-nav__label">Ringkasan</div>
            <a href="{{ route('admin.dashboard') }}" class="adm-nav__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <i class="bi bi-grid-1x2-fill"></i>Dashboard
            </a>

            <div class="adm-nav__label">Katalog</div>
            <a href="{{ route('admin.products.index') }}" class="adm-nav__link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" @if (request()->routeIs('admin.products.*')) aria-current="page" @endif>
                <i class="bi bi-box-seam-fill"></i>Produk
            </a>
            <a href="{{ route('admin.categories.index') }}" class="adm-nav__link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif>
                <i class="bi bi-tags-fill"></i>Kategori
            </a>

            <div class="adm-nav__label">Pelanggan</div>
            <a href="{{ route('admin.feedback.index') }}" class="adm-nav__link {{ request()->routeIs('admin.feedback.index') ? 'is-active' : '' }}" @if (request()->routeIs('admin.feedback.index')) aria-current="page" @endif>
                <i class="bi bi-chat-dots-fill"></i>Feedback Masuk
            </a>

            <div class="adm-nav__label">Toko</div>
            <a href="{{ route('admin.settings.edit') }}" class="adm-nav__link {{ request()->routeIs('settings.*') ? 'is-active' : '' }}" @if (request()->routeIs('settings.*')) aria-current="page" @endif>
                <i class="bi bi-gear-fill"></i>Pengaturan Toko
            </a>
        </nav>

        <div class="adm-sidebar__foot">
            <a href="{{ route('shop.home') }}" class="adm-nav__link mb-0" target="_blank" rel="noopener">
                <i class="bi bi-box-arrow-up-right"></i>Lihat Situs
            </a>
        </div>
    </aside>

    <div class="adm-backdrop" id="adm-backdrop"></div>

    <div class="adm-main">
        <header class="adm-topbar">
            <button type="button" class="btn btn-outline-secondary btn-icon adm-topbar__toggle" data-sidebar-toggle aria-controls="adm-sidebar" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list fs-5"></i>
            </button>

            <p class="adm-crumb">Admin / <strong>@yield('title', 'Admin')</strong></p>

            <div class="dropdown ms-auto">
                <button type="button" class="adm-user" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="adm-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="adm-user__meta">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->getRoleNames()->first() ?? 'Belum ada peran' }}</small>
                    </span>
                    <i class="bi bi-chevron-down small text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('shop.home') }}" target="_blank" rel="noopener">
                            <i class="bi bi-box-arrow-up-right"></i>Lihat situs
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                <i class="bi bi-box-arrow-right"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="adm-content" id="konten">
            <x-alerts />
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/base.js') }}?v={{ filemtime(public_path('assets/js/base.js')) }}"></script>
    <script src="{{ asset('assets/js/fit.js') }}?v={{ filemtime(public_path('assets/js/fit.js')) }}"></script>
    <script src="{{ asset('assets/js/admin.js') }}?v={{ filemtime(public_path('assets/js/admin.js')) }}"></script>
</body>

</html>
