@extends('layouts.dashboard')

@section('title', 'Student Dashboard')
@section('page_title', 'Student Dashboard')
@section('page_subtitle', 'Track your reports, claims, and campus item updates')

@section('content')
    <!-- Welcome Banner + Quick Actions -->
    <div class="saas-card p-4 mb-4 border-0 text-white" style="background: linear-gradient(135deg, #172554 0%, #2563eb 100%);">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 mb-2">
                    <i class="bi bi-mortarboard me-1"></i> {{ $user->class_name ?? 'Student' }} &middot; ID {{ $user->student_id }}
                </span>
                <h3 class="fw-bold mb-1">Welcome back, {{ $user->name }}!</h3>
                <p class="text-white-50 mb-0 small">
                    Need to report a missing belonging or log an item you found on campus? Use the quick actions below.
                </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('reports.lost.create') }}" class="btn btn-light fw-semibold" style="color: var(--findit-navy); border-radius: 0.65rem;">
                    <i class="bi bi-exclamation-circle me-1 text-danger"></i> Report Lost Item
                </a>
                <a href="{{ route('reports.found.create') }}" class="btn btn-info text-white fw-semibold" style="background-color: rgba(255,255,255,0.18); border-color: rgba(255,255,255,0.3); border-radius: 0.65rem;">
                    <i class="bi bi-box-seam me-1"></i> Report Found Item
                </a>
                <a href="{{ route('items.browse') }}" class="btn btn-outline-light fw-semibold" style="border-radius: 0.65rem;">
                    <i class="bi bi-compass me-1"></i> Browse Items
                </a>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <x-stat-card title="Total Lost Reports" :value="$stats['lost_reports']" icon="bi-exclamation-circle-fill" color="danger" subtitle="Submitted by you" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card title="Total Found Reports" :value="$stats['found_reports']" icon="bi-box-seam-fill" color="success" subtitle="Items you turned in" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card title="Active Reports" :value="$stats['active_reports']" icon="bi-lightning-charge-fill" color="primary" subtitle="Pending & approved" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card title="Pending Claims" :value="$stats['pending_claims']" icon="bi-hourglass-split" color="warning" subtitle="Awaiting verification" />
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Reports -->
        <div class="col-lg-7">
            <div class="saas-card h-100">
                <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Recent Reports</h6>
                        <small class="text-muted">Your latest lost and found submissions</small>
                    </div>
                    <a href="{{ route('reports.my') }}" class="btn btn-findit-outline btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-saas mb-0">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentReports as $report)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $report->item_name }}</div>
                                        <small class="text-muted">{{ $report->category?->name }} &middot; {{ $report->location }}</small>
                                    </td>
                                    <td><x-status-badge :value="$report->type" /></td>
                                    <td><x-status-badge :value="$report->status" /></td>
                                    <td class="small text-muted">{{ $report->report_date?->format('M d, Y') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('items.show', $report) }}" class="btn btn-sm btn-light border">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        You haven't submitted any reports yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Notifications -->
        <div class="col-lg-5">
            <div class="saas-card h-100 d-flex flex-column">
                <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Recent Notifications</h6>
                        <small class="text-muted">Updates on reports and claims</small>
                    </div>
                    <a href="{{ route('notifications.index') }}" class="btn btn-findit-outline btn-sm">History</a>
                </div>
                <div class="list-group list-group-flush flex-grow-1">
                    @forelse($recentNotifications as $notif)
                        <div class="list-group-item px-3 px-md-4 py-3 {{ $notif->is_read ? '' : 'bg-light' }}">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <span class="fw-semibold small" style="color: var(--findit-navy);">{{ $notif->title }}</span>
                                @if(!$notif->is_read)
                                    <span class="badge bg-primary rounded-pill" style="font-size: 0.65rem;">Unread</span>
                                @endif
                            </div>
                            <p class="small text-muted mb-1">{{ $notif->message }}</p>
                            <small class="text-muted" style="font-size: 0.74rem;">{{ $notif->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <div class="p-5 text-center text-muted my-auto">
                            <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                            No notifications yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
