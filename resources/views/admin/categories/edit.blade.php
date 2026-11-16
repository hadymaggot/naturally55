@extends('layouts.admin')
@section('title', 'Edit Kategori')
@section('content')
<div class="page-header">
    <h1 class="page-header__title"><i class="bi bi-pencil-square title-icon"></i>Edit Kategori</h1>
</div>
<form class="card" action="{{ route('admin.categories.update', $category->id_kategori) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="card-body">
        <div class="form-fields">
            <div>
                <label for="kategori" class="form-label">Nama Kategori</label>
                <input type="text" id="kategori" class="form-control @error('kategori') is-invalid @enderror" name="kategori" value="{{ old('kategori', $category->kategori) }}" required>
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="cell__foot form-actions">
        <button type="submit" class="btn btn-primary btn-icon-text">
            <i class="bi bi-check-lg"></i>
            Perbarui Kategori
        </button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-icon-text">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>
</form>
@endsection
