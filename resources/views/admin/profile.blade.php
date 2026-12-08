@extends('layouts.dashboard')

@section('title', 'Admin Profile')
@section('page_title', 'Admin Profile')
@section('page_subtitle', 'Update your administrator account information and password')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="saas-card p-4 text-center">
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold text-white fs-2" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--findit-navy), var(--findit-royal));">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1" style="color: var(--findit-navy);">{{ $user->name }}</h5>
            <div class="small text-muted mb-2">{{ $user->email }}</div>
            <span class="badge bg-dark rounded-pill px-3 py-1">ADMINISTRATOR</span>
            <div class="small text-muted mt-3 pt-3 border-top">
                Account since {{ $user->created_at->format('M d, Y') }}
            </div>
        </div>
    </div>

    <div class="col-lg-8 d-grid gap-4">
        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Account Information</h6>
            <form method="POST" action="{{ route('admin.profile.update') }}" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold small">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                </div>

                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-findit-primary">Update Profile</button>
                </div>
            </form>
        </div>

        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Change Password</h6>
            <form method="POST" action="{{ route('admin.profile.password') }}" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-12">
                    <label for="current_password" class="form-label fw-semibold small">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label fw-semibold small">New Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label fw-semibold small">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>

                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-findit-navy">Change Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
