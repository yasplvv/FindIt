<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToRoleDashboard(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        $existingUser = User::where('email', $credentials['email'])->first();
        if ($existingUser && ! $existingUser->is_active && Hash::check($credentials['password'], $existingUser->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Your account has been deactivated. Please contact the school administrator.']);
        }

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Your account has been deactivated. Please contact the school administrator.']);
        }

        return $this->redirectToRoleDashboard($user, true);
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToRoleDashboard(Auth::user());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'student_id' => ['required', 'string', 'max:50', 'unique:users,student_id'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'class_name' => ['required', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'student_id.unique' => 'This Student ID / NIS is already registered.',
            'email.unique' => 'This email address is already registered.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'student_id' => trim($validated['student_id']),
            'email' => strtolower(trim($validated['email'])),
            'class_name' => trim($validated['class_name']),
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_STUDENT,
            'is_active' => true,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Welcome to FindIt!',
            'message' => 'Your student account is ready. You can now report lost or found belongings and submit ownership claims.',
            'type' => Notification::TYPE_INFO,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard')
            ->with('success', 'Welcome to FindIt, ' . $user->name . '! Your student account has been created.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')
            ->with('success', 'You have been logged out securely.');
    }

    private function redirectToRoleDashboard(User $user, bool $useIntended = false): RedirectResponse
    {
        $route = $user->isAdmin() ? 'admin.dashboard' : 'student.dashboard';

        if ($useIntended) {
            return redirect()->intended(route($route));
        }

        return redirect()->route($route);
    }
}
