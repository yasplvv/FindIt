@extends('layouts.dashboard')

@section('title', 'Edit User Account')
@section('page_title', 'Edit User Account')
@section('page_subtitle', 'Modify account details and status for ' . $user->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="saas-card p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-0" style="color: var(--findit-navy);">{{ $user->name }}</h5>
                    <small class="text-muted text-capitalize">{{ $user->role }} Account &middot; Joined {{ $user->created_at->format('M d, Y') }}</small>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-findit-outline btn-sm">Back to Users</a>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="row g-3">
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

                <div class="col-md-6">
                    <label for="student_id" class="form-label fw-semibold small">Student ID / NIS</label>
                    <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $user->student_id) }}" class="form-control" {{ $user->isStudent() ? 'required' : '' }}>
                </div>

                <div class="col-md-6">
                    <label for="class_name" class="form-label fw-semibold small">Class / Grade</label>
                    <input type="text" id="class_name" name="class_name" value="{{ old('class_name', $user->class_name) }}" class="form-control" {{ $user->isStudent() ? 'required' : '' }}>
                </div>

                <div class="col-12">
                    <label for="is_active" class="form-label fw-semibold small">Account Status</label>
                    <select id="is_active" name="is_active" class="form-select">
                        <option value="1" @selected(old('is_active', $user->is_active ? '1' : '0') == '1')>Active (Can Sign In)</option>
                        <option value="0" @selected(old('is_active', $user->is_active ? '1' : '0') == '0')>Inactive (Suspended)</option>
                    </select>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-findit-outline">Cancel</a>
                    <button type="submit" class="btn btn-findit-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
