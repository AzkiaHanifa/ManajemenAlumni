<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\TracerStudy;
use App\Models\LegalisirDokumen;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PimpinanController extends Controller
{
    public function dashboard(): View
    {
        $allAlumni    = Alumni::with('tracerStudy')->get();
        $totalAlumni  = $allAlumni->count();

        // Statistik Status
        $distribusiStatus = [
            'Bekerja'       => $allAlumni->where('status', 'bekerja')->count(),
            'Kuliah'        => $allAlumni->where('status', 'kuliah')->count(),
            'Wirausaha'     => $allAlumni->where('status', 'wirausaha')->count(),
            'Belum Bekerja' => $allAlumni->where('status', 'belum_bekerja')->count(),
        ];

        $persenBekerja = $totalAlumni > 0
            ? round(($distribusiStatus['Bekerja'] + $distribusiStatus['Wirausaha']) / $totalAlumni * 100, 1)
            : 0;

        // Per tahun lulus
        $perTahun = $allAlumni->groupBy('tahun_lulus')
            ->map(fn($group) => [
                'total'   => $group->count(),
                'bekerja' => $group->whereIn('status', ['bekerja', 'wirausaha'])->count(),
            ])
            ->sortKeys();

        // Distribusi pendapatan dari tracer study
        $tracers = TracerStudy::all();
        $distribusiPendapatan = [
            'Belum Berpendapatan' => $tracers->where('rentang_pendapatan', 'belum_berpendapatan')->count(),
            '< Rp 2jt'            => $tracers->where('rentang_pendapatan', 'dibawah_2jt')->count(),
            'Rp 2jt – 4jt'        => $tracers->where('rentang_pendapatan', '2jt_4jt')->count(),
            'Rp 4jt – 6jt'        => $tracers->where('rentang_pendapatan', '4jt_6jt')->count(),
            '> Rp 6jt'            => $tracers->where('rentang_pendapatan', 'diatas_6jt')->count(),
        ];

        // Kesesuaian jurusan
        $kesesuaian = [
            'Sangat Sesuai' => $tracers->where('kesesuaian_jurusan', 'sangat_sesuai')->count(),
            'Sesuai'        => $tracers->where('kesesuaian_jurusan', 'sesuai')->count(),
            'Kurang Sesuai' => $tracers->where('kesesuaian_jurusan', 'kurang_sesuai')->count(),
            'Tidak Sesuai'  => $tracers->where('kesesuaian_jurusan', 'tidak_sesuai')->count(),
        ];

        // Legalisir stats
        $legalisirStats = [
            'total'     => LegalisirDokumen::count(),
            'menunggu'  => LegalisirDokumen::where('status', 'menunggu')->count(),
            'disetujui' => LegalisirDokumen::where('status', 'disetujui')->count(),
        ];

        return view('pimpinan.dashboard', compact(
            'totalAlumni', 'distribusiStatus', 'persenBekerja',
            'perTahun', 'distribusiPendapatan', 'kesesuaian',
            'legalisirStats'
        ));
    }

    public function laporan(Request $request): View
    {
        $tahun = $request->query('tahun', date('Y'));
        $alumnis = Alumni::with('tracerStudy')
            ->when($tahun, fn($q) => $q->where('tahun_lulus', $tahun))
            ->orderBy('nama')
            ->get();

        $tahunList = Alumni::distinct()->pluck('tahun_lulus')->sortDesc();

        return view('pimpinan.laporan', compact('alumnis', 'tahun', 'tahunList'));
    }

    public function exportCsv(Request $request)
    {
        $tahun   = $request->query('tahun');
        $alumnis = Alumni::with('tracerStudy')
            ->when($tahun, fn($q) => $q->where('tahun_lulus', $tahun))
            ->orderBy('nama')
            ->get();

        $filename = 'laporan_alumni_' . ($tahun ?: 'semua') . '_' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($alumnis) {
            $handle = fopen('php://output', 'w');
            // BOM untuk Excel UTF-8
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No','Nama','NISN','Tahun Lulus','Jurusan','Status',
                'Instansi / Kampus','Posisi / Prodi','Pendapatan',
                'Kesesuaian Jurusan','Lama Tunggu (bln)','Tracer Study',
            ]);

            foreach ($alumnis as $i => $a) {
                fputcsv($handle, [
                    $i + 1,
                    $a->nama,
                    $a->nisn,
                    $a->tahun_lulus,
                    $a->jurusan ?? '-',
                    $a->label_status['label'] ?? '-',
                    $a->tracerStudy?->nama_instansi ?? '-',
                    $a->tracerStudy?->posisi_jabatan ?? '-',
                    $a->tracerStudy?->label_pendapatan ?? '-',
                    $a->tracerStudy?->kesesuaian_jurusan
                        ? ucwords(str_replace('_', ' ', $a->tracerStudy->kesesuaian_jurusan))
                        : '-',
                    $a->tracerStudy?->lama_tunggu_kerja ?? '-',
                    $a->tracerStudy ? 'Ya' : 'Tidak',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
