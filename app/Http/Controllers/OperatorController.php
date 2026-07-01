<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Alumni;
use App\Models\LegalisirDokumen;
use App\Models\LowonganKerja;
use App\Models\User;
use App\Models\TracerStudy;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class OperatorController extends Controller
{
    // ─── Dashboard ─────────────────────────────────────────────────────────────

    public function dashboard(): View
    {
        $stats = [
            'total_alumni'          => Alumni::count(),
            'menunggu_verifikasi'   => LegalisirDokumen::where('status', 'menunggu')->count(),
            'alumni_baru_bulan_ini' => Alumni::whereMonth('created_at', now()->month)->count(),
            'total_lowongan_aktif'  => LowonganKerja::where('is_aktif', true)->count(),
        ];

        $pengajuanTerbaru = LegalisirDokumen::with('alumni')
            ->where('status', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        return view('operator.dashboard', compact('stats', 'pengajuanTerbaru'));
    }

    // ─── Verifikasi Berkas ──────────────────────────────────────────────────────

    public function verifikasiBerkas(Request $request): View
    {
        $status = $request->query('status', 'menunggu');

        $pengajuans = LegalisirDokumen::with('alumni')
            ->when($status !== 'semua', fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'menunggu'  => LegalisirDokumen::where('status', 'menunggu')->count(),
            'diproses'  => LegalisirDokumen::where('status', 'diproses')->count(),
            'disetujui' => LegalisirDokumen::where('status', 'disetujui')->count(),
            'ditolak'   => LegalisirDokumen::where('status', 'ditolak')->count(),
        ];

        return view('operator.verifikasi-berkas', compact('pengajuans', 'status', 'counts'));
    }

    public function updateStatusLegalisir(Request $request, LegalisirDokumen $legalisir): RedirectResponse
    {
        $validated = $request->validate([
            'status'           => 'required|in:diproses,disetujui,ditolak',
            'catatan_operator' => 'nullable|string|max:500',
        ]);

        $legalisir->update([
            'status'           => $validated['status'],
            'catatan_operator' => $validated['catatan_operator'] ?? null,
            'tanggal_diproses' => now(),
        ]);

        $pesan = match($validated['status']) {
            'disetujui' => "Pengajuan {$legalisir->nomor_pengajuan} telah disetujui.",
            'ditolak'   => "Pengajuan {$legalisir->nomor_pengajuan} telah ditolak.",
            default     => "Status pengajuan diperbarui.",
        };

        return back()->with('success', $pesan);
    }

    // ─── Manajemen Pengguna ─────────────────────────────────────────────────────

    public function manajemenPengguna(Request $request): View
    {
        $cari = $request->query('cari');
        $role = $request->query('role');

        $users = User::with('alumni')
            ->when($cari, fn($q) => $q->where('name', 'like', "%{$cari}%")
                                      ->orWhere('email', 'like', "%{$cari}%"))
            ->when($role, fn($q) => $q->where('role', $role))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $roles = Role::cases(); // semua enum cases untuk dropdown

        return view('operator.manajemen-pengguna', compact('users', 'cari', 'role', 'roles'));
    }

    public function updateRolePengguna(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role' => 'required|in:' . implode(',', Role::values()),
        ]);

        $user->update(['role' => $request->role]);

        $label = Role::from($request->role)->label();

        return back()->with('success', "Role {$user->name} berhasil diubah menjadi {$label}.");
    }

    public function resetPasswordPengguna(Request $request, User $user): RedirectResponse
    {
        $request->validate(['password' => 'required|string|min:8|confirmed']);
        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', "Password {$user->name} berhasil direset.");
    }

    // ─── Posting Lowongan ───────────────────────────────────────────────────────

    public function postingKarir(Request $request): View
    {
        $lowongans = LowonganKerja::with('postedBy')->latest()->paginate(10);
        return view('operator.posting-karir', compact('lowongans'));
    }

    public function storeLowongan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul_posisi'       => 'required|string|max:255',
            'nama_perusahaan'    => 'required|string|max:255',
            'lokasi'             => 'required|string|max:255',
            'tipe'               => 'required|in:lowongan_kerja,beasiswa,magang,info_lainnya',
            'deskripsi'          => 'required|string',
            'persyaratan'        => 'nullable|string',
            'kontak_pendaftaran' => 'nullable|string|max:255',
            'batas_pendaftaran'  => 'nullable|date|after:today',
        ]);

        LowonganKerja::create($validated + ['posted_by' => auth()->id()]);

        return redirect()->route('operator.posting-karir')
            ->with('success', 'Info karir berhasil ditambahkan!');
    }

    public function deleteLowongan(LowonganKerja $lowongan): RedirectResponse
    {
        $lowongan->delete();
        return back()->with('success', 'Info karir berhasil dihapus.');
    }

    public function toggleLowongan(LowonganKerja $lowongan): RedirectResponse
    {
        $lowongan->update(['is_aktif' => !$lowongan->is_aktif]);
        $status = $lowongan->is_aktif ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Info karir berhasil {$status}.");
    }
}
