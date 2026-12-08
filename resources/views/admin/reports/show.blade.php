@extends('layouts.dashboard')

@section('title', 'Admin Report Details')
@section('page_title', 'Report #' . $report->id . ' Details')
@section('page_subtitle', 'Full administrative moderation and handover controls')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.reports.index') }}" class="btn btn-findit-outline btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Reports
    </a>
    <a href="{{ route('admin.reports.edit', $report) }}" class="btn btn-findit-primary btn-sm">
        <i class="bi bi-pencil me-1"></i> Edit Report
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="saas-card p-4 mb-4">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <x-status-badge :value="$report->type" />
                <x-status-badge :value="$report->status" />
                <span class="badge bg-light text-dark border">{{ $report->category?->name }}</span>
            </div>

            <h3 class="fw-bold mb-3" style="color: var(--findit-navy);">{{ $report->item_name }}</h3>

            @if($report->image)
                <div class="mb-4 rounded-3 overflow-hidden border bg-light text-center">
                    <img src="{{ $report->image_url }}" alt="{{ $report->item_name }}" class="img-fluid" style="max-height: 360px;">
                </div>
            @endif

            <p class="text-secondary mb-4">{{ $report->description }}</p>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Location</small>
                        <strong>{{ $report->location }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Report Date</small>
                        <strong>{{ $report->report_date?->format('F d, Y') }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Brand</small>
                        <strong>{{ $report->brand ?: 'Not specified' }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Color</small>
                        <strong>{{ $report->color }}</strong>
                    </div>
                </div>
            </div>

            @if($report->additional_details)
                <div class="p-3 border rounded-3 bg-light mb-3">
                    <small class="text-muted fw-semibold d-block mb-1">Additional Details</small>
                    <div class="small">{{ $report->additional_details }}</div>
                </div>
            @endif

            @if($report->admin_note)
                <div class="p-3 border border-primary-subtle rounded-3" style="background-color: var(--findit-royal-soft);">
                    <small class="text-primary fw-semibold d-block mb-1">Internal Admin Note</small>
                    <div class="small text-dark">{{ $report->admin_note }}</div>
                </div>
            @endif
        </div>

        <!-- Associated Claims -->
        <div class="saas-card">
            <div class="p-3 p-md-4 border-bottom">
                <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Submitted Claims ({{ $report->claims->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-saas mb-0">
                    <thead>
                        <tr>
                            <th>Claimant</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($report->claims as $claim)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $claim->user?->name }}</div>
                                    <small class="text-muted">{{ $claim->user?->student_id }} &middot; {{ $claim->user?->class_name }}</small>
                                </td>
                                <td><x-status-badge :value="$claim->status" /></td>
                                <td class="small text-muted">{{ $claim->created_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.claims.show', $claim) }}" class="btn btn-sm btn-findit-outline">Inspect Claim</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">No claims submitted for this report.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Reporter Info & Moderation Actions -->
    <div class="col-lg-4 d-grid gap-4 align-content-start">
        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Reporter Information</h6>
            <div class="d-grid gap-2 small">
                <div><span class="text-muted">Name:</span> <strong>{{ $report->user?->name }}</strong></div>
                <div><span class="text-muted">Student ID:</span> <strong>{{ $report->user?->student_id ?? 'N/A' }}</strong></div>
                <div><span class="text-muted">Class:</span> <strong>{{ $report->user?->class_name ?? 'N/A' }}</strong></div>
                <div><span class="text-muted">Email:</span> <strong>{{ $report->user?->email }}</strong></div>
                <div><span class="text-muted">Submitted:</span> <strong>{{ $report->created_at->format('M d, Y H:i') }}</strong></div>
                @if($report->approver)
                    <div><span class="text-muted">Reviewed by:</span> <strong>{{ $report->approver->name }}</strong></div>
                @endif
            </div>
        </div>

        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Moderation Actions</h6>

            <div class="d-grid gap-3">
                @if($report->status !== 'APPROVED')
                    <form method="POST" action="{{ route('admin.reports.approve', $report) }}">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" class="form-control form-control-sm mb-2" placeholder="Optional approval note...">
                        <button type="submit" class="btn btn-success w-100 fw-semibold">
                            <i class="bi bi-check-circle me-1"></i> Approve Report
                        </button>
                    </form>
                @endif

                @if($report->status !== 'REJECTED')
                    <form method="POST" action="{{ route('admin.reports.reject', $report) }}">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" class="form-control form-control-sm mb-2" placeholder="Reason for rejection (internal)...">
                        <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
                            <i class="bi bi-x-circle me-1"></i> Reject Report
                        </button>
                    </form>
                @endif

                @if($report->status !== 'RETURNED')
                    <form method="POST" action="{{ route('admin.reports.return', $report) }}">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" class="form-control form-control-sm mb-2" placeholder="Handover note (optional)...">
                        <button type="submit" class="btn btn-findit-primary w-100">
                            <i class="bi bi-bag-check me-1"></i> Mark Item as Returned
                        </button>
                    </form>
                @endif

                @if($report->status !== 'ARCHIVED')
                    <form method="POST" action="{{ route('admin.reports.archive', $report) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-findit-outline w-100">
                            <i class="bi bi-archive me-1"></i> Archive Report
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
