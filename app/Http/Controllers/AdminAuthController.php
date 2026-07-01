<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class AdminAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login-admin');
    }

    /**
     * Step 1 — Validasi email & password, kirim OTP ke email.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // Hanya izinkan role admin & operator masuk via halaman ini
        if (!$user || !in_array($user->role->value, [Role::Admin->value, Role::Operator->value])) {
            return back()
                ->withErrors(['Akun tidak ditemukan atau bukan admin/operator.'])
                ->onlyInput('email');
        }

        if (!Auth::validate($credentials)) {
            return back()
                ->withErrors(['Email atau password salah.'])
                ->onlyInput('email');
        }

        // Buat & simpan OTP 6 digit selama 10 menit
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        Cache::put("admin_otp_{$user->id}", $otp, now()->addMinutes(10));

        $request->session()->put('two_fa_pending', $user->id);
        $request->session()->put('two_fa_email', $user->email);

        try {
            Mail::raw(
                "Kode OTP login admin Anda: {$otp}\n\nBerlaku 10 menit. Jangan bagikan ke siapapun.",
                fn($m) => $m->to($user->email)->subject('Kode OTP Login Admin — SMA Alumni')
            );
        } catch (\Exception $e) {
            // Development: OTP dilog jika mail belum dikonfigurasi
            logger()->info("[2FA] OTP untuk {$user->email}: {$otp}");
        }

        return back();
    }

    /**
     * Step 2 — Verifikasi OTP dan login.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate(['otp_code' => 'required|string|size:6']);

        $userId = $request->session()->get('two_fa_pending');
        if (!$userId) {
            return redirect()->route('admin.login')
                ->withErrors(['Sesi habis. Silakan login ulang.']);
        }

        $user      = User::findOrFail($userId);
        $cachedOtp = Cache::get("admin_otp_{$user->id}");

        if (!$cachedOtp || $request->otp_code !== $cachedOtp) {
            return back()->withErrors(['Kode OTP salah atau sudah kadaluarsa.']);
        }

        Cache::forget("admin_otp_{$user->id}");
        $request->session()->forget(['two_fa_pending', 'two_fa_email']);
        $request->session()->regenerate();

        Auth::login($user);

        return redirect()->route('operator.dashboard')
            ->with('success', 'Login berhasil dengan verifikasi 2FA!');
    }

    public function resend(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('two_fa_pending');
        if (!$userId) {
            return redirect()->route('admin.login');
        }

        $user = User::findOrFail($userId);
        $otp  = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        Cache::put("admin_otp_{$user->id}", $otp, now()->addMinutes(10));

        try {
            Mail::raw(
                "Kode OTP baru: {$otp}\n\nBerlaku 10 menit.",
                fn($m) => $m->to($user->email)->subject('Kode OTP Baru — SMA Alumni')
            );
        } catch (\Exception $e) {
            logger()->info("[2FA] Resend OTP untuk {$user->email}: {$otp}");
        }

        return back()->with('info', 'Kode OTP baru telah dikirimkan.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget(['two_fa_pending', 'two_fa_email']);
        return redirect()->route('admin.login');
    }
}
