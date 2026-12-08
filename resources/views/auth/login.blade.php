@extends('layouts.app')

@section('title', 'Sign In — FindIt')

@section('content')
<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="saas-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="brand-logo-mark mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.35rem;">
                            <i class="bi bi-search-heart"></i>
                        </span>
                        <h3 class="fw-bold mb-1" style="color: var(--findit-navy);">Welcome Back</h3>
                        <p class="text-muted small mb-0">Sign in to your FindIt school account</p>
                    </div>

                    <x-alert />

                    <form method="POST" action="{{ route('login.attempt') }}" class="d-grid gap-3">
                        @csrf

                        <div>
                            <label for="email" class="form-label fw-semibold small">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control border-start-0 @error('email') is-invalid @enderror" placeholder="name@student.sch.id" required autofocus>
                            </div>
                        </div>

                        <div>
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-findit-primary py-2 mt-1">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small text-muted">
                        Don't have a student account yet?
                        <a href="{{ route('register') }}" class="fw-semibold text-primary">Register here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
