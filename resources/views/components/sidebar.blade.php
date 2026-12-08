@php
    $user = auth()->user();
@endphp

<aside id="finditSidebar" class="dashboard-sidebar p-3">
    <div class="d-flex align-items-center justify-content-between mb-3 px-1">
        <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}" class="d-flex align-items-center gap-2 text-white">
            <span class="brand-logo-mark">
                <i class="bi bi-search-heart"></i>
            </span>
            <div>
                <div class="fw-bold fs-5 lh-1">FindIt</div>
                <small class="text-white-50" style="font-size: 0.72rem;">
                    {{ $user->isAdmin() ? 'Admin Workspace' : 'Student Portal' }}
                </small>
            </div>
        </a>
        <button id="sidebarCloseBtn" class="btn btn-sm text-white-50 d-lg-none border-0" type="button" aria-label="Close sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="flex-grow-1 overflow-y-auto pe-1">
        @if($user->isAdmin())
            <div class="sidebar-section-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Admin Dashboard</span>
            </a>

            <div class="sidebar-section-label">Operations</div>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-check-fill"></i>
                <span>Report Management</span>
            </a>
            <a href="{{ route('admin.claims.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.claims.*') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i>
                <span>Claim Verification</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i>
                <span>Categories</span>
            </a>

            <div class="sidebar-section-label">Administration</div>
            <a href="{{ route('admin.users.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>User Management</span>
            </a>
            <a href="{{ route('admin.activity-logs.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Activity Logs</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i>
                <span>Admin Profile</span>
            </a>
        @else
            <div class="sidebar-section-label">Overview</div>
            <a href="{{ route('student.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('items.browse') }}" class="sidebar-nav-link {{ request()->routeIs('items.browse') || request()->routeIs('items.show') ? 'active' : '' }}">
                <i class="bi bi-compass-fill"></i>
                <span>Browse Items</span>
            </a>

            <div class="sidebar-section-label">Submit Report</div>
            <a href="{{ route('reports.lost.create') }}" class="sidebar-nav-link {{ request()->routeIs('reports.lost.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>Report Lost Item</span>
            </a>
            <a href="{{ route('reports.found.create') }}" class="sidebar-nav-link {{ request()->routeIs('reports.found.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i>
                <span>Report Found Item</span>
            </a>

            <div class="sidebar-section-label">My Activity</div>
            <a href="{{ route('reports.my') }}" class="sidebar-nav-link {{ request()->routeIs('reports.my') || request()->routeIs('reports.edit') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>My Reports</span>
            </a>
            <a href="{{ route('claims.my') }}" class="sidebar-nav-link {{ request()->routeIs('claims.my') ? 'active' : '' }}">
                <i class="bi bi-hand-index-thumb-fill"></i>
                <span>My Claims</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="sidebar-nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell-fill"></i>
                <span>Notifications</span>
                @php $unreadBadge = $user->unreadNotifications()->count(); @endphp
                @if($unreadBadge > 0)
                    <span class="badge bg-danger rounded-pill ms-auto">{{ $unreadBadge }}</span>
                @endif
            </a>
            <a href="{{ route('profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i>
                <span>My Profile</span>
            </a>
        @endif
    </div>

    <div class="pt-3 mt-3 border-top border-white border-opacity-10">
        <a href="{{ route('landing') }}" class="sidebar-nav-link mb-2">
            <i class="bi bi-globe2"></i>
            <span>Public Portal</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-nav-link w-100 border-0 bg-transparent text-start text-danger-emphasis" style="color: #fca5a5 !important;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>
