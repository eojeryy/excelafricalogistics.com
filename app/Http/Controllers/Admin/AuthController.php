<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if (! Auth::user()?->is_admin) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'This account is not allowed to access admin.'])
                ->onlyInput('email');
        }

        return redirect()->intended(route('admin.requests.index'));
    }

    public function showRegister(): View
    {
        return view('admin.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        if (! Schema::hasColumn('users', 'is_admin')) {
            return back()->withErrors([
                'email' => 'Admin setup is incomplete. Please run php artisan migrate and try again.',
            ]);
        }

        if (User::where('is_admin', true)->exists()) {
            return redirect()
                ->route('admin.login')
                ->with('admin_auth_info', 'Admin account already exists. Please login.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => true,
        ]);

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()
            ->route('admin.requests.index')
            ->with('admin_success', 'Admin account created successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('admin_auth_info', 'You have been logged out.');
    }
}
