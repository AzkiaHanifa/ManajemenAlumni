@extends('layouts.app')

@section('title', 'Posting Info Karir')
@section('page-title', 'Manajemen Info Karir & Beasiswa')
@section('page-subtitle', 'Tambah dan kelola info karir untuk alumni')

@section('styles')
<style>
    .page-grid { display: grid; grid-template-columns: 380px 1fr; gap: 24px; align-items: start; }
    .tipe-pill { padding: 3px 9px; border-radius: 4px; font-size: 11px; font-weight: 700; }
    .tipe-lowongan_kerja { background: #dbeafe; color: #1d4ed8; }
    .tipe-beasiswa  { background: #ede9fe; color: #7c3aed; }
    .tipe-magang    { background: #fef3c7; color: #b45309; }
    .tipe-info_lainnya { background: #dcfce7; color: #15803d; }
</style>
@endsection

@section('content')
<div class="page-grid">
    <!-- Form Tambah -->
    <div class="card" style="position:sticky; top:80px;">
        <div class="card-header"><h3>➕ Tambah Info Baru</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('operator.karir.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Tipe <span style="color:#ef4444">*</span></label>
                    <select name="tipe" class="form-control" required>
                        <option value="lowongan_kerja" {{ old('tipe') === 'lowongan_kerja' ? 'selected' : '' }}>💼 Lowongan Kerja</option>
                        <option value="beasiswa" {{ old('tipe') === 'beasiswa' ? 'selected' : '' }}>🎓 Beasiswa</option>
                        <option value="magang" {{ old('tipe') === 'magang' ? 'selected' : '' }}>🔬 Magang</option>
                        <option value="info_lainnya" {{ old('tipe') === 'info_lainnya' ? 'selected' : '' }}>📢 Info Lainnya</option>
                    </select>
                    @error('tipe') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Judul / Posisi <span style="color:#ef4444">*</span></label>
                    <input type="text" name="judul_posisi" class="form-control" value="{{ old('judul_posisi') }}" required placeholder="Staff Administrasi / Beasiswa Unggulan 2025">
                    @error('judul_posisi') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Perusahaan / Instansi <span style="color:#ef4444">*</span></label>
                    <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan') }}" required placeholder="PT Sumber Makmur / Kemendikbud">
                    @error('nama_perusahaan') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Lokasi <span style="color:#ef4444">*</span></label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}" required placeholder="Bandung / Remote / Seluruh Indonesia">
                    @error('lokasi') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi <span style="color:#ef4444">*</span></label>
                    <textarea name="deskripsi" class="form-control" rows="4" required placeholder="Deskripsi lengkap posisi/beasiswa...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Persyaratan</label>
                    <textarea name="persyaratan" class="form-control" rows="3" placeholder="Minimal SMA/SMK, pengalaman 1 tahun, dsb.">{{ old('persyaratan') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Kontak Pendaftaran</label>
                    <input type="text" name="kontak_pendaftaran" class="form-control" value="{{ old('kontak_pendaftaran') }}" placeholder="Email / WhatsApp / Link pendaftaran">
                </div>
                <div class="form-group">
                    <label class="form-label">Batas Pendaftaran</label>
                    <input type="date" name="batas_pendaftaran" class="form-control" value="{{ old('batas_pendaftaran') }}">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">📢 Publikasikan</button>
            </form>
        </div>
    </div>

    <!-- Daftar -->
    <div class="card">
        <div class="card-header">
            <h3>Daftar Info Karir ({{ $lowongans->total() }})</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tipe</th>
                        <th>Judul</th>
                        <th>Perusahaan</th>
                        <th>Lokasi</th>
                        <th>Batas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowongans as $l)
                    <tr>
                        <td><span class="tipe-pill tipe-{{ $l->tipe }}">{{ $l->label_tipe['label'] }}</span></td>
                        <td><strong>{{ $l->judul_posisi }}</strong></td>
                        <td style="font-size:13px;">{{ $l->nama_perusahaan }}</td>
                        <td style="font-size:13px; color:var(--text-muted);">{{ $l->lokasi }}</td>
                        <td style="font-size:12px; color:var(--text-muted);">
                            {{ $l->batas_pendaftaran ? $l->batas_pendaftaran->format('d M Y') : '—' }}
                        </td>
                        <td>
                            @if($l->is_aktif)
                                <span class="badge disetujui">Aktif</span>
                            @else
                                <span class="badge ditolak">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <form method="POST" action="{{ route('operator.karir.toggle', $l) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-xs {{ $l->is_aktif ? 'btn-outline' : 'btn-success' }}" title="{{ $l->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        {{ $l->is_aktif ? '⏸' : '▶' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('operator.karir.delete', $l) }}" onsubmit="return confirm('Hapus info ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:32px; color:var(--text-muted);">
                            Belum ada info karir. Tambahkan melalui form di kiri.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($lowongans->hasPages())
        <div class="pagination-wrap">{{ $lowongans->links() }}</div>
        @endif
    </div>
</div>
@endsection
