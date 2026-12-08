@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('page_title', 'Admin Dashboard')
@section('page_subtitle', 'Campus lost & found analytics, moderation queue, and activity overview')

@section('content')
    <!-- 7 Statistic Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-3">
            <x-stat-card title="Total Students" :value="$stats['total_students']" icon="bi-people-fill" color="navy" />
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <x-stat-card title="Total Reports" :value="$stats['total_reports']" icon="bi-clipboard2-data-fill" color="primary" />
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <x-stat-card title="Lost Items" :value="$stats['lost_items']" icon="bi-exclamation-circle-fill" color="danger" />
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <x-stat-card title="Found Items" :value="$stats['found_items']" icon="bi-box-seam-fill" color="success" />
        </div>
        <div class="col-6 col-md-4 col-xl-4">
            <x-stat-card title="Pending Reports" :value="$stats['pending_reports']" icon="bi-hourglass-split" color="warning" subtitle="Awaiting moderation" />
        </div>
        <div class="col-6 col-md-4 col-xl-4">
            <x-stat-card title="Pending Claims" :value="$stats['pending_claims']" icon="bi-shield-exclamation" color="info" subtitle="Awaiting ownership review" />
        </div>
        <div class="col-12 col-md-4 col-xl-4">
            <x-stat-card title="Returned Items" :value="$stats['returned_items']" icon="bi-bag-check-fill" color="success" subtitle="Completed handovers" />
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="saas-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Monthly Report Statistics</h6>
                        <small class="text-muted">Lost vs Found submissions over the past 6 months</small>
                    </div>
                </div>
                <div style="height: 290px;">
                    <canvas id="monthlyReportsChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="saas-card p-4 h-100">
                <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Lost vs Found Comparison</h6>
                <small class="text-muted d-block mb-3">Overall distribution of all reports</small>
                <div style="height: 290px;">
                    <canvas id="lostVsFoundChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="saas-card p-4 h-100">
                <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Most Frequently Reported Categories</h6>
                <small class="text-muted d-block mb-3">Top categories by report volume</small>
                <div style="height: 280px;">
                    <canvas id="categoriesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="saas-card p-4 h-100">
                <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Claim Approval Statistics</h6>
                <small class="text-muted d-block mb-3">Verification outcomes across all submitted claims</small>
                <div style="height: 280px;">
                    <canvas id="claimsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Tables -->
    <div class="row g-4 mb-4">
        <!-- Recent Reports -->
        <div class="col-lg-6">
            <div class="saas-card h-100">
                <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Recent Reports</h6>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-findit-outline btn-sm">Manage Reports</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-saas mb-0">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentReports as $report)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $report->item_name }}</div>
                                        <small class="text-muted">{{ $report->user?->name }} &middot; {{ $report->category?->name }}</small>
                                    </td>
                                    <td><x-status-badge :value="$report->type" /></td>
                                    <td><x-status-badge :value="$report->status" /></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-light border">Review</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">No reports yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Claims -->
        <div class="col-lg-6">
            <div class="saas-card h-100">
                <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Recent Claims</h6>
                    <a href="{{ route('admin.claims.index') }}" class="btn btn-findit-outline btn-sm">Manage Claims</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-saas mb-0">
                        <thead>
                            <tr>
                                <th>Item &amp; Claimant</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentClaims as $claim)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $claim->report?->item_name }}</div>
                                        <small class="text-muted">By {{ $claim->user?->name }} ({{ $claim->user?->student_id }})</small>
                                    </td>
                                    <td><x-status-badge :value="$claim->status" /></td>
                                    <td class="small text-muted">{{ $claim->created_at->diffForHumans() }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.claims.show', $claim) }}" class="btn btn-sm btn-light border">Inspect</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">No claims yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Students & Recent Activities -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="saas-card h-100">
                <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Latest Student Registrations</h6>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-findit-outline btn-sm">All Users</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-saas mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestUsers as $student)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $student->name }}</div>
                                        <small class="text-muted">{{ $student->student_id }} &middot; {{ $student->email }}</small>
                                    </td>
                                    <td class="small">{{ $student->class_name }}</td>
                                    <td><x-status-badge :value="$student->is_active ? 'ACTIVE' : 'INACTIVE'" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No students registered.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="saas-card h-100">
                <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Recent Admin Activities</h6>
                    <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-findit-outline btn-sm">Full Log</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($recentActivities as $log)
                        <div class="list-group-item px-3 px-md-4 py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-light text-primary border fw-semibold" style="font-size: 0.72rem;">{{ $log->action }}</span>
                                <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="small text-dark">{{ $log->description }}</div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">No activity recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const chartData = @json($chartData);
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#64748b';

    new Chart(document.getElementById('monthlyReportsChart'), {
        type: 'bar',
        data: {
            labels: chartData.monthly.labels,
            datasets: [
                {
                    label: 'Lost Reports',
                    data: chartData.monthly.lost,
                    backgroundColor: 'rgba(239, 68, 68, 0.85)',
                    borderRadius: 6
                },
                {
                    label: 'Found Reports',
                    data: chartData.monthly.found,
                    backgroundColor: 'rgba(37, 99, 235, 0.9)',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('lostVsFoundChart'), {
        type: 'doughnut',
        data: {
            labels: chartData.lostVsFound.labels,
            datasets: [{
                data: chartData.lostVsFound.data,
                backgroundColor: ['#ef4444', '#2563eb'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '64%',
            plugins: { legend: { position: 'bottom' } }
        }
    });

    new Chart(document.getElementById('categoriesChart'), {
        type: 'bar',
        data: {
            labels: chartData.categories.labels,
            datasets: [{
                label: 'Reports',
                data: chartData.categories.data,
                backgroundColor: '#172554',
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0 } },
                y: { grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('claimsChart'), {
        type: 'pie',
        data: {
            labels: chartData.claims.labels,
            datasets: [{
                data: chartData.claims.data,
                backgroundColor: ['#f59e0b', '#10b981', '#e11d48'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
@endpush
