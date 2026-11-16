@extends('layouts.shop')
@section('title', 'Kontak')
@section('description', 'Hubungi ' . $store['nama_toko'] . ': WhatsApp, email, alamat, jam operasional, peta lokasi, dan kirim pesan atau masukan Anda.')
@section('content')
@php
$items = array_filter([
    ['icon' => 'bi-whatsapp', 'label' => 'WhatsApp', 'nowrap' => true, 'value' => $shop['whatsapp'], 'href' => $shop['whatsapp'] ? 'https://wa.me/' . $shop['whatsapp'] : null],
    ['icon' => 'bi-envelope-fill', 'label' => 'Email', 'nowrap' => true, 'value' => $shop['email'], 'href' => $shop['email'] ? 'mailto:' . $shop['email'] : null],
    ['icon' => 'bi-geo-alt-fill', 'label' => 'Alamat', 'value' => $shop['alamat'], 'href' => null],
    ['icon' => 'bi-clock-fill', 'label' => 'Jam Operasional', 'value' => $shop['jam_operasional'], 'href' => null],
], fn ($item) => $item['value']);
$alamatQuery = $shop['alamat'] ? urlencode($shop['alamat']) : null;
$mapSrc = $shop['maps_embed'] ?: ($alamatQuery ? 'https://www.google.com/maps?q=' . $alamatQuery . '&output=embed' : null);
@endphp
<div class="page-wide">
    <div class="card mb-0 shop-hero page-banner">
        <div class="page-banner__body">
            <span class="page-banner__icon"><i class="bi bi-headset"></i></span>
            <div>
                <h1 class="h4 mb-0">Hubungi Kami</h1>
                <p class="mb-0">Ada pertanyaan, saran, atau ingin memesan? Kami siap membantu.</p>
            </div>
        </div>
        @if ($shop['whatsapp'] || $shop['email'] || $shop['instagram'] || $shop['tokopedia'] || $shop['shopee'])
        <div class="page-banner__actions">
            @if ($shop['whatsapp'])
            <a href="https://wa.me/{{ $shop['whatsapp'] }}" class="btn btn-outline-light btn-sm btn-icon" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp" title="Chat WhatsApp">
                <i class="bi bi-whatsapp"></i>
            </a>
            @endif
            @if ($shop['email'])
            <a href="mailto:{{ $shop['email'] }}" class="btn btn-outline-light btn-sm btn-icon" aria-label="Kirim Email" title="Kirim Email">
                <i class="bi bi-envelope"></i>
            </a>
            @endif
            @if ($shop['instagram'])
            <a href="{{ $shop['instagram'] }}" class="btn btn-outline-light btn-sm btn-icon-text" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-instagram"></i>Instagram
            </a>
            @endif
            @if ($shop['tokopedia'])
            <a href="{{ $shop['tokopedia'] }}" class="btn btn-outline-light btn-sm btn-icon-text" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-bag-heart-fill"></i>Tokopedia
            </a>
            @endif
            @if ($shop['shopee'])
            <a href="{{ $shop['shopee'] }}" class="btn btn-outline-light btn-sm btn-icon-text" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-shop-window"></i>Shopee
            </a>
            @endif
        </div>
        @endif
    </div>

    @if ($items)
    <div class="contact-cards contact-cards--{{ count($items) }}">
        @foreach ($items as $item)
        @if ($item['href'])
        <a href="{{ $item['href'] }}" class="contact-card" @if (str_starts_with($item['href'], 'http')) target="_blank" rel="noopener noreferrer" @endif>
        @else
        <div class="contact-card">
        @endif
            <span class="shop-benefit__icon"><i class="bi {{ $item['icon'] }}"></i></span>
            <span class="contact-card__text">
                <span class="contact-item__label">{{ $item['label'] }}</span>
                <span class="contact-item__value {{ ! empty($item['nowrap']) ? 'text-nowrap' : '' }}">{{ $item['value'] }}</span>
            </span>
        @if ($item['href'])
        </a>
        @else
        </div>
        @endif
        @endforeach
    </div>
    @else
    <div class="card mb-0">
        <div class="card-body text-muted">Informasi kontak belum tersedia.</div>
    </div>
    @endif

    <div class="grid">
        @if ($mapSrc)
        <div class="card mb-0 map-card span-7">
            <div class="map-card__frame">
                <iframe src="{{ $mapSrc }}" title="Peta lokasi {{ $store['nama_toko'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
            <div class="map-card__foot">
                <span class="map-card__address"><i class="bi bi-geo-alt-fill"></i>{{ $shop['alamat'] ?? 'Lokasi toko' }}</span>
                @if ($alamatQuery)
                <a href="https://www.google.com/maps/search/?api=1&amp;query={{ $alamatQuery }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm btn-icon-text">
                    <i class="bi bi-box-arrow-up-right"></i>Buka di Google Maps
                </a>
                @endif
            </div>
        </div>
        @endif

        <div class="card mb-0 {{ $mapSrc ? 'span-5' : 'span-12' }}" id="kirim-pesan">
            <div class="card-body p-4">
                <h2 class="h5 mb-1"><i class="bi bi-chat-dots title-icon"></i>Kirim Pesan atau Masukan</h2>
                <p class="text-muted mb-3">Kami akan membaca setiap pesan yang masuk.</p>

                <form action="{{ route('shop.feedback.store') }}" method="POST">
                    @csrf
                    <div class="form-fields">
                        <div>
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" maxlength="100" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="email" class="form-label">Email <span class="text-muted">(opsional)</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" maxlength="150" autocomplete="email">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="field-wide">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea id="pesan" name="pesan" rows="4" class="form-control @error('pesan') is-invalid @enderror" maxlength="2000" required>{{ old('pesan') }}</textarea>
                            @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-icon-text mt-3">
                        <i class="bi bi-send"></i>
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card mb-0 contact-steps">
        <div class="contact-steps__head">
            <span class="contact-steps__icon"><i class="bi bi-bag-check-fill"></i></span>
            <h2 class="h6 mb-0">Cara Memesan</h2>
        </div>
        <ol class="contact-steps__list">
            <li>
                <span class="steps__no">1</span>
                <span class="contact-steps__text"><strong>Pilih produk</strong><small>Telusuri katalog dan pilih favorit Anda</small></span>
            </li>
            <li>
                <span class="steps__no">2</span>
                <span class="contact-steps__text"><strong>Hubungi penjual</strong><small>Lewat WhatsApp atau beli di Tokopedia</small></span>
            </li>
            <li>
                <span class="steps__no">3</span>
                <span class="contact-steps__text"><strong>Konfirmasi pesanan</strong><small>Tunggu produk sampai di tangan Anda</small></span>
            </li>
        </ol>
    </div>
</div>
@endsection
