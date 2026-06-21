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
        $alumnis = Alumni::latest()->paginate(10);
        return view('alumni.index', compact('alumnis'));
    }

    public function create(): View
    {
        return view('alumni.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'            => 'required|string|max:255',
            'nisn'            => 'required|string|unique:alumnis,nisn',
            'tahun_lulus'     => 'required|digits:4|integer|min:1900|max:'.(date('Y')+1),
            'status'          => 'required|in:bekerja,kuliah,wirausaha,belum_bekerja',
            'total_legalisir' => 'required|integer|min:0',
        ]);

        Alumni::create($validated);

        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil ditambahkan.');
    }

    public function edit(Alumni $alumni): View
    {
        return view('alumni.edit', compact('alumni'));
    }

    public function update(Request $request, Alumni $alumni): RedirectResponse
    {
        $validated = $request->validate([
            'nama'            => 'required|string|max:255',
            'nisn'            => 'required|string|unique:alumnis,nisn,'.$alumni->id,
            'tahun_lulus'     => 'required|digits:4|integer|min:1900|max:'.(date('Y')+1),
            'status'          => 'required|in:bekerja,kuliah,wirausaha,belum_bekerja',
            'total_legalisir' => 'required|integer|min:0',
        ]);

        $alumni->update($validated);

        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Alumni $alumni): RedirectResponse
    {
        $alumni->delete();
        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil dihapus.');
    }
}