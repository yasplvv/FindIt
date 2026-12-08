@extends('layouts.dashboard')

@section('title', 'My Claims')
@section('page_title', 'My Claims')
@section('page_subtitle', 'Track ownership verification requests you have submitted')

@section('content')
<div class="saas-card">
    <div class="table-responsive">
        <table class="table table-saas mb-0">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Explanation</th>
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
                            <div class="fw-semibold text-dark">{{ $claim->report?->item_name ?? 'Unavailable' }}</div>
                            <small class="text-muted">{{ $claim->report?->location }}</small>
                        </td>
                        <td class="small">{{ $claim->report?->category?->name }}</td>
                        <td class="small text-muted" style="max-width: 260px;">
                            {{ Str::limit($claim->explanation, 75) }}
                        </td>
                        <td class="small text-muted">{{ $claim->created_at->format('M d, Y') }}</td>
                        <td><x-status-badge :value="$claim->status" /></td>
                        <td>
                            @if($claim->report)
                                <x-status-badge :value="$claim->report->status" />
                            @endif
                        </td>
                        <td class="text-end">
                            @if($claim->report)
                                <a href="{{ route('items.show', $claim->report) }}" class="btn btn-sm btn-light border">View Item</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-hand-index-thumb fs-3 d-block mb-2"></i>
                            You haven't submitted any ownership claims yet.
                            <div class="mt-2">
                                <a href="{{ route('items.browse', ['type' => 'FOUND']) }}" class="btn btn-findit-outline btn-sm">Browse Found Items</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-pagination :paginator="$claims" />
@endsection
