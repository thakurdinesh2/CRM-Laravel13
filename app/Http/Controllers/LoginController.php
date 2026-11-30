<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $email = strtolower(trim((string) $request->input('email')));
        $password = (string) $request->input('password');
        $key = 'login|'.$email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 8)) {
            return back()->withInput($request->only('email'))->with('status', 'Too many sign-in attempts. Wait five minutes and try again.')->with('status_type', 'danger');
        }

        $user = User::query()->where('email', $email)->first();
        $valid = $user !== null && $user->active && Hash::check($password, (string) $user->password_hash);
        if (! $valid) {
            RateLimiter::hit($key, 300);

            return back()->withInput($request->only('email'))->with('status', 'Email or password is wrong.')->with('status_type', 'danger');
        }

        RateLimiter::clear($key);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
