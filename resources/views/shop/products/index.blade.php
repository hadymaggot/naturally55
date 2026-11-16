@extends('layouts.shop')
@section('title', 'Produk')
@section('description', 'Jelajahi katalog produk ' . $store['nama_toko'] . ': makanan, minuman, fashion, kecantikan, dan perlengkapan rumah tangga.')

@section('robots', request()->hasAny(['q', 'kategori', 'tersedia', 'harga_min', 'harga_max', 'urut']) ? 'noindex,follow' : 'index,follow')
@section('canonical', request()->integer('page') > 1 ? route('shop.products.index', ['page' => request()->integer('page')]) : route('shop.products.index'))

@section('content')
@php
$chips = [];
if (request()->filled('q')) {
    $chips[] = ['label' => '"' . request('q') . '"', 'drop' => ['q']];
}
if (request()->filled('kategori')) {
    $chips[] = ['label' => $categories->firstWhere('id_kategori', (int) request('kategori'))?->kategori ?? 'Kategori', 'drop' => ['kategori']];
}
if (request()->boolean('tersedia')) {
    $chips[] = ['label' => 'Tersedia', 'drop' => ['tersedia']];
}
if (request()->filled('harga_min') || request()->filled('harga_max')) {
    $chips[] = [
        'label' => 'Rp ' . (request()->filled('harga_min') ? number_format((float) request('harga_min'), 0, ',', '.') : '0') . ' - ' . (request()->filled('harga_max') ? number_format((float) request('harga_max'), 0, ',', '.') : '∞'),
        'drop' => ['harga_min', 'harga_max'],
    ];
}
$resetUrl = route('shop.products.index', request()->only('urut', 'per_page'));
@endphp
<h1 class="visually-hidden">Katalog Produk {{ $store['nama_toko'] }}</h1>
<div class="grid fit fit-rows-1">
    <aside class="card mb-0 span-3 filters" aria-label="Filter produk">
        <form id="filter-form" method="GET" action="{{ route('shop.products.index') }}" class="filters__form">
            @if (request()->filled('q'))
            <input type="hidden" name="q" value="{{ request('q') }}">
            @endif
            @if (request()->filled('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            @if (request()->filled('urut'))
            <input type="hidden" name="urut" value="{{ request('urut') }}">
            @endif

            <div class="filters__head">
                <h2 class="h6 mb-0"><i class="bi bi-funnel title-icon"></i>Filter</h2>
                @if ($chips)
                <a href="{{ $resetUrl }}" class="small fw-semibold">Reset</a>
                @endif
            </div>

            <fieldset class="filters__group">
                <legend>Kategori</legend>
                <label class="filters__option">
                    <input type="radio" name="kategori" value="" @checked(! request()->filled('kategori')) data-autosubmit>
                    <span>Semua kategori</span><small>{{ $totalProduk }}</small>
                </label>
                @foreach ($categories as $category)
                <label class="filters__option">
                    <input type="radio" name="kategori" value="{{ $category->id_kategori }}" @checked((int) request('kategori') === $category->id_kategori) data-autosubmit>
                    <span>{{ $category->kategori }}</span><small>{{ $category->products_count }}</small>
                </label>
                @endforeach
            </fieldset>

            <fieldset class="filters__group">
                <legend>Ketersediaan</legend>
                <label class="filters__option">
                    <input type="checkbox" name="tersedia" value="1" @checked(request()->boolean('tersedia')) data-autosubmit>
                    <span>Hanya yang tersedia</span>
                </label>
            </fieldset>

            <fieldset class="filters__group">
                <legend>Harga (Rp)</legend>
                <div class="filters__price">
                    <input type="number" name="harga_min" min="0" step="1000" placeholder="Min" value="{{ request('harga_min') }}" class="form-control form-control-sm" aria-label="Harga minimum">
                    <span aria-hidden="true">-</span>
                    <input type="number" name="harga_max" min="0" step="1000" placeholder="Maks" value="{{ request('harga_max') }}" class="form-control form-control-sm" aria-label="Harga maksimum">
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm w-100 mt-2">Terapkan harga</button>
            </fieldset>

            <div class="filters__help">
                <span class="shop-benefit__icon"><i class="bi bi-headset"></i></span>
                <div>
                    <strong>Butuh bantuan memilih?</strong>
                    <p class="text-muted mb-2">Tanyakan stok, rekomendasi, dan pengiriman langsung ke penjual.</p>
                    @if ($nomorWhatsapp)
                    <a href="https://wa.me/{{ $nomorWhatsapp }}?text={{ rawurlencode('Halo, saya butuh bantuan memilih produk di ' . $store['nama_toko'] . '.') }}" class="btn btn-outline-success btn-sm btn-icon-text" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-whatsapp"></i>Chat WhatsApp
                    </a>
                    @else
                    <a href="{{ route('shop.contact') }}" class="btn btn-outline-primary btn-sm btn-icon-text"><i class="bi bi-telephone"></i>Hubungi Kami</a>
                    @endif
                </div>
            </div>
        </form>
    </aside>

    <section class="card mb-0 cell span-9" aria-label="Daftar produk">
        <div class="listing-bar cell__head">
            <div class="listing-bar__info">
                <span><strong>{{ $products->total() }}</strong> produk</span>
                @foreach ($chips as $chip)
                <a href="{{ route('shop.products.index', request()->except(array_merge($chip['drop'], ['page']))) }}" class="chip" title="Hapus filter">
                    {{ $chip['label'] }}<i class="bi bi-x-lg"></i>
                </a>
                @endforeach
            </div>
            <div class="sort-tabs" role="group" aria-label="Urutkan produk">
                <span class="text-muted me-1">Urutkan</span>
                @foreach ($sorts as $key => $label)
                <a href="{{ route('shop.products.index', array_merge(request()->except('page'), ['urut' => $key])) }}" class="sort-tabs__item {{ request('urut', 'terbaru') === $key ? 'is-active' : '' }}" @if (request('urut', 'terbaru') === $key) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="card-body cell__body fit-body">
            @if ($products->count())
            <div class="product-grid" data-fit-list="grid" data-per-page="{{ $products->perPage() }}" data-media-ratio="0.75">
                @foreach ($products as $product)
                @include('shop.products._card', ['page' => $products->currentPage()])
                @endforeach
            </div>
            @if ($suggestions->isNotEmpty())
            <section class="suggest" data-suggest hidden aria-label="Produk lainnya">
                <h3 class="suggest__title">Produk lainnya</h3>
                <div class="product-grid">
                    @foreach ($suggestions as $product)
                    @include('shop.products._card', ['page' => 1])
                    @endforeach
                </div>
            </section>
            @endif
            @else
            <div class="empty-results">
                <i class="bi bi-search"></i>
                <h3 class="h5">Produk tidak ditemukan</h3>
                <p class="text-muted">Coba ubah kata kunci atau kurangi filter yang dipakai.</p>
                <a href="{{ $resetUrl }}" class="btn btn-primary btn-sm">Reset filter</a>
            </div>
            @endif
        </div>

        <x-pagination :paginator="$products" />
    </section>
</div>
@endsection
