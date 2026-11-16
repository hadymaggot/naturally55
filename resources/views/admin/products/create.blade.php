@extends('layouts.admin')
@section('title', 'Tambah Produk')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-header__title"><i class="bi bi-plus-circle-fill title-icon"></i>Tambah Produk</h1>
        <p class="page-header__sub">Isi data produk baru untuk katalog.</p>
    </div>
</div>
<form class="card cell fit" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card-body cell__body">
        @include('admin.products._form', ['product' => null])
    </div>
    <div class="cell__foot form-actions">
        <button type="submit" class="btn btn-primary btn-icon-text">
            <i class="bi bi-check-lg"></i>
            Tambahkan Produk
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-icon-text">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>
</form>
@endsection
