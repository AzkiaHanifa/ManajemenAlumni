@extends('layouts.app')

@section('title', 'Tracer Study')
@section('page-title', 'Form Tracer Study')
@section('page-subtitle', 'Bantu kami memahami perjalanan karir Anda setelah lulus')

@section('content')
<div style="max-width:760px;">
    @if($existing)
        <div class="alert alert-info">ℹ️ Anda sudah pernah mengisi tracer study. Data di bawah ini menampilkan isian terakhir — Anda dapat memperbaruinya.</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>📋 Kuesioner Tracer Study</h3>
            <span style="font-size:12px;color:var(--text-muted);">* Wajib diisi</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('alumni.tracer-study.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Status Saat Ini <span style="color:#ef4444">*</span></label>
                    <select name="status_saat_ini" class="form-control" required id="status_select">
                        <option value="">— Pilih status —</option>
                        <option value="bekerja" {{ old('status_saat_ini', $existing?->status_saat_ini) === 'bekerja' ? 'selected' : '' }}>💼 Bekerja (karyawan/PNS)</option>
                        <option value="kuliah" {{ old('status_saat_ini', $existing?->status_saat_ini) === 'kuliah' ? 'selected' : '' }}>📚 Melanjutkan Kuliah</option>
                        <option value="wirausaha" {{ old('status_saat_ini', $existing?->status_saat_ini) === 'wirausaha' ? 'selected' : '' }}>🚀 Wirausaha / Usaha Mandiri</option>
                        <option value="belum_bekerja" {{ old('status_saat_ini', $existing?->status_saat_ini) === 'belum_bekerja' ? 'selected' : '' }}>🔍 Belum Bekerja / Masih Mencari</option>
                    </select>
                    @error('status_saat_ini') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div id="instansi_section">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nama Perusahaan / Instansi / Kampus</label>
                            <input type="text" name="nama_instansi" class="form-control" value="{{ old('nama_instansi', $existing?->nama_instansi) }}" placeholder="Contoh: PT Sumber Makmur / Universitas Gadjah Mada">
                            @error('nama_instansi') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Posisi / Jabatan / Program Studi</label>
                            <input type="text" name="posisi_jabatan" class="form-control" value="{{ old('posisi_jabatan', $existing?->posisi_jabatan) }}" placeholder="Staf Keuangan / Teknik Informatika">
                            @error('posisi_jabatan') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Bidang Studi / Bidang Kerja</label>
                        <input type="text" name="bidang_studi" class="form-control" value="{{ old('bidang_studi', $existing?->bidang_studi) }}" placeholder="Akuntansi, IT, Kesehatan, dsb.">
                        @error('bidang_studi') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Kesesuaian dengan Jurusan Sekolah</label>
                            <select name="kesesuaian_jurusan" class="form-control">
                                <option value="">— Pilih —</option>
                                <option value="sangat_sesuai" {{ old('kesesuaian_jurusan', $existing?->kesesuaian_jurusan) === 'sangat_sesuai' ? 'selected' : '' }}>✅ Sangat Sesuai</option>
                                <option value="sesuai" {{ old('kesesuaian_jurusan', $existing?->kesesuaian_jurusan) === 'sesuai' ? 'selected' : '' }}>👍 Sesuai</option>
                                <option value="kurang_sesuai" {{ old('kesesuaian_jurusan', $existing?->kesesuaian_jurusan) === 'kurang_sesuai' ? 'selected' : '' }}>⚠️ Kurang Sesuai</option>
                                <option value="tidak_sesuai" {{ old('kesesuaian_jurusan', $existing?->kesesuaian_jurusan) === 'tidak_sesuai' ? 'selected' : '' }}>❌ Tidak Sesuai</option>
                            </select>
                            @error('kesesuaian_jurusan') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Rentang Pendapatan per Bulan</label>
                            <select name="rentang_pendapatan" class="form-control">
                                <option value="">— Pilih —</option>
                                <option value="belum_berpendapatan" {{ old('rentang_pendapatan', $existing?->rentang_pendapatan) === 'belum_berpendapatan' ? 'selected' : '' }}>Belum Berpendapatan</option>
                                <option value="dibawah_2jt" {{ old('rentang_pendapatan', $existing?->rentang_pendapatan) === 'dibawah_2jt' ? 'selected' : '' }}>Di bawah Rp 2.000.000</option>
                                <option value="2jt_4jt" {{ old('rentang_pendapatan', $existing?->rentang_pendapatan) === '2jt_4jt' ? 'selected' : '' }}>Rp 2.000.000 – 4.000.000</option>
                                <option value="4jt_6jt" {{ old('rentang_pendapatan', $existing?->rentang_pendapatan) === '4jt_6jt' ? 'selected' : '' }}>Rp 4.000.000 – 6.000.000</option>
                                <option value="diatas_6jt" {{ old('rentang_pendapatan', $existing?->rentang_pendapatan) === 'diatas_6jt' ? 'selected' : '' }}>Di atas Rp 6.000.000</option>
                            </select>
                            @error('rentang_pendapatan') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Lama Waktu Tunggu Kerja (bulan sejak lulus)</label>
                        <input type="number" name="lama_tunggu_kerja" class="form-control" value="{{ old('lama_tunggu_kerja', $existing?->lama_tunggu_kerja) }}" min="0" max="120" placeholder="Contoh: 3 (bulan)">
                        <span class="form-hint">Isi 0 jika langsung bekerja/kuliah setelah lulus.</span>
                        @error('lama_tunggu_kerja') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ceritakan Perjalanan Anda (Opsional)</label>
                    <textarea name="deskripsi_pekerjaan" class="form-control" rows="4" placeholder="Ceritakan pengalaman, tantangan, atau tips untuk adik kelas...">{{ old('deskripsi_pekerjaan', $existing?->deskripsi_pekerjaan) }}</textarea>
                    @error('deskripsi_pekerjaan') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;">
                    <a href="{{ route('alumni.dashboard') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        💾 {{ $existing ? 'Perbarui Data' : 'Simpan Tracer Study' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
