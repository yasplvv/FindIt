@props(['compact' => false])

@if($compact)
    <footer class="bg-white border-top py-3 px-4 mt-auto">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
            <div>
                <strong style="color: var(--findit-navy);">FindIt</strong> &middot; School Lost &amp; Found Management System
            </div>
            <div>&copy; {{ date('Y') }} FindIt Campus Portal. All rights reserved.</div>
        </div>
    </footer>
@else
    <footer class="findit-footer pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-white border-opacity-10">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-logo-mark">
                            <i class="bi bi-search-heart"></i>
                        </span>
                        <span class="fs-4 fw-bold text-white">FindIt</span>
                    </div>
                    <p class="mb-2 text-white-50" style="max-width: 420px;">
                        "Lost Something? Let's Find It." — A modern, transparent school lost and found platform connecting students and Student Affairs to reunite belongings safely.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-semibold mb-3">Quick Links</h6>
                    <ul class="list-unstyled d-grid gap-2 small mb-0">
                        <li><a href="{{ route('landing') }}" class="text-white-50">Home</a></li>
                        <li><a href="{{ route('items.browse') }}" class="text-white-50">Browse Catalog</a></li>
                        <li><a href="{{ route('login') }}" class="text-white-50">Student Sign In</a></li>
                        <li><a href="{{ route('register') }}" class="text-white-50">Student Registration</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="text-white fw-semibold mb-3">School Handover Desk</h6>
                    <ul class="list-unstyled d-grid gap-2 small text-white-50 mb-0">
                        <li><i class="bi bi-geo-alt me-2 text-primary"></i>Student Affairs &amp; Security Office, Main Building</li>
                        <li><i class="bi bi-clock me-2 text-primary"></i>Monday &ndash; Friday, 07:30 &ndash; 15:30</li>
                        <li><i class="bi bi-shield-check me-2 text-primary"></i>Verified student ID required at pickup</li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 small text-white-50 gap-2">
                <span>&copy; {{ date('Y') }} FindIt &mdash; School Lost &amp; Found Platform.</span>
                <span>Built for Campus Safety &amp; Accountability</span>
            </div>
        </div>
    </footer>
@endif
