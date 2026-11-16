@extends('layouts.admin')
@section('title', 'Produk')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-header__title"><i class="bi bi-box-seam-fill title-icon"></i>Produk</h1>
        <p class="page-header__sub">Kelola katalog produk yang tampil di toko.</p>
    </div>
    @can('create-products')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-icon-text">
        <i class="bi bi-plus-lg"></i>
        Tambah Produk
    </a>
    @endcan
</div>

<div class="card cell fit">
    <form class="toolbar cell__head" action="{{ route('admin.products.index') }}" method="GET" role="search">
        <div class="search-form">
            <i class="bi bi-search search-form__icon"></i>
            <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, deskripsi, atau kategori" aria-label="Cari produk">
        </div>
        <select name="kategori" class="form-select" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
            <option value="{{ $category->id_kategori }}" @selected(request('kategori') == $category->id_kategori)>{{ $category->kategori }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select" aria-label="Filter status">
            <option value="">Semua status</option>
            <option value="ada" @selected(request('status') === 'ada')>Tersedia</option>
            <option value="hampir_habis" @selected(request('status') === 'hampir_habis')>Hampir habis</option>
            <option value="habis" @selected(request('status') === 'habis')>Habis</option>
        </select>
        <button type="submit" class="btn btn-outline-secondary btn-icon-text"><i class="bi bi-funnel"></i>Terapkan</button>
        @if (request()->hasAny(['q', 'kategori', 'status']))
        <a href="{{ route('admin.products.index') }}" class="btn btn-link">Reset</a>
        @endif
        <span class="toolbar__count">{{ $products->total() }} produk</span>
    </form>

    <div class="cell__body fit-body">
        <table class="table table-hover align-middle table-fit" data-fit-list="rows" data-per-page="{{ $products->perPage() }}">
            <thead>
                <tr>
                    <th scope="col">Produk</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Status</th>
                    <th scope="col">Tokopedia</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <x-product-image :product="$product" class="thumb" />
                            <span class="fw-semibold cell-name">{{ $product->produk }}</span>
                        </div>
                    </td>
                    <td>{{ $product->category?->kategori ?? '-' }}</td>
                    <td>Rp {{ number_format((float) $product->harga * 1000, 0, ',', '.') }}</td>
                    <td><x-product-status :status="$product->status" /></td>
                    <td>
                        @if ($product->tokopedia_url)
                        <a href="{{ $product->tokopedia_url }}" target="_blank" rel="noopener noreferrer" class="btn-icon-text">
                            <i class="bi bi-box-arrow-up-right"></i>Buka
                        </a>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="table-actions justify-content-end">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-outline-warning btn-sm btn-icon" title="Edit" aria-label="Edit {{ $product->produk }}">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" data-confirm="Hapus produk {{ $product->produk }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm btn-icon" title="Hapus" aria-label="Hapus {{ $product->produk }}">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Produk tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$products" />
</div>
@endsection
