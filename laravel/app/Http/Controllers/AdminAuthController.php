<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class AdminAuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        $user = $this->authenticatedUser($request);

        if ($user && $user->is_admin) {
            return redirect()->route('admin.feedback.index');
        }

        if ($user && !$user->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser($request);

        if ($user && $user->is_admin) {
            return redirect()->route('admin.feedback.index');
        }

        if ($user && !$user->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        try {
            $attempted = Auth::attempt([
                'email' => $validated['email'],
                'password' => $validated['password'],
            ], $request->boolean('remember'));
        } catch (Throwable $exception) {
            report($exception);
            $this->resetAuthState($request);

            return back()->withErrors([
                'email' => $this->databaseUnavailableMessage(),
            ])->onlyInput('email');
        }

        if (!$attempted) {
            return back()->withErrors([
                'email' => 'Invalid admin credentials.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (!$this->authenticatedUser($request)?->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Your account is not authorized for admin access.',
            ])->onlyInput('email');
        }

        return redirect()->intended(route('admin.feedback.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Admin logged out successfully.');
    }

    private function authenticatedUser(Request $request): ?Authenticatable
    {
        try {
            return Auth::user();
        } catch (Throwable $exception) {
            report($exception);
            $this->resetAuthState($request);

            return null;
        }
    }

    private function resetAuthState(Request $request): void
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }

    private function databaseUnavailableMessage(): string
    {
        return 'Admin sign-in is temporarily unavailable while the database connection is starting. Please try again in a moment.';
    }
}
