@extends('layouts.app')

@section('title', 'Access Denied — FindIt')

@section('content')
<div class="container py-5 my-5 text-center">
    <div class="saas-card p-5 mx-auto" style="max-width: 540px;">
        <div class="stat-card-icon mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.8rem; background-color: #fee2e2; color: #dc2626;">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h2 class="fw-bold mb-2" style="color: var(--findit-navy);">Access Denied (403)</h2>
        <p class="text-muted mb-4">You do not have permission to access this resource.</p>
        <a href="{{ route('landing') }}" class="btn btn-findit-primary">Return Home</a>
    </div>
</div>
@endsection
