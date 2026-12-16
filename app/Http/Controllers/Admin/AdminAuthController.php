<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AdminAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', [
            'emailTersimpan' => (string) $request->cookie('admin_email', ''),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Hanya akun dengan role "admin" yang boleh masuk
        $kredensial = [
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'admin',
        ];

        $ingat = $request->boolean('ingat');

        if (Auth::guard('admin')->attempt($kredensial, $ingat)) {
            $request->session()->regenerate();

            // Simpan email supaya otomatis terisi di login berikutnya
            if ($ingat) {
                Cookie::queue('admin_email', $data['email'], 60 * 24 * 365);
            } else {
                Cookie::queue(Cookie::forget('admin_email'));
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah, atau akun ini bukan admin.'])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}