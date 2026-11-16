@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-header__title"><i class="bi bi-pencil-square title-icon"></i>Edit Produk</h1>
        <p class="page-header__sub">{{ $product->produk }}</p>
    </div>
</div>
<form class="card cell fit" action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card-body cell__body">
        @include('admin.products._form', ['product' => $product])
    </div>
    <div class="cell__foot form-actions">
        <button type="submit" class="btn btn-primary btn-icon-text">
            <i class="bi bi-check-lg"></i>
            Perbarui Produk
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-icon-text">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>
</form>
@endsection
