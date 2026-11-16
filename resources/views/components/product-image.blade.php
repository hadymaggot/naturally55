@props(['product'])
@php
$upload = $product->image && ! str_starts_with($product->image, 'images/sample/');
@endphp
<img src="{{ $product->image_url }}" alt="{{ $product->produk }}" loading="lazy" decoding="async" {{ $attributes->class(['is-upload' => $upload]) }}>
