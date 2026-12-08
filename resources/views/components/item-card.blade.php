@props(['report'])

<div class="saas-card saas-card-hover h-100 d-flex flex-column overflow-hidden">
    <div class="item-card-media">
        @if($report->image)
            <img src="{{ $report->image_url }}" alt="{{ $report->item_name }}">
        @else
            <div class="item-placeholder-art">
                <i class="bi {{ $report->category?->icon ?: 'bi-box-seam' }} mb-2"></i>
                <span class="small fw-medium text-muted">{{ $report->category?->name ?? 'School Item' }}</span>
            </div>
        @endif

        <div class="position-absolute top-0 start-0 p-2 d-flex gap-1 flex-wrap">
            <x-status-badge :value="$report->type" />
        </div>
        <div class="position-absolute top-0 end-0 p-2">
            <x-status-badge :value="$report->status" />
        </div>
    </div>

    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="small text-primary fw-semibold mb-1 d-flex align-items-center gap-1">
            <i class="bi {{ $report->category?->icon ?: 'bi-tag' }}"></i>
            <span>{{ $report->category?->name ?? 'Uncategorized' }}</span>
        </div>

        <h6 class="fw-bold mb-2 text-truncate" style="color: var(--findit-navy);" title="{{ $report->item_name }}">
            {{ $report->item_name }}
        </h6>

        <p class="small text-muted mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
            {{ $report->description }}
        </p>

        <div class="d-grid gap-1 small text-muted mb-3 pt-2 border-top">
            <div class="d-flex align-items-center gap-2 text-truncate">
                <i class="bi bi-geo-alt text-primary"></i>
                <span class="text-truncate">{{ $report->location }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-calendar3 text-primary"></i>
                <span>{{ $report->report_date?->format('M d, Y') }}</span>
            </div>
        </div>

        <a href="{{ route('items.show', $report) }}" class="btn btn-findit-outline btn-sm w-100">
            View Details <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>
