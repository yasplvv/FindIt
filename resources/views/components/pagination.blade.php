@props(['paginator'])

@if($paginator && $paginator->hasPages())
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-4">
        <div class="small text-muted">
            Showing <strong>{{ $paginator->firstItem() }}</strong> to <strong>{{ $paginator->lastItem() }}</strong> of <strong>{{ $paginator->total() }}</strong> results
        </div>
        <div>
            {{ $paginator->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
