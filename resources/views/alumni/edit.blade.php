<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alumni - Tracer Study</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; padding: 40px 20px; }
        .form-container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        
        h2 { margin-bottom: 25px; color: #1e293b; font-size: 22px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        
        .form-group { margin-bottom: 20px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px; }
        input, select { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; color: #334155; outline: none; }
        input:focus, select:focus { border-color: #16a34a; box-shadow: 0 0 0 3px rgba(22,163,74,0.1); }
        
        .error-msg { color: #dc2626; font-size: 12px; margin-top: 5px; font-weight: 500; }
        .is-invalid { border-color: #dc2626; }

        .btn-group { display: flex; justify-content: flex-end; gap: 10px; margin-top: 30px; }
        .btn { padding: 10px 20px; border-radius: 6px; font-weight: 600; font-size: 14px; cursor: pointer; text-decoration: none; border: none; }
        .btn-submit { background-color: #16a34a; color: white; }
        .btn-submit:hover { background-color: #15803d; }
        .btn-cancel { background-color: #e2e8f0; color: #475569; }
        .btn-cancel:hover { background-color: #cbd5e1; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Edit Data Alumni</h2>
        
        <form action="{{ route('alumni.update', $alumni->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="@error('nama') is-invalid @enderror" value="{{ old('nama', $alumni->nama) }}" required>
                @error('nama') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nisn">Nomor Induk Siswa Nasional (NISN)</label>
                <input type="text" id="nisn" name="nisn" class="@error('nisn') is-invalid @enderror" value="{{ old('nisn', $alumni->nisn) }}" required>
                @error('nisn') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tahun_lulus">Tahun Lulus</label>
                    <input type="number" id="tahun_lulus" name="tahun_lulus" class="@error('tahun_lulus') is-invalid @enderror" value="{{ old('tahun_lulus', $alumni->tahun_lulus) }}" required>
                    @error('tahun_lulus') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="total_legalisir">Jumlah Legalisir</label>
                    <input type="number" id="total_legalisir" name="total_legalisir" class="@error('total_legalisir') is-invalid @enderror" value="{{ old('total_legalisir', $alumni->total_legalisir) }}" min="0" required>
                    @error('total_legalisir') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="status">Status Saat Ini</label>
                <select id="status" name="status" class="@error('status') is-invalid @enderror" required>
                    <option value="bekerja" {{ old('status', $alumni->status) == 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                    <option value="kuliah" {{ old('status', $alumni->status) == 'kuliah' ? 'selected' : '' }}>Kuliah / Lanjut Studi</option>
                    <option value="wirausaha" {{ old('status', $alumni->status) == 'wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                    <option value="belum_bekerja" {{ old('status', $alumni->status) == 'belum_bekerja' ? 'selected' : '' }}>Belum Bekerja</option>
                </select>
                @error('status') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="btn-group">
                <a href="{{ route('alumni.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-submit">Perbarui Data</button>
            </div>
        </form>
    </div>

</body>
</html>