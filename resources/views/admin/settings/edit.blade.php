@extends('layouts.admin')
@section('title', 'Pengaturan Toko')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-header__title"><i class="bi bi-gear-fill title-icon"></i>Pengaturan Toko</h1>
        <p class="page-header__sub">Identitas dan kontak toko. Tampil di navbar, footer, halaman Kontak, dan tombol WhatsApp di detail produk.</p>
    </div>
</div>
<form class="card" action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card-body">
        <div class="form-fields">
            <div class="field-wide logo-field">
                <label for="logo" class="form-label">Logo Toko</label>
                <div class="logo-field__row">
                    <img id="logo-preview" src="{{ $branding['logo'] }}" alt="Logo saat ini" class="logo-preview">
                    <div class="logo-field__input">
                        <input type="file" id="logo" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" data-preview="#logo-preview">
                        <div class="form-text">PNG, JPG, atau WEBP, minimal 64x64 piksel, maksimal 2 MB. Logo tampil di navbar toko dan sidebar admin, serta <strong>otomatis menjadi favicon</strong>.</div>
                        @error('logo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @if ($branding['custom'])
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_logo" id="hapus_logo" value="1">
                            <label class="form-check-label" for="hapus_logo">Hapus logo dan kembali ke logo bawaan</label>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <label for="nama_toko" class="form-label">Nama Toko</label>
                <input type="text" id="nama_toko" name="nama_toko" class="form-control @error('nama_toko') is-invalid @enderror" value="{{ old('nama_toko', $shop['nama_toko']) }}" maxlength="60" required>
                @error('nama_toko')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="tagline" class="form-label">Tagline <span class="text-muted">(opsional)</span></label>
                <input type="text" id="tagline" name="tagline" class="form-control @error('tagline') is-invalid @enderror" value="{{ old('tagline', $shop['tagline']) }}" maxlength="100" placeholder="Pilihan Masa Kini">
                @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="whatsapp" class="form-label">Nomor WhatsApp</label>
                <input type="tel" id="whatsapp" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp', $shop['whatsapp']) }}" placeholder="081234567890" inputmode="tel" autocomplete="off">
                <div class="form-text">Awalan 0 otomatis menjadi 62. Kosongkan untuk menyembunyikan tombol WhatsApp.</div>
                @error('whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $shop['email']) }}" maxlength="150" autocomplete="off">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="alamat" class="form-label">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" maxlength="255">{{ old('alamat', $shop['alamat']) }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="hari_buka" class="form-label">Jam Operasional <span class="text-muted">(opsional)</span></label>
                <div class="input-group mb-2">
                    <select id="hari_buka" name="hari_buka" class="form-select @error('hari_buka') is-invalid @enderror" aria-label="Hari buka">
                        <option value="">Hari buka</option>
                        @foreach (App\Models\Setting::DAYS as $day)
                            <option value="{{ $day }}" @selected(old('hari_buka', $shop['hari_buka']) === $day)>{{ $day }}</option>
                            @endforeach
                    </select>
                    <span class="input-group-text">s/d</span>
                    <select id="hari_tutup" name="hari_tutup" class="form-select @error('hari_tutup') is-invalid @enderror" aria-label="Hari tutup">
                        <option value="">Hari tutup</option>
                        @foreach (App\Models\Setting::DAYS as $day)
                            <option value="{{ $day }}" @selected(old('hari_tutup', $shop['hari_tutup']) === $day)>{{ $day }}</option>
                            @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <input type="time" id="jam_buka" name="jam_buka" class="form-control @error('jam_buka') is-invalid @enderror" value="{{ old('jam_buka', $shop['jam_buka']) }}" aria-label="Jam buka">
                    <span class="input-group-text">-</span>
                    <input type="time" id="jam_tutup" name="jam_tutup" class="form-control @error('jam_tutup') is-invalid @enderror" value="{{ old('jam_tutup', $shop['jam_tutup']) }}" aria-label="Jam tutup">
                </div>
                @foreach (['hari_buka', 'hari_tutup', 'jam_buka', 'jam_tutup'] as $field)
                @error($field)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @endforeach
            </div>

            <div class="field-wide">
                <label for="maps_embed" class="form-label">Peta Google Maps <span class="text-muted">(opsional)</span></label>
                <textarea id="maps_embed" name="maps_embed" rows="3" class="form-control @error('maps_embed') is-invalid @enderror" placeholder='<iframe src="https://www.google.com/maps/embed?pb=..."></iframe>'>{{ old('maps_embed', $shop['maps_embed']) }}</textarea>
                <div class="form-text">Buka Google Maps, pilih lokasi, klik Bagikan, Sematkan peta, lalu Salin HTML dan tempel di sini. Kosongkan untuk memakai peta dari alamat di atas.</div>
                @error('maps_embed')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="instagram" class="form-label">Instagram <span class="text-muted">(opsional)</span></label>
                <input type="url" id="instagram" name="instagram" class="form-control @error('instagram') is-invalid @enderror" value="{{ old('instagram', $shop['instagram']) }}" maxlength="255" placeholder="https://instagram.com/naturally55">
                @error('instagram')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="tokopedia" class="form-label">Tokopedia <span class="text-muted">(opsional)</span></label>
                <input type="url" id="tokopedia" name="tokopedia" class="form-control @error('tokopedia') is-invalid @enderror" value="{{ old('tokopedia', $shop['tokopedia']) }}" maxlength="255" placeholder="https://www.tokopedia.com/naturally55">
                @error('tokopedia')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="shopee" class="form-label">Shopee <span class="text-muted">(opsional)</span></label>
                <input type="url" id="shopee" name="shopee" class="form-control @error('shopee') is-invalid @enderror" value="{{ old('shopee', $shop['shopee']) }}" maxlength="255" placeholder="https://shopee.co.id/naturally55">
                @error('shopee')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="field-wide">
                <label for="teks_footer" class="form-label">Teks Footer <span class="text-muted">(opsional)</span></label>
                <input type="text" id="teks_footer" name="teks_footer" class="form-control @error('teks_footer') is-invalid @enderror" value="{{ old('teks_footer', $shop['teks_footer']) }}" maxlength="200" placeholder="&copy; 2026 Naturally55. Hak cipta dilindungi.">
                <div class="form-text">Kosongkan untuk memakai teks hak cipta otomatis dari nama toko.</div>
                @error('teks_footer')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="cell__foot form-actions">
        <button type="submit" class="btn btn-primary btn-icon-text">
            <i class="bi bi-check-lg"></i>
            Simpan Pengaturan
        </button>
        <a href="{{ route('shop.contact') }}" class="btn btn-outline-secondary btn-icon-text" target="_blank" rel="noopener">
            <i class="bi bi-eye"></i>
            Lihat Halaman Kontak
        </a>
    </div>
</form>
@endsection
