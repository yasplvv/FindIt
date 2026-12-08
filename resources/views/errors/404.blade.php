@extends('layouts.app')

@section('title', 'Not Found — FindIt')

@section('content')
<div class="container py-5 my-5 text-center">
    <div class="saas-card p-5 mx-auto" style="max-width: 540px;">
        <div class="stat-card-icon mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.8rem; background-color: #eff6ff; color: #2563eb;">
            <i class="bi bi-search"></i>
        </div>
        <h2 class="fw-bold mb-2" style="color: var(--findit-navy);">Page or Item Not Found (404)</h2>
        <p class="text-muted mb-4">The item or page you requested could not be found or is no longer active.</p>
        <a href="{{ route('items.browse') }}" class="btn btn-findit-primary">Browse Active Items</a>
    </div>
</div>
@endsection
