<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return match(Auth::user()->role) {
                Role::Alumni        => redirect()->route('alumni.dashboard'),
                Role::Admin         => redirect()->route('operator.dashboard'),
                Role::KepalaSekolah => redirect()->route('pimpinan.dashboard'),
                default             => redirect()->route('dashboard'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegisterAlumni(): View
    {
        return view('auth.register');
    }

    public function registerAlumni(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'nisn'     => 'required|numeric',
        ]);

        // Cast ke integer lalu cari di database
        $nisn   = (int) $request->nisn;
        $alumni = Alumni::where('nisn', $nisn)->first();

        if (!$alumni) {
            return back()
                ->withErrors(['nisn' => 'NISN tidak ditemukan. Pastikan Anda sudah terdaftar sebagai alumni sekolah ini.'])
                ->onlyInput('nisn', 'name', 'email');
        }

        if (User::where('alumni_id', $alumni->id)->exists()) {
            return back()
                ->withErrors(['nisn' => 'NISN ini sudah memiliki akun. Silakan login.'])
                ->onlyInput('nisn', 'name', 'email');
        }

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => Role::Alumni,
            'alumni_id' => $alumni->id,
        ]);

        Auth::login($user);

        return redirect()->route('alumni.dashboard')
            ->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $alumni->nama . '.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
