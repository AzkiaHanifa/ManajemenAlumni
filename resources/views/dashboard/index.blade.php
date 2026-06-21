<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Tracer Study</title>
    <style>
        /* Base Reset & Typography */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; padding: 40px 20px; }
        .container { max-width: 1100px; margin: 0 auto; }

        /* Header Style */
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-section h2 { color: #1e293b; font-size: 28px; font-weight: 700; }
        .header-section p { color: #64748b; margin-top: 5px; }
        .badge { background-color: #0284c7; color: white; padding: 6px 12px; rounded-radius: 4px; border-radius: 20px; font-size: 13px; font-weight: 600; }

        /* Grid & Card Statistics */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); border-left: 5px solid #cbd5e1; transition: transform 0.2s; }
        .card:hover { transform: translateY(-3px); }
        
        /* Card Colors based on Status */
        .card.total { border-left-color: #2563eb; }
        .card.bekerja { border-left-color: #16a34a; }
        .card.kuliah { border-left-color: #06b6d4; }
        .card.wirausaha { border-left-color: #ca8a04; }
        .card.belum { border-left-color: #dc2626; }
        .card.legalisir { border-left-color: #475569; }

        .card-title { font-size: 13px; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 10px; }
        .card-value { font-size: 32px; font-weight: 700; color: #1e293b; }

        /* Footer Action Panel */
        .action-panel { background: white; padding: 20px 30px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-top: 40px; }
        .action-panel p { color: #475569; font-size: 15px; }
        
        /* Button Style */
        .btn { display: inline-block; padding: 10px 20px; background-color: #2563eb; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 14px; transition: background 0.2s; border: none; cursor: pointer; }
        .btn:hover { background-color: #1d4ed8; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-section">
            <div>
                <h2>Dashboard Tracer Study</h2>
                <p>Sistem Informasi Pelacakan Statistik Data Alumni</p>
            </div>
            <div>
                <span class="badge">Laravel 12 Standalone CSS</span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="card total">
                <div class="card-title">Total Alumni</div>
                <div class="card-value">{{ $stats['total_alumni'] }}</div>
            </div>
            <div class="card bekerja">
                <div class="card-title">Alumni Bekerja</div>
                <div class="card-value">{{ $stats['alumni_bekerja'] }}</div>
            </div>
            <div class="card kuliah">
                <div class="card-title">Alumni Kuliah</div>
                <div class="card-value">{{ $stats['alumni_kuliah'] }}</div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="card wirausaha">
                <div class="card-title">Alumni Wirausaha</div>
                <div class="card-value">{{ $stats['alumni_wirausaha'] }}</div>
            </div>
            <div class="card belum">
                <div class="card-title">Belum Bekerja</div>
                <div class="card-value">{{ $stats['belum_bekerja'] }}</div>
            </div>
            <div class="card legalisir">
                <div class="card-title">Total Legalisir Ijazah</div>
                <div class="card-value">{{ $stats['total_legalisir'] }} <span style="font-size: 16px; font-weight: normal; color: #64748b;">lembar</span></div>
            </div>
        </div>

        <div class="action-panel">
            <p>Ingin mengelola data biodata perorangan atau melakukan simulasi tambah/edit data?</p>
            <a href="{{ route('alumni.index') }}" class="btn">Buka Manajemen Alumni &rarr;</a>
        </div>
    </div>

</body>
</html>