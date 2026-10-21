<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'superadmin'], true)) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);

        // 5 wrong tries for one email from one IP → locked for 15 minutes
        $key = 'admin-login:'.Str::lower($cred['email']).'|'.$r->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $min = (int) ceil(RateLimiter::availableIn($key) / 60);
            return back()->withErrors(['email' => "Too many wrong tries. Try again in {$min} min."])->onlyInput('email');
        }

        if (Auth::attempt($cred + [fn ($q) => $q->whereIn('role', ['admin', 'superadmin'])], $r->boolean('remember'))) {
            RateLimiter::clear($key);
            $r->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }
        RateLimiter::hit($key, 15 * 60);
        return back()->withErrors(['email' => 'Email or password is wrong.'])->onlyInput('email');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
