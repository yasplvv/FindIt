@extends('layouts.dashboard')

@section('title', 'User Management')
@section('page_title', 'User Management')
@section('page_subtitle', 'View, search, edit, and activate or deactivate student and staff accounts')

@section('content')
<div class="saas-card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small fw-semibold text-muted">Search Users</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, Student ID, email, class...">
        </div>
        <div class="col-6 col-md-2">
            <label for="role" class="form-label small fw-semibold text-muted">Role</label>
            <select id="role" name="role" class="form-select">
                <option value="">All Roles</option>
                <option value="student" @selected(request('role') === 'student')>Student</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label for="status" class="form-label small fw-semibold text-muted">Account Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <div class="col-md-3 d-flex justify-content-md-end gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-findit-outline btn-sm">Reset</a>
            <button type="submit" class="btn btn-findit-primary btn-sm px-4">Search</button>
        </div>
    </form>
</div>

<div class="saas-card">
    <div class="table-responsive">
        <table class="table table-saas mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Student ID</th>
                    <th>Class</th>
                    <th>Role</th>
                    <th>Activity</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">{{ $user->name }}</div>
                            <small class="text-muted">{{ $user->email }}</small>
                        </td>
                        <td class="small">{{ $user->student_id ?? '—' }}</td>
                        <td class="small">{{ $user->class_name ?? '—' }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $user->isAdmin() ? 'bg-dark text-white' : 'bg-light text-primary border' }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                        <td class="small text-muted">
                            {{ $user->reports_count }} reports &middot; {{ $user->claims_count }} claims
                        </td>
                        <td>
                            <x-status-badge :value="$user->is_active ? 'ACTIVE' : 'INACTIVE'" />
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-light border" title="Edit User">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">No users matched your search.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-pagination :paginator="$users" />
@endsection
