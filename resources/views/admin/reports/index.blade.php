@extends('layouts.dashboard')

@section('title', 'Report Management')
@section('page_title', 'Report Management')
@section('page_subtitle', 'Moderate, edit, approve, reject, mark returned, or archive item reports')

@section('content')
<div class="saas-card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="search" class="form-label small fw-semibold text-muted">Search Reports</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Item, location, brand, reporter...">
        </div>
        <div class="col-6 col-md-2">
            <label for="type" class="form-label small fw-semibold text-muted">Type</label>
            <select id="type" name="type" class="form-select">
                <option value="">All Types</option>
                <option value="LOST" @selected(request('type') === 'LOST')>Lost</option>
                <option value="FOUND" @selected(request('type') === 'FOUND')>Found</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label for="status" class="form-label small fw-semibold text-muted">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach(['PENDING', 'APPROVED', 'REJECTED', 'RETURNED', 'ARCHIVED'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="category" class="form-label small fw-semibold text-muted">Category</label>
            <select id="category" name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex justify-content-md-end gap-2">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-findit-outline btn-sm">Reset</a>
            <button type="submit" class="btn btn-findit-primary btn-sm px-3">Filter</button>
        </div>
    </form>
</div>

<div class="saas-card">
    <div class="table-responsive">
        <table class="table table-saas mb-0">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Reporter</th>
                    <th>Type</th>
                    <th>Location &amp; Date</th>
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
                            <small class="text-muted">{{ $report->category?->name }} &middot; {{ $report->color }}</small>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $report->user?->name }}</div>
                            <small class="text-muted">{{ $report->user?->student_id ?? 'Staff' }}</small>
                        </td>
                        <td><x-status-badge :value="$report->type" /></td>
                        <td class="small text-muted">
                            <div>{{ $report->location }}</div>
                            <div>{{ $report->report_date?->format('M d, Y') }}</div>
                        </td>
                        <td><x-status-badge :value="$report->status" /></td>
                        <td><span class="badge bg-light text-dark border rounded-pill">{{ $report->claims_count }}</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-findit-outline py-1 px-2">Details</a>
                                <a href="{{ route('admin.reports.edit', $report) }}" class="btn btn-sm btn-light border py-1 px-2" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">No reports matched your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-pagination :paginator="$reports" />
@endsection
