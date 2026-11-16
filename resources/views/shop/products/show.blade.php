@extends('layouts.shop')
@section('title', $product->produk)
@section('description', \Illuminate\Support\Str::limit($product->deskripsi, 150))
@section('og_image', $product->image_url)
@section('og_type', 'product')
@section('canonical', route('shop.products.show', $product))

@push('head')
@php
$availability = [
    'ada' => 'https://schema.org/InStock',
    'hampir_habis' => 'https://schema.org/LimitedAvailability',
    'habis' => 'https://schema.org/OutOfStock',
][$product->status] ?? 'https://schema.org/InStock';
$structured = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->produk,
    'sku' => (string) $product->id,
    'brand' => ['@type' => 'Brand', 'name' => $store['nama_toko']],
    'description' => $product->deskripsi,
    'image' => [$product->image_url],
    'category' => $product->category?->kategori,
    'offers' => [
        '@type' => 'Offer',
        'url' => route('shop.products.show', $product),
        'priceCurrency' => 'IDR',
        'price' => (string) round((float) $product->harga * 1000),
        'availability' => $availability,
    ],
];
if ($averageRating) {
    $structured['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => (string) $averageRating, 'reviewCount' => (string) $reviewCount];
}
@endphp
<script type="application/ld+json">{!! json_encode($structured, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
@php
$habis = $product->status === 'habis';
$stock = [
    'ada' => ['Stok tersedia', 'is-ok'],
    'hampir_habis' => ['Stok terbatas, segera pesan', 'is-low'],
    'habis' => ['Stok habis', 'is-out'],
][$product->status] ?? ['Stok tersedia', 'is-ok'];
$harga = 'Rp ' . number_format((float) $product->harga * 1000, 0, ',', '.');
$detailProduk = "*{$product->produk}*
Kategori: " . ($product->category?->kategori ?? '-') . "
Harga: {$harga}
Link: " . route('shop.products.show', $product);
$pesan = $habis
    ? "Halo, apakah produk ini akan tersedia lagi?

{$detailProduk}"
    : "Halo, saya tertarik dengan produk berikut:

{$detailProduk}

Apakah masih tersedia?";
@endphp
<div class="grid fit fit-rows-a1">
    <div class="card mb-0 span-4">
        <div class="card-body d-flex">
            <div class="product-media product-media--fill {{ $habis ? 'is-soldout' : '' }}">
                <x-product-image :product="$product" />
                @if ($habis)
                <span class="product-card__soldout">Stok habis</span>
                @endif
            </div>
        </div>
    </div>

    <div class="card mb-0 span-5">
        <div class="card-body p-3 p-lg-4 d-flex flex-column">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('shop.home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop.products.index') }}">Produk</a></li>
                    @if ($product->category)
                    <li class="breadcrumb-item"><a href="{{ route('shop.products.index', ['kategori' => $product->kategori_id]) }}">{{ $product->category->kategori }}</a></li>
                    @endif
                </ol>
            </nav>

            <div class="product-meta">
                @if ($product->category)
                <a href="{{ route('shop.products.index', ['kategori' => $product->kategori_id]) }}" class="product-meta__cat">{{ $product->category->kategori }}</a>
                @endif
                <span class="stock-pill {{ $stock[1] }}"><i class="bi bi-circle-fill"></i>{{ $stock[0] }}</span>
            </div>

            <h1 class="h3 mb-1">{{ $product->produk }}</h1>

            <a href="#ulasan" class="rating-link" data-tab-target="#tab-ulasan">
                @if ($averageRating)
                <span class="rating-stars rating-stars--lg">
                    @for ($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= round($averageRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </span>
                <strong>{{ $averageRating }}</strong>
                <span class="text-muted">({{ $reviewCount }} ulasan)</span>
                @else
                <span class="rating-stars rating-stars--lg"><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i></span>
                <span class="text-muted">Belum ada ulasan</span>
                @endif
            </a>

            <p class="product-price-lg">{{ $harga }}</p>

            <p class="text-secondary mb-3">{{ $product->deskripsi }}</p>

            <ul class="assurance">
                <li><i class="bi bi-bag-check"></i>Beli langsung lewat Tokopedia</li>
                <li><i class="bi bi-whatsapp"></i>Tanya stok dan pengiriman via WhatsApp</li>
                <li><i class="bi bi-chat-square-heart"></i>{{ $reviewCount }} ulasan dari pelanggan</li>
            </ul>
        </div>
    </div>

    <div class="card mb-0 span-3">
        <div class="card-body p-3 buy-card">
            <h2 class="h6 mb-0">Beli produk ini</h2>
            <div class="buy-card__product">
                <x-product-image :product="$product" class="buy-card__thumb" />
                <span class="buy-card__name">{{ $product->produk }}</span>
            </div>
            <div class="buy-card__price">
                <span class="text-muted">Harga</span>
                <strong>{{ $harga }}</strong>
            </div>
            <dl class="buy-card__info">
                <div><dt>Ketersediaan</dt><dd><span class="stock-pill {{ $stock[1] }}"><i class="bi bi-circle-fill"></i>{{ $stock[0] }}</span></dd></div>
                <div><dt>Kategori</dt><dd>{{ $product->category?->kategori ?? '-' }}</dd></div>
                <div>
                    <dt>Rating</dt>
                    <dd>
                        @if ($averageRating)
                        <i class="bi bi-star-fill rating-stars"></i> {{ $averageRating }} <span class="text-muted">({{ $reviewCount }})</span>
                        @else
                        <span class="text-muted">Belum ada</span>
                        @endif
                    </dd>
                </div>
            </dl>
            <div class="buy-card__actions">
                @if ($product->tokopedia_url && ! $habis)
                <a href="{{ $product->tokopedia_url }}" class="btn btn-primary btn-icon-text" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-bag-check-fill"></i>
                    Beli di Tokopedia
                </a>
                @else
                <button type="button" class="btn btn-primary btn-icon-text" disabled>
                    <i class="bi bi-bag-x-fill"></i>
                    {{ $habis ? 'Stok habis' : 'Belum tersedia di Tokopedia' }}
                </button>
                @endif

                @if ($nomorWhatsapp)
                <a href="https://wa.me/{{ $nomorWhatsapp }}?text={{ rawurlencode($pesan) }}" class="btn btn-outline-success btn-icon-text" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-whatsapp"></i>
                    {{ $habis ? 'Tanya ketersediaan' : 'Tanya via WhatsApp' }}
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="card mb-0 cell span-7" id="ulasan">
        <div class="card-header cell__head d-flex align-items-center justify-content-between gap-2">
            <ul class="nav nav-tabs card-header-tabs shop-tabs mb-0" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-ulasan" data-bs-toggle="tab" data-bs-target="#pane-ulasan" type="button" role="tab" aria-controls="pane-ulasan" aria-selected="true">
                        <i class="bi bi-star-fill"></i>Ulasan ({{ $reviewCount }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-tulis" data-bs-toggle="tab" data-bs-target="#pane-tulis" type="button" role="tab" aria-controls="pane-tulis" aria-selected="false">
                        <i class="bi bi-pencil-square"></i>Tulis Ulasan
                    </button>
                </li>
            </ul>
            @if ($reviewCount)
            <a href="{{ route('shop.products.reviews', $product) }}" class="small fw-semibold">Lihat semua</a>
            @endif
        </div>

        <div class="tab-content cell__body fill-body">
            <div class="tab-pane fade show active tab-fill" id="pane-ulasan" role="tabpanel" aria-labelledby="tab-ulasan" tabindex="0">
                @if ($reviewCount)
                <div class="review-summary">
                    <div class="review-summary__score">
                        <strong>{{ $averageRating }}</strong>
                        <span class="rating-stars">
                            @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= round($averageRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </span>
                        <small class="text-muted">{{ $reviewCount }} ulasan</small>
                    </div>
                    <div class="review-summary__chips">
                        <a href="{{ route('shop.products.reviews', $product) }}" class="sort-tabs__item">Semua ({{ $reviewCount }})</a>
                        @foreach ($distribution as $star => $total)
                        <a href="{{ route('shop.products.reviews', [$product, 'bintang' => $star]) }}" class="sort-tabs__item">
                            <i class="bi bi-star-fill rating-stars"></i> {{ $star }} ({{ $total }})
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="tab-fill__body" data-fit-clip=".review-item">
                    @forelse ($reviews as $review)
                    <article class="review-item">
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($review->nama, 0, 1)) }}</span>
                        <div class="review-item__body">
                            <div class="review-item__head">
                                <strong>{{ $review->nama }}</strong>
                                <span class="rating-stars" aria-label="Rating {{ $review->rating }} dari 5">
                                    @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </span>
                                <small class="text-muted ms-auto">{{ $review->created_at->format('d M Y') }}</small>
                            </div>
                            <p class="mb-0 clamp-2">{{ $review->komentar }}</p>
                        </div>
                    </article>
                    @empty
                    <p class="text-muted mb-0">Belum ada ulasan. Jadilah yang pertama menulis ulasan untuk produk ini.</p>
                    @endforelse
                </div>
                @if ($reviewCount)
                <a href="{{ route('shop.products.reviews', $product) }}" class="btn btn-outline-primary btn-sm btn-icon-text mt-2 align-self-center">
                    Lihat semua ulasan<i class="bi bi-arrow-right"></i>
                </a>
                @endif
            </div>

            <div class="tab-pane fade tab-fill" id="pane-tulis" role="tabpanel" aria-labelledby="tab-tulis" tabindex="0">
                <form class="stretch-form" action="{{ route('shop.reviews.store', $product) }}" method="POST">
                    @csrf
                    <div class="stretch-form__row">
                        <div>
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" id="nama" name="nama" class="form-control form-control-sm @error('nama') is-invalid @enderror" value="{{ old('nama') }}" maxlength="100" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="rating" class="form-label">Rating</label>
                            <select id="rating" name="rating" class="form-select form-select-sm @error('rating') is-invalid @enderror" required>
                                <option value="">Pilih rating</option>
                                @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }} bintang</option>
                                @endfor
                            </select>
                            @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="stretch-form__grow">
                        <label for="komentar" class="form-label">Komentar</label>
                        <textarea id="komentar" name="komentar" class="form-control form-control-sm @error('komentar') is-invalid @enderror" maxlength="1000" required>{{ old('komentar') }}</textarea>
                        @error('komentar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm btn-icon-text">
                            <i class="bi bi-send"></i>
                            Kirim Ulasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card mb-0 cell span-5">
        <div class="card-header cell__head d-flex align-items-center justify-content-between gap-2">
            <h2 class="h5 mb-0"><i class="bi bi-grid-fill title-icon"></i>Produk Serupa</h2>
            <a href="{{ route('shop.products.index') }}" class="small fw-semibold">Lihat semua</a>
        </div>
        <div class="card-body cell__body related" data-fit-clip=".related__item">
            @forelse ($related as $item)
            <a href="{{ route('shop.products.show', $item) }}" class="related__item">
                <x-product-image :product="$item" class="related__thumb" />
                <span class="related__text">
                    <span class="related__name">{{ $item->produk }}</span>
                    <span class="related__meta">
                        {{ $item->category?->kategori }}
                        @if ($item->reviews_count)
                        <span class="product-card__rating"><i class="bi bi-star-fill"></i>{{ number_format((float) $item->reviews_avg_rating, 1) }}</span>
                        @endif
                    </span>
                </span>
                <span class="related__price">Rp {{ number_format((float) $item->harga * 1000, 0, ',', '.') }}</span>
            </a>
            @empty
            <p class="text-muted mb-0">Belum ada produk lain.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="buy-bar">
    <div>
        <small class="text-muted">Harga</small>
        <strong>{{ $harga }}</strong>
    </div>
    @if ($product->tokopedia_url && ! $habis)
    <a href="{{ $product->tokopedia_url }}" class="btn btn-primary btn-icon-text" target="_blank" rel="noopener noreferrer">
        <i class="bi bi-bag-check-fill"></i>Beli
    </a>
    @elseif ($nomorWhatsapp)
    <a href="https://wa.me/{{ $nomorWhatsapp }}?text={{ rawurlencode($pesan) }}" class="btn btn-success btn-icon-text" target="_blank" rel="noopener noreferrer">
        <i class="bi bi-whatsapp"></i>Tanya
    </a>
    @endif
</div>
@endsection
