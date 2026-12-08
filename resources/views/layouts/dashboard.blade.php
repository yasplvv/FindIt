@php
    $authUser = auth()->user();
    $unreadCount = $authUser->isStudent() ? $authUser->unreadNotifications()->count() : 0;
    $dropdownNotifications = $authUser->isStudent() ? $authUser->notifications()->take(5)->get() : collect();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — FindIt</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/findit.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <div class="dashboard-wrapper">
        <x-sidebar />

        <div class="dashboard-main">
            <header class="dashboard-topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <button id="sidebarToggleBtn" class="btn btn-light border d-lg-none" type="button" aria-label="Open menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color: var(--findit-navy);">@yield('page_title', 'Dashboard')</h5>
                        @hasSection('page_subtitle')
                            <div class="small text-muted d-none sm:block">@yield('page_subtitle')</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    @if($authUser->isStudent())
                        <a href="{{ route('reports.lost.create') }}" class="btn btn-findit-outline btn-sm d-none d-md-inline-flex align-items-center gap-1">
                            <i class="bi bi-plus-circle"></i> Lost
                        </a>
                        <a href="{{ route('reports.found.create') }}" class="btn btn-findit-primary btn-sm d-none d-md-inline-flex align-items-center gap-1">
                            <i class="bi bi-plus-circle"></i> Found
                        </a>

                        <!-- Notification Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-light border position-relative rounded-circle p-2 lh-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                                <i class="bi bi-bell fs-6" style="color: var(--findit-navy);"></i>
                                @if($unreadCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </span>
                                @endif
                            </button>
                            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-0 mt-2" style="width: 340px; max-width: 92vw;">
                                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                                    <span class="fw-bold" style="color: var(--findit-navy);">Notifications</span>
                                    @if($unreadCount > 0)
                                        <form method="POST" action="{{ route('notifications.read-all') }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">Mark all read</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                                    @forelse($dropdownNotifications as $notif)
                                        <div class="list-group-item {{ $notif->is_read ? '' : 'bg-light' }} px-3 py-2">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <div class="fw-semibold small" style="color: var(--findit-navy);">{{ $notif->title }}</div>
                                                @if(!$notif->is_read)
                                                    <span class="badge bg-primary rounded-pill" style="font-size: 0.6rem;">New</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted mt-1">{{ Str::limit($notif->message, 85) }}</div>
                                            <div class="text-muted mt-1" style="font-size: 0.72rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                        </div>
                                    @empty
                                        <div class="p-4 text-center text-muted small">
                                            <i class="bi bi-bell-slash d-block fs-4 mb-1"></i>
                                            No notifications yet.
                                        </div>
                                    @endforelse
                                </div>
                                <div class="p-2 border-top text-center">
                                    <a href="{{ route('notifications.index') }}" class="small fw-semibold text-primary">View All Notifications</a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-light border rounded-pill d-flex align-items-center gap-2 px-2 py-1 pe-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white" style="width: 30px; height: 30px; background-color: var(--findit-royal); font-size: 0.8rem;">
                                {{ strtoupper(substr($authUser->name, 0, 1)) }}
                            </span>
                            <div class="text-start d-none d-sm-block lh-1">
                                <div class="fw-semibold small text-dark">{{ Str::limit($authUser->name, 18) }}</div>
                                <small class="text-muted text-capitalize" style="font-size: 0.7rem;">{{ $authUser->role }}</small>
                            </div>
                            <i class="bi bi-chevron-down small text-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-semibold small">{{ $authUser->name }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $authUser->email }}</div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ $authUser->isAdmin() ? route('admin.profile.edit') : route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i> Profile Settings
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="dashboard-content">
                <x-alert />
                @yield('content')
            </main>

            <x-footer :compact="true" />
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/findit.js') }}"></script>
    @stack('scripts')
</body>
</html>
