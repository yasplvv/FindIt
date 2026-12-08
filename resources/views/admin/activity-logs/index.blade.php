@extends('layouts.dashboard')

@section('title', 'Activity Logs')
@section('page_title', 'Admin Activity Logs')
@section('page_subtitle', 'Audit trail of administrative actions across reports, claims, users, and categories')

@section('content')
<div class="saas-card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small fw-semibold text-muted">Search Logs</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Description, action, admin name...">
        </div>
        <div class="col-md-4">
            <label for="action" class="form-label small fw-semibold text-muted">Action Type</label>
            <select id="action" name="action" class="form-select">
                <option value="">All Actions</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex justify-content-md-end gap-2">
            <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-findit-outline btn-sm">Reset</a>
            <button type="submit" class="btn btn-findit-primary btn-sm px-4">Filter</button>
        </div>
    </form>
</div>

<div class="saas-card">
    <div class="table-responsive">
        <table class="table table-saas mb-0">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Administrator</th>
                    <th>Action</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="small text-muted text-nowrap">
                            {{ $log->created_at->format('M d, Y · H:i:s') }}
                        </td>
                        <td class="small fw-semibold">
                            {{ $log->user?->name ?? 'System' }}
                        </td>
                        <td>
                            <span class="badge bg-light text-primary border fw-semibold">{{ $log->action }}</span>
                        </td>
                        <td class="small text-dark">{{ $log->description }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-5 text-muted">No activity logs recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-pagination :paginator="$logs" />
@endsection
