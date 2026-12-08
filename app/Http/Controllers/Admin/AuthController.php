<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** Login dan logout admin. Akun dibuat lewat `php artisan leo:admin`. */
class AuthController extends Controller
{
    public function showLogin(): View
    {
        session([
            'captcha_num1' => random_int(1, 9),
            'captcha_num2' => random_int(1, 9),
        ]);

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $correctAnswer = (int) session('captcha_num1') + (int) session('captcha_num2');
        $request->validate([
            'captcha' => ['required', 'integer'],
        ], [
            'captcha.required' => 'Jawaban verifikasi wajib diisi.',
        ]);

        if ((int) $request->input('captcha') !== $correctAnswer) {
            session([
                'captcha_num1' => random_int(1, 9),
                'captcha_num2' => random_int(1, 9),
            ]);
            return back()->withErrors(['captcha' => 'Jawaban verifikasi salah. Silakan coba lagi.'])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            session([
                'captcha_num1' => random_int(1, 9),
                'captcha_num2' => random_int(1, 9),
            ]);
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu sudah keluar.');
    }
}
