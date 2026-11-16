@extends('layouts.shop')
@section('title', 'Beranda')

@push('head')
@php
$organization = array_filter([
    '@type' => 'Organization',
    'name' => $store['nama_toko'],
    'url' => route('shop.home'),
    'logo' => $branding['logo'],
    'description' => $store['tagline'],
    'email' => $store['email'],
    'telephone' => $store['whatsapp'] ? '+' . $store['whatsapp'] : null,
    'sameAs' => array_values(array_filter([$store['instagram'], $store['tokopedia'], $store['shopee']])) ?: null,
]);
$structured = [
    '@context' => 'https://schema.org',
    '@graph' => [
        $organization,
        [
            '@type' => 'WebSite',
            'name' => $store['nama_toko'],
            'url' => route('shop.home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('shop.products.index') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($structured, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
@php
$icons = [
    'Makanan' => 'bi-egg-fried',
    'Minuman' => 'bi-cup-straw',
    'Fashion' => 'bi-handbag',
    'Kecantikan' => 'bi-flower1',
    'Rumah Tangga' => 'bi-house-heart',
];
@endphp
<div class="grid fit fit-rows-aa1">
    <div class="card mb-0 span-12 shop-hero">
        <div class="card-body p-3 p-lg-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <p class="small fw-bold text-uppercase mb-1 opacity-75"><i class="bi bi-shop"></i> {{ $store['nama_toko'] }}@if ($store['tagline']) — {{ $store['tagline'] }}@endif</p>
                <h1 class="h3 mb-2">Selamat datang di destinasi belanja impian Anda!</h1>
                <ul class="hero-points">
                    <li><i class="bi bi-gem"></i>Pilihan Penuh Inspirasi</li>
                    <li><i class="bi bi-heart-fill"></i>Dibuat untuk Anda</li>
                    <li><i class="bi bi-lightning-charge-fill"></i>Belanja Lebih Praktis</li>
                </ul>
            </div>
            <a href="{{ route('shop.products.index') }}" class="btn btn-light btn-lg btn-icon-text">
                Mulai Belanja
                <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <div class="card mb-0 span-12">
        <div class="card-body py-2 px-3">
            <div class="category-tiles">
                @foreach ($categories as $category)
                <a href="{{ route('shop.products.index', ['kategori' => $category->id_kategori]) }}" class="category-tile">
                    <span class="category-tile__icon"><i class="bi {{ $icons[$category->kategori] ?? 'bi-tag' }}"></i></span>
                    <strong>{{ $category->kategori }}</strong>
                    <small>{{ $category->products_count }} produk</small>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card mb-0 cell span-12">
        <div class="card-header cell__head d-flex flex-wrap align-items-center justify-content-between gap-2 py-2">
            <h2 class="h5 mb-0"><i class="bi bi-box-seam title-icon"></i>Produk Terbaru</h2>
            <a href="{{ route('shop.products.index') }}" class="btn btn-link btn-icon-text p-0 fw-semibold">
                Lihat semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="card-body cell__body fit-body">
            @if ($products->count())
            <div class="product-grid" data-fit-grid data-media-ratio="0.75">
                @foreach ($products as $product)
                @include('shop.products._card', ['page' => 1])
                @endforeach
            </div>
            @else
            <p class="text-muted text-center py-4 mb-0">Belum ada produk untuk dijelajahi. Silakan kembali lagi nanti!</p>
            @endif
        </div>
    </div>
</div>
@endsection
