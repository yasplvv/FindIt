@extends('layouts.dashboard')

@section('title', 'My Profile')
@section('page_title', 'My Profile')
@section('page_subtitle', 'Manage your student account details and password')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="saas-card p-4 text-center">
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold text-white fs-2" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--findit-navy), var(--findit-royal));">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1" style="color: var(--findit-navy);">{{ $user->name }}</h5>
            <div class="small text-muted mb-3">{{ $user->email }}</div>

            <div class="d-grid gap-2 text-start small bg-light p-3 rounded-3">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Student ID / NIS</span>
                    <span class="fw-semibold text-dark">{{ $user->student_id }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Class / Grade</span>
                    <span class="fw-semibold text-dark">{{ $user->class_name }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Registered</span>
                    <span class="fw-semibold text-dark">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 d-grid gap-4">
        <!-- Edit Profile -->
        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Profile Information</h6>
            <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold small">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="student_id" class="form-label fw-semibold small">Student ID / NIS</label>
                    <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $user->student_id) }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="class_name" class="form-label fw-semibold small">Class / Grade</label>
                    <input type="text" id="class_name" name="class_name" value="{{ old('class_name', $user->class_name) }}" class="form-control" required>
                </div>

                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-findit-primary">Update Profile</button>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Change Password</h6>
            <form method="POST" action="{{ route('profile.password') }}" class="row g-3">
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
