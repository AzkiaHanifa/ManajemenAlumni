<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AlumniManagementController extends Controller
{
    public function index(): View
    {
        $alumnis = Alumni::with('tracerStudy')->latest()->paginate(15);
        return view('alumni.index', compact('alumnis'));
    }

    public function create(): View
    {
        return view('alumni.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'            => 'required|string|max:255',
            'nisn'            => 'required|numeric|unique:alumnis,nisn',
            'tahun_lulus'     => 'required|digits:4|integer|min:1990|max:'.(date('Y') + 1),
            'status'          => 'required|in:bekerja,kuliah,wirausaha,belum_bekerja',
            'total_legalisir' => 'required|integer|min:0',
            'jurusan'         => 'nullable|string|max:100',
            'no_telepon'      => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:255',
            'alamat'          => 'nullable|string|max:500',
        ]);

        Alumni::create([
            'nama'            => $request->nama,
            'nisn'            => (int) $request->nisn,
            'tahun_lulus'     => $request->tahun_lulus,
            'status'          => $request->status,
            'total_legalisir' => $request->total_legalisir,
            'jurusan'         => $request->jurusan,
            'no_telepon'      => $request->no_telepon,
            'email'           => $request->email,
            'alamat'          => $request->alamat,
        ]);

        return redirect()->route('operator.alumni')
            ->with('success', 'Data alumni berhasil ditambahkan.');
    }

    public function edit(Alumni $alumni): View
    {
        return view('alumni.edit', compact('alumni'));
    }

    public function update(Request $request, Alumni $alumni): RedirectResponse
    {
        $request->validate([
            'nama'            => 'required|string|max:255',
            'nisn'            => 'required|numeric|unique:alumnis,nisn,' . $alumni->id,
            'tahun_lulus'     => 'required|digits:4|integer|min:1990|max:'.(date('Y') + 1),
            'status'          => 'required|in:bekerja,kuliah,wirausaha,belum_bekerja',
            'total_legalisir' => 'required|integer|min:0',
            'jurusan'         => 'nullable|string|max:100',
            'no_telepon'      => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:255',
            'alamat'          => 'nullable|string|max:500',
        ]);

        $alumni->update([
            'nama'            => $request->nama,
            'nisn'            => (int) $request->nisn,
            'tahun_lulus'     => $request->tahun_lulus,
            'status'          => $request->status,
            'total_legalisir' => $request->total_legalisir,
            'jurusan'         => $request->jurusan,
            'no_telepon'      => $request->no_telepon,
            'email'           => $request->email,
            'alamat'          => $request->alamat,
        ]);

        return redirect()->route('operator.alumni')
            ->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Alumni $alumni): RedirectResponse
    {
        $alumni->delete();
        return redirect()->route('operator.alumni')
            ->with('success', 'Data alumni berhasil dihapus.');
    }
}
