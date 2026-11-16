<article class="card mb-0 product-card {{ $product->status === 'habis' ? 'is-soldout' : '' }}">
    <div class="product-card__media">
        <x-product-image :product="$product" />
        @if ($product->status === 'habis')
        <span class="product-card__soldout">Stok habis</span>
        @endif
    </div>
    <div class="product-card__body">
        <h2 class="product-card__name">
            <a href="{{ route('shop.products.show', ['product' => $product, 'page' => $page ?? 1]) }}" class="stretched-link" title="{{ $product->produk }}">{{ $product->produk }}</a>
        </h2>
        <div class="product-card__priceline">
            <span class="product-card__price">Rp {{ number_format((float) $product->harga * 1000, 0, ',', '.') }}</span>
            @if ($product->status === 'hampir_habis')
            <span class="mini-tag is-warn">Terbatas</span>
            @endif
        </div>
        <span class="product-card__rating">
            @if ($product->reviews_count)
            <i class="bi bi-star-fill"></i><strong>{{ number_format((float) $product->reviews_avg_rating, 1) }}</strong>
            <span>({{ $product->reviews_count }})</span>
            @endif
            <span class="product-card__cat">{{ $product->reviews_count ? '· ' : '' }}{{ $product->category?->kategori ?? 'Tanpa kategori' }}</span>
        </span>
    </div>
</article>
