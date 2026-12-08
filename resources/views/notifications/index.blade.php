@extends('layouts.dashboard')

@section('title', 'Notifications')
@section('page_title', 'Notifications')
@section('page_subtitle', 'Your complete alert history for reports, claims, and item handovers')

@section('content')
<div class="saas-card">
    <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">Notification History</h6>
            <small class="text-muted">{{ $unreadCount }} unread notification(s)</small>
        </div>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-findit-outline btn-sm">
                    <i class="bi bi-check2-all me-1"></i> Mark All as Read
                </button>
            </form>
        @endif
    </div>

    <div class="list-group list-group-flush">
        @forelse($notifications as $notification)
            <div class="list-group-item px-3 px-md-4 py-3 {{ $notification->is_read ? '' : 'bg-light' }}">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="fw-bold" style="color: var(--findit-navy);">{{ $notification->title }}</span>
                            @if(!$notification->is_read)
                                <span class="badge bg-primary rounded-pill">Unread</span>
                            @endif
                        </div>
                        <p class="small text-secondary mb-1">{{ $notification->message }}</p>
                        <div class="text-muted" style="font-size: 0.76rem;">
                            <i class="bi bi-clock me-1"></i>{{ $notification->created_at->format('M d, Y · H:i') }} ({{ $notification->created_at->diffForHumans() }})
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        @if($notification->related_report_id && $notification->report)
                            <a href="{{ route('items.show', $notification->report) }}" class="btn btn-findit-outline btn-sm">View Item</a>
                        @endif
                        @if(!$notification->is_read)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-light border">Mark Read</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="p-5 text-center text-muted">
                <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>
                You have no notifications yet.
            </div>
        @endforelse
    </div>
</div>

<x-pagination :paginator="$notifications" />
@endsection
