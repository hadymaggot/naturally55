@extends('layouts.admin')
@section('title', 'Feedback Masuk')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-header__title"><i class="bi bi-chat-dots-fill title-icon"></i>Feedback Masuk</h1>
        <p class="page-header__sub">Saran dan kritik dari pelanggan.</p>
    </div>
</div>
<div class="card cell fit">
    <div class="cell__body fit-body">
        <table class="table table-hover align-middle table-fit" data-fit-list="rows" data-per-page="{{ $feedbacks->perPage() }}">
            <thead>
                <tr>
                    <th scope="col">Pengirim</th>
                    <th scope="col">Pesan</th>
                    <th scope="col">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($feedbacks as $feedback)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <span class="adm-avatar adm-avatar--sm">{{ mb_strtoupper(mb_substr($feedback->nama, 0, 1)) }}</span>
                            <div class="lh-sm">
                                <div class="fw-semibold">{{ $feedback->nama }}</div>
                                @if ($feedback->email)
                                <a href="mailto:{{ $feedback->email }}" class="small">{{ $feedback->email }}</a>
                                @else
                                <small class="text-muted">Tanpa email</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="cell-wrap"><div class="clamp-2">{{ $feedback->pesan }}</div></td>
                    <td>{{ $feedback->created_at->format('d M Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada feedback.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$feedbacks" />
</div>
@endsection
