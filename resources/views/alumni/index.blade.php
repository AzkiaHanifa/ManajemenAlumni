@extends('layouts.app')

@section('title', 'Data Alumni')
@section('page-title', 'Data Alumni')
@section('page-subtitle', 'Kelola seluruh data alumni sekolah')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Daftar Alumni ({{ $alumnis->total() }})</h3>
        <a href="{{ route('operator.alumni.create') }}" class="btn btn-primary">➕ Tambah Alumni</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th><th>NISN</th><th>Thn Lulus</th><th>Jurusan</th><th>Status</th><th>Tracer</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alumnis as $a)
                <tr>
                    <td><strong>{{ $a->nama }}</strong></td>
                    <td style="font-family:monospace;font-size:12px;">{{ $a->nisn }}</td>
                    <td>{{ $a->tahun_lulus }}</td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $a->jurusan ?? '—' }}</td>
                    <td><span class="{{ $a->label_status['class'] ?? '' }}">{{ $a->label_status['label'] ?? '-' }}</span></td>
                    <td style="text-align:center;">
                        @if($a->tracerStudy) <span style="color:#10b981;">✓</span>
                        @else <span style="color:#ef4444;">✗</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('operator.alumni.edit', $a) }}" class="btn btn-xs btn-outline">Edit</a>
                            <form method="POST" action="{{ route('operator.alumni.destroy', $a) }}" onsubmit="return confirm('Yakin hapus alumni ini?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--text-muted);">Belum ada data alumni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($alumnis->hasPages())
    <div class="pagination-wrap">{{ $alumnis->links() }}</div>
    @endif
</div>
@endsection
