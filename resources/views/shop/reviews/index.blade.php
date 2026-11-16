@extends('layouts.shop')
@section('title', $produk ? 'Ulasan ' . $produk->produk : 'Ulasan Pelanggan')
@section('description', $produk ? 'Ulasan pelanggan untuk ' . $produk->produk . '.' : 'Ulasan dari pelanggan ' . $store['nama_toko'] . '.')

@section('content')
@php
$url = fn (array $params = []) => $produk
    ? route('shop.products.reviews', array_merge(['product' => $produk], $params))
    : route('shop.reviews.index', $params);
$keep = array_filter(['urut' => request('urut'), 'per_page' => request('per_page')]);
@endphp
<div class="card mb-0 cell fit">
    <div class="reviews-head cell__head">
        @if ($produk)
        <div class="reviews-title">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('shop.home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop.products.index') }}">Produk</a></li>
                    @if ($produk->category)
                    <li class="breadcrumb-item"><a href="{{ route('shop.products.index', ['kategori' => $produk->kategori_id]) }}">{{ $produk->category->kategori }}</a></li>
                    @endif
                    <li class="breadcrumb-item"><a href="{{ route('shop.products.show', $produk) }}">{{ $produk->produk }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ulasan</li>
                </ol>
            </nav>
            <h1 class="h5 mb-0">Ulasan <a href="{{ route('shop.products.show', $produk) }}" class="reviews-title__link">{{ $produk->produk }}</a></h1>
        </div>
        @else
        <h1 class="h5 mb-0"><i class="bi bi-star-fill title-icon"></i>Ulasan Pelanggan</h1>
        @endif

        <div class="reviews-score">
            @if ($rataRata)
            <strong>{{ $rataRata }}</strong>
            <span>
                <span class="rating-stars">
                    @for ($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= round($rataRata) ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </span>
                <small class="text-muted d-block">{{ $jumlah }} ulasan</small>
            </span>
            @else
            <small class="text-muted">Belum ada ulasan</small>
            @endif
        </div>
    </div>

    <div class="reviews-filter cell__head">
        <div class="sort-tabs" role="group" aria-label="Filter bintang">
            <a href="{{ $url($keep) }}" class="sort-tabs__item {{ $bintang === null ? 'is-active' : '' }}">Semua ({{ $jumlah }})</a>
            @foreach ($distribusi as $star => $total)
            <a href="{{ $url(array_merge($keep, ['bintang' => $star])) }}" class="sort-tabs__item {{ $bintang === $star ? 'is-active' : '' }}">
                <i class="bi bi-star-fill rating-stars"></i> {{ $star }} ({{ $total }})
            </a>
            @endforeach
        </div>
        <div class="sort-tabs" role="group" aria-label="Urutkan ulasan">
            <span class="text-muted me-1">Urutkan</span>
            @foreach ($sorts as $key => $label)
            <a href="{{ $url(array_filter(['bintang' => $bintang, 'urut' => $key === 'terbaru' ? null : $key, 'per_page' => request('per_page')])) }}" class="sort-tabs__item {{ $urut === $key ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <div class="card-body cell__body fit-body py-0">
        @if ($reviews->count())
        <div class="review-stack" data-fit-list="items" data-per-page="{{ $reviews->perPage() }}" data-item-height="{{ $produk ? 78 : 100 }}">
            @foreach ($reviews as $review)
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
                    <p class="mb-1 clamp-2">{{ $review->komentar }}</p>
                    @if (! $produk && $review->product)
                    <a href="{{ route('shop.products.show', $review->product) }}" class="small btn-icon-text">
                        <i class="bi bi-box-seam"></i>{{ $review->product->produk }}
                    </a>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
        @else
        <div class="empty-results py-5">
            <i class="bi bi-chat-square-text"></i>
            <h3 class="h5">Belum ada ulasan</h3>
            <p class="text-muted">{{ $bintang ? 'Tidak ada ulasan dengan rating ' . $bintang . ' bintang.' : 'Jadilah yang pertama menulis ulasan.' }}</p>
            @if ($bintang)
            <a href="{{ $url($keep) }}" class="btn btn-outline-primary btn-sm">Lihat semua ulasan</a>
            @endif
        </div>
        @endif
    </div>

    <x-pagination :paginator="$reviews" />
</div>
@endsection
