@extends('layouts.dashboard')

@section('title', 'Claim Details')
@section('page_title', 'Claim #' . $claim->id . ' Verification')
@section('page_subtitle', 'Compare claimant ownership evidence with the found item record')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.claims.index') }}" class="btn btn-findit-outline btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Claims
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8 d-grid gap-4">
        <!-- Claim Evidence Card -->
        <div class="saas-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="fw-bold mb-0" style="color: var(--findit-navy);">Claim Evidence</h5>
                    <x-status-badge :value="$claim->status" />
                </div>
                <small class="text-muted">Submitted {{ $claim->created_at->format('M d, Y · H:i') }}</small>
            </div>

            <div class="mb-4">
                <div class="small fw-semibold text-muted text-uppercase mb-1">Explanation of Ownership</div>
                <div class="p-3 rounded-3 bg-light">{{ $claim->explanation }}</div>
            </div>

            <div class="mb-4">
                <div class="small fw-semibold text-muted text-uppercase mb-1">Confidential Verification Details</div>
                <div class="p-3 rounded-3 border" style="background-color: #f8fafc;">{{ $claim->verification_details }}</div>
            </div>

            @if($claim->supporting_image)
                <div class="mb-4">
                    <div class="small fw-semibold text-muted text-uppercase mb-2">Supporting Photograph</div>
                    <img src="{{ $claim->supporting_image_url }}" alt="Supporting evidence" class="img-fluid rounded-3 border" style="max-height: 340px;">
                </div>
            @endif

            <!-- Internal Verification Note -->
            <form method="POST" action="{{ route('admin.claims.note', $claim) }}" class="pt-3 border-top">
                @csrf
                @method('PATCH')
                <label for="admin_note" class="form-label fw-semibold small">Internal Verification Note</label>
                <div class="input-group">
                    <input type="text" id="admin_note" name="admin_note" value="{{ old('admin_note', $claim->admin_note) }}" class="form-control" placeholder="Add internal verification remarks...">
                    <button type="submit" class="btn btn-findit-outline">Save Note</button>
                </div>
            </form>
        </div>

        <!-- Found Item Comparison -->
        @if($claim->report)
            <div class="saas-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Found Item Record (#{{ $claim->report->id }})</h6>
                    <a href="{{ route('admin.reports.show', $claim->report) }}" class="btn btn-sm btn-findit-outline">Open Report</a>
                </div>
                <div class="row g-3">
                    @if($claim->report->image)
                        <div class="col-md-4">
                            <img src="{{ $claim->report->image_url }}" alt="{{ $claim->report->item_name }}" class="img-fluid rounded-3 border">
                        </div>
                    @endif
                    <div class="{{ $claim->report->image ? 'col-md-8' : 'col-12' }}">
                        <div class="d-flex gap-2 mb-2">
                            <x-status-badge :value="$claim->report->type" />
                            <x-status-badge :value="$claim->report->status" />
                        </div>
                        <h6 class="fw-bold">{{ $claim->report->item_name }}</h6>
                        <p class="small text-muted mb-2">{{ $claim->report->description }}</p>
                        <div class="small">
                            <strong>Brand:</strong> {{ $claim->report->brand ?: 'N/A' }} &middot;
                            <strong>Color:</strong> {{ $claim->report->color }} &middot;
                            <strong>Found at:</strong> {{ $claim->report->location }}
                        </div>
                        @if($claim->report->additional_details)
                            <div class="small text-muted mt-2"><strong>Finder Notes:</strong> {{ $claim->report->additional_details }}</div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Competing Claims -->
        @if($otherClaims->isNotEmpty())
            <div class="saas-card p-4">
                <h6 class="fw-bold mb-3" style="color: var(--findit-navy);">Other Claims on This Item</h6>
                <div class="list-group list-group-flush">
                    @foreach($otherClaims as $other)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small">{{ $other->user?->name }} ({{ $other->user?->student_id }})</div>
                                <small class="text-muted">{{ Str::limit($other->explanation, 70) }}</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <x-status-badge :value="$other->status" />
                                <a href="{{ route('admin.claims.show', $other) }}" class="btn btn-sm btn-light border">View</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Claimant & Decision Panel -->
    <div class="col-lg-4 d-grid gap-4 align-content-start">
        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Claimant Information</h6>
            <div class="d-grid gap-2 small">
                <div><span class="text-muted">Full Name:</span> <strong>{{ $claim->user?->name }}</strong></div>
                <div><span class="text-muted">Student ID:</span> <strong>{{ $claim->user?->student_id }}</strong></div>
                <div><span class="text-muted">Class / Grade:</span> <strong>{{ $claim->user?->class_name }}</strong></div>
                <div><span class="text-muted">Email:</span> <strong>{{ $claim->user?->email }}</strong></div>
                @if($claim->reviewer)
                    <div class="pt-2 border-top"><span class="text-muted">Reviewed by:</span> <strong>{{ $claim->reviewer->name }}</strong></div>
                    <div><span class="text-muted">Reviewed at:</span> <strong>{{ $claim->reviewed_at?->format('M d, Y H:i') }}</strong></div>
                @endif
            </div>
        </div>

        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Verification Decision</h6>

            @if($claim->status === 'PENDING')
                <div class="d-grid gap-3">
                    <form method="POST" action="{{ route('admin.claims.approve', $claim) }}">
                        @csrf
                        @method('PATCH')
                        <textarea name="admin_note" rows="2" class="form-control form-control-sm mb-2" placeholder="Approval note (optional)..."></textarea>
                        <button type="submit" class="btn btn-success w-100 fw-semibold">
                            <i class="bi bi-patch-check me-1"></i> Approve Claim
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.claims.reject', $claim) }}">
                        @csrf
                        @method('PATCH')
                        <textarea name="admin_note" rows="2" class="form-control form-control-sm mb-2" placeholder="Rejection reason (internal note)..."></textarea>
                        <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
                            <i class="bi bi-x-circle me-1"></i> Reject Claim
                        </button>
                    </form>
                </div>
            @elseif($claim->status === 'APPROVED')
                <div class="alert alert-success border-0 small mb-3">
                    <i class="bi bi-check-circle-fill me-1"></i> This claim is approved.
                </div>
                @if($claim->report && $claim->report->status !== 'RETURNED')
                    <form method="POST" action="{{ route('admin.reports.return', $claim->report) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-findit-primary w-100">
                            <i class="bi bi-bag-check me-1"></i> Mark Item as Returned
                        </button>
                    </form>
                @else
                    <div class="text-center small text-success fw-semibold">
                        <i class="bi bi-bag-check-fill me-1"></i> Item Handover Completed
                    </div>
                @endif
            @else
                <div class="alert alert-danger border-0 small mb-0">
                    <i class="bi bi-x-circle-fill me-1"></i> This claim was rejected.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
