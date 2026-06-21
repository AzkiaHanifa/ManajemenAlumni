<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alumni - Tracer Study</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; padding: 40px 20px; }
        .container { max-width: 1100px; margin: 0 auto; }

        /* Alert Notification */
        .alert { background-color: #dcfce7; border-left: 5px solid #16a34a; color: #14532d; padding: 15px; rounded-radius: 6px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: 600; }

        /* Header top action */
        .top-bar { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; }
        .top-bar h2 { color: #1e293b; font-size: 24px; }
        
        /* Buttons */
        .btn { display: inline-block; padding: 8px 16px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; border: none; transition: background 0.2s; }
        .btn-primary { background-color: #2563eb; color: white; }
        .btn-primary:hover { background-color: #1d4ed8; }
        .btn-secondary { background-color: #64748b; color: white; margin-bottom: 8px; padding: 6px 12px; font-size: 12px; }
        .btn-secondary:hover { background-color: #475569; }
        .btn-warning { background-color: #ca8a04; color: white; }
        .btn-warning:hover { background-color: #a16207; }
        .btn-danger { background-color: #dc2626; color: white; }
        .btn-danger:hover { background-color: #b91c1c; }

        /* Table Design */
        .table-responsive { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        th { background-color: #1e293b; color: white; padding: 14px 18px; font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
        td { padding: 14px 18px; border-bottom: 1px solid #e2e8f0; color: #334155; }
        tr:hover td { background-color: #f8fafc; }

        /* Status Badge Labels */
        .status-badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 700; text-transform: capitalize; }
        .status-badge.bekerja { background-color: #dcfce7; color: #16a34a; }
        .status-badge.kuliah { background-color: #ecfeff; color: #0891b2; }
        .status-badge.wirausaha { background-color: #fef9c3; color: #ca8a04; }
        .status-badge.belum_bekerja { background-color: #fee2e2; color: #dc2626; }

        .action-group { display: flex; gap: 8px; }
        .empty-state { text-align: center; padding: 40px; color: #64748b; font-style: italic; }
    </style>
</head>
<body>

    <div class="container">
        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">&larr; Dashboard Utama</a>
        
        <div class="top-bar">
            <div>
                <h2>Tabel Manajemen Alumni</h2>
            </div>
            <a href="{{ route('alumni.create') }}" class="btn btn-primary">+ Tambah Alumni Baru</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>NISN</th>
                        <th>Tahun Lulus</th>
                        <th>Status Tracer</th>
                        <th>Beban Legalisir</th>
                        <th style="width: 160px; text-align: center;">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alumnis as $alumni)
                        <tr>
                            <td style="font-weight: 600; color: #1e293b;">{{ $alumni->nama }}</td>
                            <td style="font-family: monospace; font-size: 13px;">{{ $alumni->nisn }}</td>
                            <td>{{ $alumni->tahun_lulus }}</td>
                            <td>
                                <span class="status-badge {{ $alumni->status }}">
                                    {{ str_replace('_', ' ', $alumni->status) }}
                                </span>
                            </td>
                            <td>{{ $alumni->total_legalisir }} lembar</td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('alumni.edit', $alumni->id) }}" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                                    
                                    <form action="{{ route('alumni.destroy', $alumni->id) }}" method="POST" onsubmit="return confirm('Hapus data alumni ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Data MySQL kosong. Silakan gunakan tombol tambah untuk menguji sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>