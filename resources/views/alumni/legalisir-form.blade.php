@extends('layouts.app')

@section('title', 'Pengajuan Legalisir')
@section('page-title', 'Pengajuan Legalisir Online')
@section('page-subtitle', 'Upload berkas dan ajukan legalisir dokumen sekolah')

@section('styles')
<style>
    .upload-zone { border: 2px dashed #cbd5e1; border-radius: 10px; padding: 28px; text-align: center; background: #f8fafc; cursor: pointer; transition: border-color .2s, background .2s; }
    .upload-zone:hover, .upload-zone.dragover { border-color: #2563a8; background: #eff6ff; }
    .upload-zone .icon { font-size: 32px; margin-bottom: 10px; }
    .upload-zone p { font-size: 13px; color: #64748b; }
    .upload-zone .hint { font-size: 12px; color: #94a3b8; margin-top: 4px; }
    .upload-zone input[type=file] { display: none; }
    .file-name { font-size: 12px; color: #16a34a; margin-top: 8px; font-weight: 600; }
    .step-badge { width: 28px; height: 28px; border-radius: 50%; background: var(--primary-light); color: white; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0; }
    .steps-header { display: flex; gap: 16px; align-items: flex-start; margin-bottom: 24px; }
    .steps-header .step { display: flex; gap: 10px; align-items: center; flex: 1; font-size: 13px; font-weight: 600; color: var(--text-muted); }
    .steps-header .step.active { color: var(--primary-light); }
</style>
@endsection

@section('content')
<div style="display:grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start;">

    <div class="card">
        <div class="card-header">
            <h3>📄 Form Pengajuan Legalisir</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('alumni.legalisir.store') }}" enctype="multipart/form-data" id="legalisirForm">
                @csrf

                <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="form-group">
                        <label class="form-label">Jenis Dokumen <span style="color:#ef4444">*</span></label>
                        <select name="jenis_dokumen" class="form-control" required>
                            <option value="">— Pilih —</option>
                            <option value="Ijazah" {{ old('jenis_dokumen') === 'Ijazah' ? 'selected' : '' }}>Ijazah</option>
                            <option value="Transkrip Nilai" {{ old('jenis_dokumen') === 'Transkrip Nilai' ? 'selected' : '' }}>Transkrip Nilai / SKHUN</option>
                            <option value="Sertifikat Kompetensi" {{ old('jenis_dokumen') === 'Sertifikat Kompetensi' ? 'selected' : '' }}>Sertifikat Kompetensi</option>
                            <option value="Surat Keterangan Lulus" {{ old('jenis_dokumen') === 'Surat Keterangan Lulus' ? 'selected' : '' }}>Surat Keterangan Lulus</option>
                        </select>
                        @error('jenis_dokumen') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah Lembar <span style="color:#ef4444">*</span></label>
                        <input type="number" name="jumlah_legalisir" class="form-control" value="{{ old('jumlah_legalisir', 1) }}" min="1" max="20" required>
                        @error('jumlah_legalisir') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Keperluan Legalisir <span style="color:#ef4444">*</span></label>
                    <input type="text" name="keperluan" class="form-control" value="{{ old('keperluan') }}" required placeholder="Contoh: Melamar kerja di PT ABC / Daftar kuliah S1">
                    @error('keperluan') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Upload Scan Ijazah / Dokumen Asli <span style="color:#ef4444">*</span></label>
                    <div class="upload-zone" onclick="document.getElementById('file_ijazah').click()">
                        <div class="icon">📎</div>
                        <p>Klik untuk memilih file atau drag & drop</p>
                        <div class="hint">PDF, JPG, PNG • Maks. 5MB</div>
                        <div class="file-name" id="label_ijazah"></div>
                        <input type="file" id="file_ijazah" name="file_ijazah" accept=".pdf,.jpg,.jpeg,.png" onchange="showFileName(this, 'label_ijazah')">
                    </div>
                    @error('file_ijazah') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Upload Scan KTP / Identitas Diri <span style="color:#ef4444">*</span></label>
                    <div class="upload-zone" onclick="document.getElementById('file_ktp').click()">
                        <div class="icon">🪪</div>
                        <p>Klik untuk memilih file KTP / Kartu Pelajar</p>
                        <div class="hint">PDF, JPG, PNG • Maks. 2MB</div>
                        <div class="file-name" id="label_ktp"></div>
                        <input type="file" id="file_ktp" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" onchange="showFileName(this, 'label_ktp')">
                    </div>
                    @error('file_ktp') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:8px;">
                    <a href="{{ route('alumni.dashboard') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">📤 Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:16px;">
        <div class="card">
            <div class="card-header"><h3>📋 Riwayat Pengajuan</h3></div>
            <div class="card-body" style="padding:0;">
                @forelse($riwayat as $r)
                <div style="padding:14px 20px; border-bottom:1px solid var(--border); @if($loop->last) border-bottom:none @endif">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                        <div>
                            <div style="font-size:13px; font-weight:700; color:var(--text-main);">{{ $r->nomor_pengajuan }}</div>
                            <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">{{ $r->jenis_dokumen }} · {{ $r->jumlah_legalisir }} lembar</div>
                            <div style="font-size:11px; color:var(--text-light); margin-top:2px;">{{ $r->created_at->format('d M Y') }}</div>
                            @if($r->catatan_operator)
                                <div style="font-size:12px; color:#7f1d1d; background:#fee2e2; padding:4px 8px; border-radius:4px; margin-top:6px;">💬 {{ $r->catatan_operator }}</div>
                            @endif
                        </div>
                        <span class="badge {{ $r->status }}">{{ $r->label_status['label'] }}</span>
                    </div>
                </div>
                @empty
                <div style="padding:24px; text-align:center; color:var(--text-muted); font-size:13px;">
                    Belum ada pengajuan legalisir.
                </div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>ℹ️ Panduan Pengajuan</h3></div>
            <div class="card-body">
                <div style="display:flex; flex-direction:column; gap:12px;">
                    @foreach([['1','Upload dokumen dan KTP yang jelas & tidak buram'], ['2','Pengajuan akan diproses 1–3 hari kerja'], ['3','Pantau status di halaman ini atau dashboard'], ['4','Dokumen yang sudah dilegalisir dapat diambil di sekolah']] as $step)
                    <div style="display:flex; gap:10px; align-items:flex-start;">
                        <div class="step-badge" style="margin-top:1px;">{{ $step[0] }}</div>
                        <span style="font-size:13px; color:var(--text-main); line-height:1.5;">{{ $step[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showFileName(input, labelId) {
    const label = document.getElementById(labelId);
    if (input.files && input.files[0]) {
        label.textContent = '✅ ' + input.files[0].name;
    }
}
</script>
@endsection
