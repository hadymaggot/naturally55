@props(['paginator'])
<div class="cell__foot cell__foot--fixed">
    @if ($paginator->hasPages())
    {{ $paginator->links() }}
    @else
    <small class="text-muted">Menampilkan {{ $paginator->total() }} data</small>
    @endif
</div>
