@extends('layouts.auth')
@section('content')
<div class="auth-card">
    <div class="text-center mb-4">
        <img src="{{ $branding['logo'] }}" alt="" width="48" height="48" class="mb-2">
        <h1 class="h4 fw-bold mb-1">Masuk ke Admin</h1>
        <p class="text-muted mb-0">{{ $store['nama_toko'] }}</p>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Kata sandi</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-icon-text">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <p class="text-center mt-3 mb-0">
        <a href="{{ route('shop.home') }}" class="btn-icon-text small">
            <i class="bi bi-arrow-left"></i>Kembali ke situs
        </a>
    </p>
</div>
@endsection
