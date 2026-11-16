@php
$currentImage = $product ? $product->image_url : asset('assets/img/product-placeholder.svg');
@endphp
<div class="form-layout">
    <div>
        <label for="image" class="form-label">Foto Produk</label>
        <div class="product-media mb-2">
            <img id="image-preview" src="{{ $currentImage }}" alt="Pratinjau foto produk">
        </div>
        <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp" data-preview="#image-preview">
        <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB, ukuran 300x300 sampai 4000x4000 piksel (disarankan 800x800). Foto ditampilkan utuh tanpa dipotong. Jika kosong, gambar default dipakai.</div>
        @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="form-fields align-content-start">
        <div class="field-wide">
            <label for="produk" class="form-label">Produk</label>
            <input type="text" id="produk" name="produk" maxlength="255" class="form-control @error('produk') is-invalid @enderror" value="{{ old('produk', $product?->produk) }}" required>
            @error('produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="field-wide">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="255" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $product?->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="harga" class="form-label">Harga <span class="text-muted">(ribuan rupiah)</span></label>
            <input type="number" step="0.01" min="0" id="harga" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $product?->harga) }}" required>
            @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="">Pilih status</option>
                @foreach (['ada' => 'Ada', 'hampir_habis' => 'Hampir Habis', 'habis' => 'Habis'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $product?->status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="kategori_id" class="form-label">Kategori</label>
            <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id_kategori }}" @selected(old('kategori_id', $product?->kategori_id) == $category->id_kategori)>{{ $category->kategori }}</option>
                @endforeach
            </select>
            @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="tokopedia_url" class="form-label">Link Tokopedia</label>
            <input type="url" id="tokopedia_url" name="tokopedia_url" class="form-control @error('tokopedia_url') is-invalid @enderror" value="{{ old('tokopedia_url', $product?->tokopedia_url) }}" placeholder="https://www.tokopedia.com/...">
            @error('tokopedia_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
