@extends('layouts.app')

@section('title', 'Student Registration — FindIt')

@section('content')
<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-6">
                <div class="saas-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="brand-logo-mark mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.35rem;">
                            <i class="bi bi-person-plus"></i>
                        </span>
                        <h3 class="fw-bold mb-1" style="color: var(--findit-navy);">Create Student Account</h3>
                        <p class="text-muted small mb-0">Join FindIt to report and claim lost school belongings</p>
                    </div>

                    <x-alert />

                    <form method="POST" action="{{ route('register.store') }}" class="row g-3">
                        @csrf

                        <div class="col-12">
                            <label for="name" class="form-label fw-semibold small">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g., Alya Putri Pratama" required autofocus>
                        </div>

                        <div class="col-md-6">
                            <label for="student_id" class="form-label fw-semibold small">Student ID / NIS</label>
                            <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}" class="form-control @error('student_id') is-invalid @enderror" placeholder="e.g., 20260199" required>
                        </div>

                        <div class="col-md-6">
                            <label for="class_name" class="form-label fw-semibold small">Class / Grade</label>
                            <input type="text" id="class_name" name="class_name" value="{{ old('class_name') }}" class="form-control @error('class_name') is-invalid @enderror" placeholder="e.g., 11-IPA-1" required>
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label fw-semibold small">School Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="e.g., student@student.sch.id" required>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters" required>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold small">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-findit-primary w-100 py-2">
                                <i class="bi bi-check2-circle me-1"></i> Create Student Account
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small text-muted">
                        Already registered?
                        <a href="{{ route('login') }}" class="fw-semibold text-primary">Sign in instead</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
