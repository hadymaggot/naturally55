@if (session('success'))
<div class="toast-stack" aria-live="polite">
    <div class="app-toast" role="status" data-autoclose="5000">
        <i class="bi bi-check-circle-fill app-toast__icon"></i>
        <div class="app-toast__text">{{ session('success') }}</div>
        <button type="button" class="app-toast__close" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        <span class="app-toast__bar"></span>
    </div>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger" role="alert">
    <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
        <i class="bi bi-exclamation-triangle-fill"></i>
        Periksa kembali isian Anda
    </div>
    <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
