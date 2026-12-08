@extends('layouts.app')

@section('title', 'FindIt — Lost Something? Let\'s Find It.')

@section('content')
    <div class="container mt-3">
        <x-alert />
    </div>

    <!-- Hero Section -->
    <section class="hero-section py-5 py-lg-6">
        <div class="container py-4 position-relative" style="z-index: 1;">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">
                        <i class="bi bi-shield-check text-info"></i>
                        <span class="small fw-medium">Official School Lost &amp; Found Platform</span>
                    </div>

                    <h1 class="display-4 fw-bold lh-sm mb-3">
                        Lost Something? <span class="text-info">Let's Find It.</span>
                    </h1>
                    <p class="lead text-white-50 mb-4" style="max-width: 580px;">
                        FindIt helps students and school staff report misplaced belongings, catalog found items, search campus listings in real time, and verify ownership claims securely through Student Affairs.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}" class="btn btn-findit-primary btn-lg px-4">
                                <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-findit-primary btn-lg px-4">
                                <i class="bi bi-rocket-takeoff me-2"></i>Get Started
                            </a>
                        @endauth
                        <a href="{{ route('items.browse') }}" class="btn btn-light btn-lg px-4 fw-semibold" style="color: var(--findit-navy); border-radius: 0.65rem;">
                            <i class="bi bi-search me-2"></i>Browse Items
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-glass-card p-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="brand-logo-mark" style="width: 48px; height: 48px; font-size: 1.4rem;">
                                <i class="bi bi-search-heart"></i>
                            </span>
                            <div>
                                <div class="fw-bold fs-5 text-white">FindIt Campus Hub</div>
                                <div class="small text-white-50">Live School Recovery Overview</div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
                                    <div class="fs-3 fw-bold text-white">{{ $stats['active_found'] }}</div>
                                    <div class="small text-white-50">Found Items Active</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
                                    <div class="fs-3 fw-bold text-white">{{ $stats['active_lost'] }}</div>
                                    <div class="small text-white-50">Lost Reports Active</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
                                    <div class="fs-3 fw-bold text-info">{{ $stats['returned_items'] }}</div>
                                    <div class="small text-white-50">Items Returned</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
                                    <div class="fs-3 fw-bold text-white">{{ $stats['registered_students'] }}</div>
                                    <div class="small text-white-50">Active Students</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-5 bg-white border-bottom">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold" style="background-color: var(--findit-royal-soft); color: var(--findit-royal);">HOW IT WORKS</span>
                <h2 class="fw-bold mb-2" style="color: var(--findit-navy);">Recover Belongings in 3 Simple Steps</h2>
                <p class="text-muted mx-auto" style="max-width: 560px;">Every report and ownership claim is verified by school administrators to keep your belongings safe.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="saas-card saas-card-hover p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="stat-card-icon" style="background-color: #eff6ff; color: #2563eb;">
                                <i class="bi bi-file-earmark-plus"></i>
                            </div>
                            <span class="fw-bold fs-4 text-muted opacity-25">01</span>
                        </div>
                        <h5 class="fw-bold" style="color: var(--findit-navy);">Report Lost or Found</h5>
                        <p class="text-muted small mb-0">
                            Submit item details, location, date, and an optional photo in under a minute. Reports are reviewed quickly before publishing.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="saas-card saas-card-hover p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="stat-card-icon" style="background-color: #e0f2fe; color: #0284c7;">
                                <i class="bi bi-search"></i>
                            </div>
                            <span class="fw-bold fs-4 text-muted opacity-25">02</span>
                        </div>
                        <h5 class="fw-bold" style="color: var(--findit-navy);">Search &amp; Identify</h5>
                        <p class="text-muted small mb-0">
                            Filter approved campus listings by category, location, date, or keyword to spot matching lost or found items.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="saas-card saas-card-hover p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="stat-card-icon" style="background-color: #dcfce7; color: #16a34a;">
                                <i class="bi bi-patch-check"></i>
                            </div>
                            <span class="fw-bold fs-4 text-muted opacity-25">03</span>
                        </div>
                        <h5 class="fw-bold" style="color: var(--findit-navy);">Verify &amp; Handover</h5>
                        <p class="text-muted small mb-0">
                            Submit confidential ownership verification details, receive instant notifications once approved, and pick up your item safely.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recently Approved Found Items -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                <div>
                    <h3 class="fw-bold mb-1" style="color: var(--findit-navy);">Recently Approved Found Items</h3>
                    <p class="text-muted small mb-0">Items turned in across campus waiting to be claimed by their owners.</p>
                </div>
                <a href="{{ route('items.browse', ['type' => 'FOUND']) }}" class="btn btn-findit-outline btn-sm">
                    View All Found <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse($recentFound as $report)
                    <div class="col-sm-6 col-lg-3">
                        <x-item-card :report="$report" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="saas-card p-5 text-center text-muted">
                            No active found items listed right now.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Recently Approved Lost Items -->
    <section class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                <div>
                    <h3 class="fw-bold mb-1" style="color: var(--findit-navy);">Recently Approved Lost Items</h3>
                    <p class="text-muted small mb-0">Spotted one of these items on campus? Help a fellow student get it back.</p>
                </div>
                <a href="{{ route('items.browse', ['type' => 'LOST']) }}" class="btn btn-findit-outline btn-sm">
                    View All Lost <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse($recentLost as $report)
                    <div class="col-sm-6 col-lg-3">
                        <x-item-card :report="$report" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="saas-card p-5 text-center text-muted">
                            No active lost item reports at the moment.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Popular Categories -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h3 class="fw-bold mb-1" style="color: var(--findit-navy);">Popular Item Categories</h3>
                <p class="text-muted small mb-0">Jump straight into the most commonly reported categories at school.</p>
            </div>

            <div class="row g-3">
                @foreach($popularCategories as $category)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('items.browse', ['category' => $category->id]) }}" class="saas-card saas-card-hover p-3 text-center d-block h-100">
                            <div class="stat-card-icon mx-auto mb-2" style="background-color: var(--findit-royal-soft); color: var(--findit-royal);">
                                <i class="bi {{ $category->icon ?: 'bi-tag' }}"></i>
                            </div>
                            <div class="fw-semibold small text-dark mb-1">{{ $category->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $category->reports_count }} reports</div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Platform Statistics Banner -->
    <section class="py-5 bg-white border-top">
        <div class="container">
            <div class="p-4 p-md-5 rounded-4 text-white" style="background: linear-gradient(135deg, #172554 0%, #2563eb 100%);">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <h3 class="fw-bold mb-2">Built for Trust Across Our School Community</h3>
                        <p class="text-white-50 mb-0">
                            Join students and staff keeping campus belongings accounted for with transparent tracking and verified handovers.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.12);">
                                    <div class="fs-2 fw-bold">{{ $stats['active_found'] + $stats['active_lost'] }}</div>
                                    <div class="small text-white-50">Active Listings</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.12);">
                                    <div class="fs-2 fw-bold">{{ $stats['returned_items'] }}</div>
                                    <div class="small text-white-50">Returned Safely</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.12);">
                                    <div class="fs-2 fw-bold">{{ $stats['registered_students'] }}</div>
                                    <div class="small text-white-50">Students</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
