@extends('layouts.dashboard')

@section('title', 'Claim Management')
@section('page_title', 'Claim Verification Queue')
@section('page_subtitle', 'Review student ownership claims, inspect proof, and approve handovers')

@section('content')
<div class="saas-card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('admin.claims.index') }}" class="row g-3 align-items-end">
        <div class="col-md-6">
            <label for="search" class="form-label small fw-semibold text-muted">Search Claims</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Item name, student name, Student ID...">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label small fw-semibold text-muted">Claim Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="PENDING" @selected(request('status') === 'PENDING')>Pending</option>
                <option value="APPROVED" @selected(request('status') === 'APPROVED')>Approved</option>
                <option value="REJECTED" @selected(request('status') === 'REJECTED')>Rejected</option>
            </select>
        </div>
        <div class="col-md-3 d-flex justify-content-md-end gap-2">
            <a href="{{ route('admin.claims.index') }}" class="btn btn-findit-outline btn-sm">Reset</a>
            <button type="submit" class="btn btn-findit-primary btn-sm px-4">Filter</button>
        </div>
    </form>
</div>

<div class="saas-card">
    <div class="table-responsive">
        <table class="table table-saas mb-0">
            <thead>
                <tr>
                    <th>Claimed Item</th>
                    <th>Claimant</th>
                    <th>Submitted</th>
                    <th>Claim Status</th>
                    <th>Item Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($claims as $claim)
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">{{ $claim->report?->item_name }}</div>
                            <small class="text-muted">{{ $claim->report?->category?->name }} &middot; {{ $claim->report?->location }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold small">{{ $claim->user?->name }}</div>
                            <small class="text-muted">{{ $claim->user?->student_id }} &middot; {{ $claim->user?->class_name }}</small>
                        </td>
                        <td class="small text-muted">{{ $claim->created_at->format('M d, Y H:i') }}</td>
                        <td><x-status-badge :value="$claim->status" /></td>
                        <td>
                            @if($claim->report)
                                <x-status-badge :value="$claim->report->status" />
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.claims.show', $claim) }}" class="btn btn-sm btn-findit-primary py-1 px-3">
                                Review Evidence
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">No claims found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-pagination :paginator="$claims" />
@endsection
