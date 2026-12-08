@extends('layouts.dashboard')

@section('title', 'My Reports')
@section('page_title', 'My Reports')
@section('page_subtitle', 'Track and manage all lost and found reports you have submitted')

@section('content')
<div class="saas-card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('reports.my') }}" class="row g-3 align-items-end">
        <div class="col-sm-4 col-md-3">
            <label for="type" class="form-label small fw-semibold text-muted">Report Type</label>
            <select id="type" name="type" class="form-select">
                <option value="">All Types</option>
                <option value="LOST" @selected(request('type') === 'LOST')>Lost</option>
                <option value="FOUND" @selected(request('type') === 'FOUND')>Found</option>
            </select>
        </div>
        <div class="col-sm-4 col-md-3">
            <label for="status" class="form-label small fw-semibold text-muted">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach(['PENDING', 'APPROVED', 'REJECTED', 'RETURNED', 'ARCHIVED'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-4 col-md-6 d-flex justify-content-md-end gap-2">
            <a href="{{ route('reports.my') }}" class="btn btn-findit-outline btn-sm">Reset</a>
            <button type="submit" class="btn btn-findit-primary btn-sm px-3">Filter</button>
            <a href="{{ route('reports.lost.create') }}" class="btn btn-findit-navy btn-sm">+ New Report</a>
        </div>
    </form>
</div>

<div class="saas-card">
    <div class="table-responsive">
        <table class="table table-saas mb-0">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Claims</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">{{ $report->item_name }}</div>
                            <small class="text-muted">{{ $report->color }}{{ $report->brand ? ' · ' . $report->brand : '' }}</small>
                        </td>
                        <td><x-status-badge :value="$report->type" /></td>
                        <td class="small">{{ $report->category?->name }}</td>
                        <td class="small text-muted">{{ $report->location }}</td>
                        <td class="small text-muted">{{ $report->report_date?->format('M d, Y') }}</td>
                        <td><x-status-badge :value="$report->status" /></td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill">{{ $report->claims_count }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('items.show', $report) }}" class="btn btn-sm btn-light border" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(!in_array($report->status, ['RETURNED', 'ARCHIVED'], true))
                                    <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-light border" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('Delete this report permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            No reports found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-pagination :paginator="$reports" />
@endsection
