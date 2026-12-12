<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function form()
    {
        if (Auth::check()) {
            return redirect()->route('beranda');
        }
        return view('login');
    }

    public function proses(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $key = 'login:' . $request->ip() . '|' . strtolower($request->input('username'));
        if (RateLimiter::tooManyAttempts($key, 8)) {
            $detik = RateLimiter::availableIn($key);
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."]);
        }

        if (Auth::attempt(['username' => $request->input('username'), 'password' => $request->input('password')])) {
            $request->session()->regenerate();
            RateLimiter::clear($key);
            return redirect()->route('beranda');
        }

        RateLimiter::hit($key, 300);
        return back()->withInput($request->only('username'))
            ->withErrors(['username' => 'Username atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
