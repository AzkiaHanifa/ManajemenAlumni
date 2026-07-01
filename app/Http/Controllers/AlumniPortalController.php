<?php

namespace App\Http\Controllers;

use App\Models\TracerStudy;
use App\Models\LegalisirDokumen;
use App\Models\LowonganKerja;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class AlumniPortalController extends Controller
{
    public function dashboard(): View
    {
        $user   = auth()->user();
        $alumni = $user->alumni;
        $tracerStudy = $alumni ? $alumni->tracerStudy : null;
        $legalisirs  = $alumni ? $alumni->legalisirs()->latest()->take(5)->get() : collect();
        $lowonganTerbaru = LowonganKerja::where('is_aktif', true)->latest()->take(3)->get();

        return view('alumni.dashboard', compact('user', 'alumni', 'tracerStudy', 'legalisirs', 'lowonganTerbaru'));
    }

    // ─── Tracer Study ───────────────────────────────────────────────────────────

    public function tracerStudyForm(): View
    {
        $alumni = auth()->user()->alumni;
        $existing = $alumni ? $alumni->tracerStudy : null;
        return view('alumni.tracer-study', compact('alumni', 'existing'));
    }

    public function tracerStudyStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'status_saat_ini'    => 'required|in:bekerja,kuliah,wirausaha,belum_bekerja',
            'nama_instansi'      => 'nullable|string|max:255',
            'posisi_jabatan'     => 'nullable|string|max:255',
            'bidang_studi'       => 'nullable|string|max:255',
            'kesesuaian_jurusan' => 'nullable|in:sangat_sesuai,sesuai,kurang_sesuai,tidak_sesuai',
            'rentang_pendapatan' => 'nullable|in:belum_berpendapatan,dibawah_2jt,2jt_4jt,4jt_6jt,diatas_6jt',
            'deskripsi_pekerjaan'=> 'nullable|string|max:1000',
            'lama_tunggu_kerja'  => 'nullable|integer|min:0|max:120',
        ]);

        $alumni = auth()->user()->alumni;
        if (!$alumni) {
            return back()->withErrors(['error' => 'Data alumni tidak ditemukan.']);
        }

        TracerStudy::updateOrCreate(
            ['alumni_id' => $alumni->id],
            $validated + ['alumni_id' => $alumni->id]
        );

        // Sinkronisasi status ke tabel alumni
        $alumni->update(['status' => $validated['status_saat_ini']]);

        return redirect()->route('alumni.tracer-study.form')
            ->with('success', 'Data tracer study berhasil disimpan!');
    }

    // ─── Legalisir ──────────────────────────────────────────────────────────────

    public function legalisirForm(): View
    {
        $alumni = auth()->user()->alumni;
        $riwayat = $alumni ? $alumni->legalisirs()->latest()->paginate(5) : collect();
        return view('alumni.legalisir-form', compact('alumni', 'riwayat'));
    }

    public function legalisirStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_dokumen'    => 'required|string|max:100',
            'jumlah_legalisir' => 'required|integer|min:1|max:20',
            'keperluan'        => 'required|string|max:255',
            'file_ijazah'      => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_ktp'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $alumni = auth()->user()->alumni;
        if (!$alumni) {
            return back()->withErrors(['error' => 'Data alumni tidak ditemukan.']);
        }

        $pathIjazah = $request->file('file_ijazah')->store('legalisir/ijazah', 'public');
        $pathKtp    = $request->file('file_ktp')->store('legalisir/ktp', 'public');

        LegalisirDokumen::create([
            'alumni_id'        => $alumni->id,
            'nomor_pengajuan'  => LegalisirDokumen::generateNomorPengajuan(),
            'jenis_dokumen'    => $validated['jenis_dokumen'],
            'jumlah_legalisir' => $validated['jumlah_legalisir'],
            'keperluan'        => $validated['keperluan'],
            'file_ijazah'      => $pathIjazah,
            'file_ktp'         => $pathKtp,
        ]);

        $alumni->increment('total_legalisir', $validated['jumlah_legalisir']);

        return redirect()->route('alumni.legalisir.form')
            ->with('success', 'Pengajuan legalisir berhasil dikirim! Nomor: ' . LegalisirDokumen::latest()->first()?->nomor_pengajuan);
    }

    // ─── Portal Karir ───────────────────────────────────────────────────────────

    public function portalKarir(Request $request): View
    {
        $tipe  = $request->query('tipe');
        $cari  = $request->query('cari');

        $query = LowonganKerja::where('is_aktif', true)->latest();

        if ($tipe) {
            $query->where('tipe', $tipe);
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('judul_posisi', 'like', "%{$cari}%")
                  ->orWhere('nama_perusahaan', 'like', "%{$cari}%")
                  ->orWhere('lokasi', 'like', "%{$cari}%");
            });
        }

        $lowongans = $query->paginate(9)->withQueryString();
        return view('alumni.portal-karir', compact('lowongans', 'tipe', 'cari'));
    }
}
