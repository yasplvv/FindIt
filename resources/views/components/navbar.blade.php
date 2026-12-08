<nav class="navbar navbar-expand-lg findit-navbar sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('landing') }}">
            <span class="brand-logo-mark">
                <i class="bi bi-search-heart"></i>
            </span>
            <div>
                <span class="fs-5 tracking-tight" style="color: var(--findit-navy);">FindIt</span>
                <span class="d-none d-sm-inline-block badge rounded-pill ms-1 fw-medium" style="background-color: var(--findit-royal-soft); color: var(--findit-royal); font-size: 0.7rem;">School Portal</span>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}" href="{{ route('landing') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('items.browse') ? 'active' : '' }}" href="{{ route('items.browse') }}">Browse Items</a>
                </li>
                @auth
                    @if(auth()->user()->isStudent())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reports.lost.create') }}">Report Lost</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reports.found.create') }}">Report Found</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-findit-outline btn-sm px-3 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-findit-primary btn-sm px-3 py-2">
                        Get Started
                    </a>
                @else
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}" class="btn btn-findit-primary btn-sm px-3 py-2">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-findit-outline btn-sm px-3 py-2">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>
