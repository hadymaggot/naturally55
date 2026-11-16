@extends('layouts.admin')
@section('title', 'Kategori')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-header__title"><i class="bi bi-tags-fill title-icon"></i>Kategori</h1>
        <p class="page-header__sub">Kelompokkan produk agar mudah dicari pelanggan.</p>
    </div>
    @can('create-category')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-icon-text">
        <i class="bi bi-plus-lg"></i>
        Tambah Kategori
    </a>
    @endcan
</div>

<div class="card cell fit">
    <form class="toolbar cell__head" action="{{ route('admin.categories.index') }}" method="GET" role="search">
        <div class="search-form">
            <i class="bi bi-search search-form__icon"></i>
            <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari kategori" aria-label="Cari kategori">
        </div>
        @if (request('q'))
        <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Reset</a>
        @endif
        <span class="toolbar__count">{{ $categories->total() }} kategori</span>
    </form>

    <div class="cell__body fit-body">
        <table class="table table-hover align-middle table-fit" data-fit-list="rows" data-per-page="{{ $categories->perPage() }}">
            <thead>
                <tr>
                    <th scope="col">Kategori</th>
                    <th scope="col">Jumlah Produk</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                <tr>
                    <td class="fw-semibold">{{ $category->kategori }}</td>
                    <td>
                        <a href="{{ route('admin.products.index', ['kategori' => $category->id_kategori]) }}" class="badge-soft">{{ $category->products_count }} produk</a>
                    </td>
                    <td>
                        <div class="table-actions justify-content-end">
                            <a href="{{ route('admin.categories.edit', $category->id_kategori) }}" class="btn btn-outline-warning btn-sm btn-icon" title="Edit" aria-label="Edit {{ $category->kategori }}">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id_kategori) }}" method="POST" data-confirm="Hapus kategori {{ $category->kategori }}? Produk di dalamnya ikut terhapus.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm btn-icon" title="Hapus" aria-label="Hapus {{ $category->kategori }}">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Kategori tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$categories" />
</div>
@endsection
