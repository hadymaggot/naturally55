@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="hero hero--compact">
    <div>
        <h1><i class="bi bi-grid-1x2-fill title-icon"></i>Halo, {{ auth()->user()->name }}</h1>
        <p>Ringkasan toko {{ $store['nama_toko'] }} hari ini.</p>
    </div>
    <div class="quick-actions">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-icon-text">
            <i class="bi bi-plus-lg"></i>Tambah Produk
        </a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-secondary btn-icon-text">
            <i class="bi bi-tag"></i>Tambah Kategori
        </a>
        <a href="{{ route('admin.settings.edit') }}" class="btn btn-outline-secondary btn-icon-text">
            <i class="bi bi-gear"></i>Pengaturan Toko
        </a>
    </div>
</div>

<div class="grid fit fit-rows-a11 dash">
    <div class="card span-3">
        <div class="stat">
            <span class="stat__icon"><i class="bi bi-box-seam-fill"></i></span>
            <div>
                <p class="stat__label">Total Produk</p>
                <p class="stat__value">{{ $totalProducts }}</p>
                <p class="stat__hint">{{ $segments[2]['count'] }} habis, {{ $segments[1]['count'] }} hampir habis</p>
            </div>
        </div>
    </div>
    <div class="card span-3">
        <div class="stat">
            <span class="stat__icon is-info"><i class="bi bi-tags-fill"></i></span>
            <div>
                <p class="stat__label">Kategori</p>
                <p class="stat__value">{{ $totalCategories }}</p>
                <p class="stat__hint">Mengelompokkan katalog</p>
            </div>
        </div>
    </div>
    <div class="card span-3">
        <div class="stat">
            <span class="stat__icon is-success"><i class="bi bi-chat-dots-fill"></i></span>
            <div>
                <p class="stat__label">Feedback Masuk</p>
                <p class="stat__value">{{ $totalFeedback }}</p>
                <p class="stat__hint">Dari halaman Masukkan</p>
            </div>
        </div>
    </div>
    <div class="card span-3">
        <div class="stat">
            <span class="stat__icon is-warning"><i class="bi bi-star-fill"></i></span>
            <div>
                <p class="stat__label">Rating Rata-rata</p>
                <p class="stat__value">{{ $averageRating ?? '-' }}</p>
                <p class="stat__hint">{{ $totalReviews }} ulasan</p>
            </div>
        </div>
    </div>

    <div class="card cell span-3">
        <div class="card-header cell__head"><h2><i class="bi bi-pie-chart-fill title-icon"></i>Status Stok</h2></div>
        <div class="card-body cell__body">
            <div class="donut">
                <svg class="donut__svg" viewBox="0 0 36 36" role="img" aria-label="Komposisi status stok produk">
                    <circle class="donut__track" cx="18" cy="18" r="15.9155"></circle>
                    @foreach ($segments as $segment)
                    @if ($segment['count'])
                    <circle class="donut__seg {{ $segment['class'] }}" cx="18" cy="18" r="15.9155" stroke-dasharray="{{ $segment['dash'] }}" stroke-dashoffset="{{ $segment['offset'] }}"></circle>
                    @endif
                    @endforeach
                </svg>
                <ul class="donut__legend">
                    @foreach ($segments as $segment)
                    <li>
                        <span class="dot {{ $segment['class'] }}"></span>
                        <span>{{ $segment['label'] }}</span>
                        <strong>{{ $segment['count'] }}</strong>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="card cell span-3">
        <div class="card-header cell__head"><h2><i class="bi bi-star-fill title-icon"></i>Sebaran Rating</h2></div>
        <div class="card-body cell__body">
            @foreach ($ratingBars as $bar)
            <div class="chart-row">
                <span class="chart-row__label"><i class="bi bi-star-fill rating-stars"></i> {{ $bar['star'] }} bintang</span>
                <progress class="meter is-warning" value="{{ $bar['count'] }}" max="{{ max($totalReviews, 1) }}" aria-label="{{ $bar['star'] }} bintang: {{ $bar['count'] }} ulasan"></progress>
                <span class="chart-row__value">{{ $bar['count'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card cell span-3">
        <div class="card-header cell__head"><h2><i class="bi bi-bar-chart-fill title-icon"></i>Produk per Kategori</h2></div>
        <div class="card-body cell__body" data-fit-clip=".chart-row">
            @forelse ($categoryBars as $category)
            <div class="chart-row">
                <span class="chart-row__label" title="{{ $category->kategori }}">{{ $category->kategori }}</span>
                <progress class="meter" value="{{ $category->products_count }}" max="{{ max($categoryBars->max('products_count'), 1) }}" aria-label="{{ $category->kategori }}: {{ $category->products_count }} produk"></progress>
                <span class="chart-row__value">{{ $category->products_count }}</span>
            </div>
            @empty
            <div class="empty-state"><i class="bi bi-tags"></i>Belum ada kategori.</div>
            @endforelse
        </div>
    </div>

    <div class="card cell span-3">
        <div class="card-header cell__head">
            <h2><i class="bi bi-exclamation-triangle-fill title-icon"></i>Perlu Perhatian</h2>
            <span class="badge-soft {{ count($notices) ? 'is-warning' : 'is-success' }}">{{ count($notices) }}</span>
        </div>
        <div class="card-body cell__body" data-fit-clip=".notice">
            <div class="notice-list">
                @forelse ($notices as $notice)
                <div class="notice is-{{ $notice['type'] }}">
                    <i class="bi {{ $notice['icon'] }}"></i>
                    <div class="notice__text">{{ $notice['text'] }}</div>
                    <a href="{{ $notice['url'] }}" class="small fw-semibold">{{ $notice['label'] }}</a>
                </div>
                @empty
                <div class="notice is-success">
                    <i class="bi bi-check-circle-fill"></i>
                    <div class="notice__text">Semua beres.</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card cell span-4">
        <div class="card-header cell__head">
            <h2><i class="bi bi-chat-dots-fill title-icon"></i>Feedback Terbaru</h2>
            <a href="{{ route('admin.feedback.index') }}" class="small fw-semibold">Lihat semua</a>
        </div>
        <div class="card-body cell__body" data-fit-clip=".activity__item">
            <ul class="activity">
                @forelse ($latestFeedback as $feedback)
                <li class="activity__item">
                    <span class="adm-avatar adm-avatar--sm">{{ mb_strtoupper(mb_substr($feedback->nama, 0, 1)) }}</span>
                    <div class="activity__body">
                        <div class="activity__head">
                            <strong>{{ $feedback->nama }}</strong>
                            <span class="activity__time">{{ $feedback->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="activity__text">{{ $feedback->pesan }}</p>
                    </div>
                </li>
                @empty
                <li class="empty-state"><i class="bi bi-chat-dots"></i>Belum ada feedback.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="card cell span-4">
        <div class="card-header cell__head">
            <h2><i class="bi bi-chat-quote-fill title-icon"></i>Ulasan Terbaru</h2>
            <a href="{{ route('shop.reviews.index') }}" target="_blank" rel="noopener" class="small fw-semibold">Lihat semua</a>
        </div>
        <div class="card-body cell__body" data-fit-clip=".activity__item">
            <ul class="activity">
                @forelse ($latestReviews as $review)
                <li class="activity__item">
                    <span class="adm-avatar adm-avatar--sm">{{ mb_strtoupper(mb_substr($review->nama, 0, 1)) }}</span>
                    <div class="activity__body">
                        <div class="activity__head">
                            <strong>{{ $review->nama }}</strong>
                            <span class="rating-stars" aria-label="Rating {{ $review->rating }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </span>
                            <span class="activity__time">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="activity__text">@if ($review->product)<a href="{{ route('shop.products.show', $review->product) }}" target="_blank" rel="noopener" class="fw-semibold">{{ $review->product->produk }}</a> · @endif{{ $review->komentar }}</p>
                    </div>
                </li>
                @empty
                <li class="empty-state"><i class="bi bi-star"></i>Belum ada ulasan.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="card cell span-4">
        <div class="card-header cell__head">
            <h2><i class="bi bi-box-seam-fill title-icon"></i>Produk Terbaru</h2>
            <a href="{{ route('admin.products.index') }}" class="small fw-semibold">Kelola</a>
        </div>
        <div class="card-body cell__body" data-fit-clip=".activity__item">
            <ul class="activity">
                @forelse ($latestProducts as $product)
                <li class="activity__item align-items-center">
                    <x-product-image :product="$product" class="thumb" />
                    <div class="activity__body">
                        <div class="fw-semibold text-truncate">{{ $product->produk }}</div>
                        <small class="text-muted">{{ $product->category?->kategori ?? '-' }} · Rp {{ number_format((float) $product->harga * 1000, 0, ',', '.') }}</small>
                    </div>
                    <x-product-status :status="$product->status" />
                </li>
                @empty
                <li class="empty-state"><i class="bi bi-box-seam"></i>Belum ada produk.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
