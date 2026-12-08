<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount(['reports', 'claims'])->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('name', "%{$search}%")
                    ->orWhereLike('email', "%{$search}%")
                    ->orWhereLike('student_id', "%{$search}%")
                    ->orWhereLike('class_name', "%{$search}%");
            });
        }

        if (in_array($request->input('role'), [User::ROLE_ADMIN, User::ROLE_STUDENT], true)) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $users = $query->paginate(12)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'is_active' => ['required', 'boolean'],
        ];

        if ($user->isStudent()) {
            $rules['student_id'] = ['required', 'string', 'max:50', Rule::unique('users', 'student_id')->ignore($user->id)];
            $rules['class_name'] = ['required', 'string', 'max:100'];
        } else {
            $rules['student_id'] = ['nullable', 'string', 'max:50', Rule::unique('users', 'student_id')->ignore($user->id)];
            $rules['class_name'] = ['nullable', 'string', 'max:100'];
        }

        $validated = $request->validate($rules);

        if ($user->id === Auth::id() && ! (bool) $validated['is_active']) {
            return back()->with('error', 'You cannot deactivate your own administrator account.');
        }

        $user->update([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'student_id' => $validated['student_id'] ? trim($validated['student_id']) : null,
            'class_name' => $validated['class_name'] ? trim($validated['class_name']) : null,
            'is_active' => (bool) $validated['is_active'],
        ]);

        ActivityLog::record(
            Auth::id(),
            'USER_UPDATED',
            "Updated account details for {$user->name} ({$user->email})."
        );

        return redirect()->route('admin.users.index')
            ->with('success', "User account for {$user->name} has been updated.");
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own administrator account.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $statusLabel = $user->is_active ? 'activated' : 'deactivated';

        ActivityLog::record(
            Auth::id(),
            $user->is_active ? 'USER_ACTIVATED' : 'USER_DEACTIVATED',
            ucfirst($statusLabel) . " user account {$user->name} ({$user->email})."
        );

        return back()->with('success', "Account for {$user->name} has been {$statusLabel}.");
    }
}
