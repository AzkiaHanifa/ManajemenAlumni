@extends('layouts.app')
@section('title','Edit Alumni')
@section('page-title','Edit Data Alumni')
@section('content')
<div style="max-width:720px;">
<div class="card">
    <div class="card-header">
        <h3>Edit: {{ $alumni->nama }}</h3>
        <a href="{{ route('operator.alumni') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('operator.alumni.update', $alumni) }}">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $alumni->nama) }}" required>
                    @error('nama') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">NISN *</label>
                    <input type="number" name="nisn" class="form-control" value="{{ old('nisn', $alumni->nisn) }}" required inputmode="numeric" oninput="if(this.value.length>10)this.value=this.value.slice(0,10)">
                    @error('nisn') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Lulus *</label>
                    <input type="number" name="tahun_lulus" class="form-control" value="{{ old('tahun_lulus', $alumni->tahun_lulus) }}" required>
                    @error('tahun_lulus') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $alumni->jurusan) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Status Saat Ini *</label>
                    <select name="status" class="form-control" required>
                        @foreach(['bekerja'=>'Bekerja','kuliah'=>'Kuliah','wirausaha'=>'Wirausaha','belum_bekerja'=>'Belum Bekerja'] as $val=>$lbl)
                        <option value="{{ $val }}" {{ old('status', $alumni->status) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Total Legalisir</label>
                    <input type="number" name="total_legalisir" class="form-control" value="{{ old('total_legalisir', $alumni->total_legalisir) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $alumni->no_telepon) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $alumni->email) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $alumni->alamat) }}</textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('operator.alumni') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">💾 Perbarui</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
