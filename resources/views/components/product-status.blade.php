@props(['status'])
@php
$statusMap = [
    'ada' => ['Tersedia', 'is-success'],
    'hampir_habis' => ['Hampir habis', 'is-warning'],
    'habis' => ['Habis', 'is-danger'],
];
[$statusLabel, $statusClass] = $statusMap[$status] ?? [ucfirst(str_replace('_', ' ', $status)), ''];
@endphp
<span class="badge-soft {{ $statusClass }}">{{ $statusLabel }}</span>
