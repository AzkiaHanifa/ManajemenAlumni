@extends('layouts.app')
@section('title','Tambah Alumni')
@section('page-title','Tambah Data Alumni')
@section('content')
<div style="max-width:720px;">
<div class="card">
    <div class="card-header">
        <h3>Form Tambah Alumni</h3>
        <a href="{{ route('operator.alumni') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('operator.alumni.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                    @error('nama') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">NISN * <span style="font-size:11px;color:#94a3b8;font-weight:400;">(10 digit integer)</span></label>
                    <input type="number" name="nisn" class="form-control" value="{{ old('nisn') }}" required inputmode="numeric" placeholder="Contoh: 1234567890" oninput="if(this.value.length>10)this.value=this.value.slice(0,10)">
                    @error('nisn') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Lulus *</label>
                    <input type="number" name="tahun_lulus" class="form-control" value="{{ old('tahun_lulus', date('Y')) }}" required min="1990" max="{{ date('Y')+1 }}">
                    @error('tahun_lulus') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan') }}" placeholder="RPL, TKJ, AK, dsb.">
                </div>
                <div class="form-group">
                    <label class="form-label">Status Saat Ini *</label>
                    <select name="status" class="form-control" required>
                        @foreach(['bekerja'=>'Bekerja','kuliah'=>'Kuliah','wirausaha'=>'Wirausaha','belum_bekerja'=>'Belum Bekerja'] as $val=>$lbl)
                        <option value="{{ $val }}" {{ old('status') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Total Legalisir</label>
                    <input type="number" name="total_legalisir" class="form-control" value="{{ old('total_legalisir', 0) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}" placeholder="08xx">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat') }}</textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('operator.alumni') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
