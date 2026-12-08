@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.app')

@section('title', $report->item_name . ' — FindIt')
@section('page_title', 'Item Details')
@section('page_subtitle', 'Verified campus item specification and status')

@section('content')
<div class="{{ auth()->check() ? '' : 'container py-4 py-md-5' }}">
    @guest
        <div class="mb-3">
            <x-alert />
        </div>
    @endguest

    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('items.browse') }}" class="btn btn-findit-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Catalog
        </a>
        @if($isOwner && !in_array($report->status, ['RETURNED', 'ARCHIVED'], true))
            <a href="{{ route('reports.edit', $report) }}" class="btn btn-findit-outline btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit My Report
            </a>
        @endif
    </div>

    <div class="saas-card overflow-hidden">
        <div class="row g-0">
            <!-- Item Photo -->
            <div class="col-lg-5 bg-light d-flex align-items-center justify-content-center" style="min-height: 360px;">
                @if($report->image)
                    <img src="{{ $report->image_url }}" alt="{{ $report->item_name }}" class="w-100 h-100" style="object-fit: cover; max-height: 520px;">
                @else
                    <div class="item-placeholder-art p-5 text-center">
                        <i class="bi {{ $report->category?->icon ?: 'bi-box-seam' }} mb-3" style="font-size: 4.5rem;"></i>
                        <div class="fw-semibold" style="color: var(--findit-navy);">No Photograph Uploaded</div>
                        <small class="text-muted">{{ $report->category?->name }}</small>
                    </div>
                @endif
            </div>

            <!-- Item Details -->
            <div class="col-lg-7 p-4 p-md-5 d-flex flex-column">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <x-status-badge :value="$report->type" />
                    <x-status-badge :value="$report->status" />
                    <span class="badge rounded-pill bg-light text-dark border px-3 py-1 fw-medium">
                        <i class="bi {{ $report->category?->icon ?: 'bi-tag' }} me-1 text-primary"></i>
                        {{ $report->category?->name ?? 'General' }}
                    </span>
                </div>

                <h2 class="fw-bold mb-3" style="color: var(--findit-navy);">{{ $report->item_name }}</h2>

                <p class="text-secondary mb-4">{{ $report->description }}</p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="small text-muted fw-semibold mb-1"><i class="bi bi-geo-alt text-primary me-1"></i> {{ $report->type === 'LOST' ? 'Last Seen Location' : 'Found Location' }}</div>
                            <div class="fw-semibold text-dark">{{ $report->location }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="small text-muted fw-semibold mb-1"><i class="bi bi-calendar3 text-primary me-1"></i> {{ $report->type === 'LOST' ? 'Date Lost' : 'Date Found' }}</div>
                            <div class="fw-semibold text-dark">{{ $report->report_date?->format('F d, Y') }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="small text-muted fw-semibold mb-1"><i class="bi bi-award text-primary me-1"></i> Brand</div>
                            <div class="fw-semibold text-dark">{{ $report->brand ?: 'Not specified' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="small text-muted fw-semibold mb-1"><i class="bi bi-palette text-primary me-1"></i> Color</div>
                            <div class="fw-semibold text-dark">{{ $report->color ?: 'Not specified' }}</div>
                        </div>
                    </div>
                </div>

                @if($report->additional_details)
                    <div class="p-3 rounded-3 border mb-4" style="background-color: #f8fafc;">
                        <div class="small fw-semibold text-muted mb-1">Additional Details / Notes</div>
                        <div class="small text-dark">{{ $report->additional_details }}</div>
                    </div>
                @endif

                <div class="small text-muted mb-4">
                    <i class="bi bi-shield-lock me-1 text-primary"></i>
                    Reporter identity and contact details are kept private for campus safety. All handovers are coordinated through Student Affairs.
                </div>

                <!-- Contextual Action Area -->
                <div class="mt-auto pt-3 border-top">
                    @if($report->type === 'FOUND')
                        @if($report->status === 'RETURNED')
                            <div class="alert alert-success border-0 mb-0">
                                <i class="bi bi-bag-check-fill me-2"></i>This item has already been returned to its rightful owner.
                            </div>
                        @elseif(!$isClaimable)
                            <div class="alert alert-info border-0 mb-0">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                @if($report->hasApprovedClaim())
                                    An ownership claim has already been approved for this item.
                                @else
                                    This report is currently not open for claims.
                                @endif
                            </div>
                        @elseif(!auth()->check())
                            <a href="{{ route('login') }}" class="btn btn-findit-primary">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Claim This Item
                            </a>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-findit-navy">
                                <i class="bi bi-sliders me-1"></i> Manage in Admin Panel
                            </a>
                        @elseif($isOwner)
                            <div class="alert alert-light border mb-0 small text-muted">
                                <i class="bi bi-check2-circle me-1 text-primary"></i> You submitted this found report. Student Affairs will notify you when an owner claims it.
                            </div>
                        @elseif($existingClaim && in_array($existingClaim->status, ['PENDING', 'APPROVED'], true))
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 rounded-3 bg-light border">
                                <div>
                                    <span class="small fw-semibold text-dark me-2">Your Claim Status:</span>
                                    <x-status-badge :value="$existingClaim->status" />
                                </div>
                                <a href="{{ route('claims.my') }}" class="btn btn-findit-outline btn-sm">Track My Claims</a>
                            </div>
                        @else
                            <a href="{{ route('claims.create', $report) }}" class="btn btn-findit-primary btn-lg">
                                <i class="bi bi-hand-index-thumb me-2"></i>Claim This Item
                            </a>
                        @endif
                    @else
                        <!-- LOST ITEM ACTIONS -->
                        @if($report->status === 'RETURNED')
                            <div class="alert alert-success border-0 mb-0">
                                <i class="bi bi-bag-check-fill me-2"></i>Great news! This lost item has been marked as returned.
                            </div>
                        @elseif(!auth()->check())
                            <a href="{{ route('login') }}" class="btn btn-findit-primary">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In if You Found This Item
                            </a>
                        @elseif(auth()->user()->isStudent() && !$isOwner && $report->status === 'APPROVED')
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded-3" style="background-color: var(--findit-royal-soft);">
                                <div class="small">
                                    <div class="fw-bold" style="color: var(--findit-navy);">Did you find this item?</div>
                                    <div class="text-muted">Submit a found report so Student Affairs can safely notify the owner.</div>
                                </div>
                                <a href="{{ route('reports.found.create', ['matched_report' => $report->id]) }}" class="btn btn-findit-primary">
                                    <i class="bi bi-box-seam me-1"></i> I Found This Item
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
