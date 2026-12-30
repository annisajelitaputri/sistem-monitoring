<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('pages.public.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required'],
        ], [
            'login.required'    => 'NIP atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Login memakai kolom "username" (admin: "admin", guru: NIP)
        $username = trim($request->login);

        $credentials = [
            'username' => $username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (isset($user->status) && $user->status !== 'aktif') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['login' => 'Akun Anda sedang nonaktif. Silakan hubungi admin sekolah.'])
                    ->onlyInput('login', 'remember');
            }

            $request->session()->regenerate();

            $role = $user->role ?? null;

            return match ($role) {
                'admin' => redirect()->intended('/admin/dashboard'),
                'guru'  => redirect()->intended('/guru/dashboard'),
                default => redirect()->route('beranda'),
            };
        }

        return back()
            ->withErrors(['login' => 'NIP/username atau kata sandi salah.'])
            ->onlyInput('login', 'remember');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}