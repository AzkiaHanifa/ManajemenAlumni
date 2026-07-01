@extends('layouts.app')

@section('title', 'Verifikasi Berkas')
@section('page-title', 'Verifikasi Berkas Legalisir')
@section('page-subtitle', 'Tinjau, setujui, atau tolak pengajuan legalisir alumni')

@section('styles')
<style>
    .status-tabs { display: flex; gap: 0; border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; margin-bottom: 24px; }
    .status-tab { flex: 1; padding: 10px 16px; text-align: center; text-decoration: none; font-size: 13px; font-weight: 600; color: var(--text-muted); background: white; border-right: 1px solid var(--border); transition: all .15s; }
    .status-tab:last-child { border-right: none; }
    .status-tab:hover { background: var(--surface-alt); }
    .status-tab.active { background: var(--primary-light); color: white; }
    .count-pill { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: 11px; background: rgba(255,255,255,.25); margin-left: 4px; }
    .status-tab:not(.active) .count-pill { background: var(--surface-alt); color: var(--text-muted); }
    .modal-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 200; align-items: center; justify-content: center; }
    .modal-backdrop.open { display: flex; }
    .modal { background: white; border-radius: 12px; padding: 28px; width: 100%; max-width: 460px; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
    .modal h3 { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
    .modal .meta { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; }
    .action-btns { display: flex; gap: 8px; }
    .btn-approve { background: #10b981; color: white; }
    .btn-approve:hover { background: #059669; }
    .btn-reject  { background: #ef4444; color: white; }
    .btn-reject:hover  { background: #dc2626; }
    .file-link { display: inline-flex; align-items: center; gap: 4px; color: var(--primary-light); font-size: 12px; text-decoration: none; }
    .file-link:hover { text-decoration: underline; }
</style>
@endsection

@section('content')
<div class="status-tabs">
    @foreach(['menunggu' => ['⏳ Menunggu', $counts['menunggu']], 'diproses' => ['🔄 Diproses', $counts['diproses']], 'disetujui' => ['✅ Disetujui', $counts['disetujui']], 'ditolak' => ['❌ Ditolak', $counts['ditolak']], 'semua' => ['📋 Semua', array_sum($counts)]] as $key => [$label, $count])
    <a href="{{ route('operator.verifikasi', ['status' => $key]) }}" class="status-tab {{ $status === $key ? 'active' : '' }}">
        {{ $label }} <span class="count-pill">{{ $count }}</span>
    </a>
    @endforeach
</div>

<div class="card">
    <div class="card-header">
        <h3>Daftar Pengajuan ({{ ucfirst($status) }})</h3>
        <span style="font-size:13px; color:var(--text-muted);">{{ $pengajuans->total() }} pengajuan</span>
    </div>
    <div class="table-wrap">
        @if($pengajuans->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No. Pengajuan</th>
                    <th>Alumni</th>
                    <th>NISN</th>
                    <th>Dokumen</th>
                    <th>Lembar</th>
                    <th>Keperluan</th>
                    <th>Berkas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengajuans as $p)
                <tr>
                    <td><strong style="font-family:monospace; font-size:12px;">{{ $p->nomor_pengajuan }}</strong></td>
                    <td>{{ $p->alumni?->nama ?? '—' }}</td>
                    <td style="font-family:monospace; font-size:12px;">{{ $p->alumni?->nisn ?? '—' }}</td>
                    <td>{{ $p->jenis_dokumen }}</td>
                    <td style="text-align:center;">{{ $p->jumlah_legalisir }}</td>
                    <td style="max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ $p->keperluan }}">{{ $p->keperluan }}</td>
                    <td>
                        @if($p->file_ijazah)
                            <a href="{{ Storage::url($p->file_ijazah) }}" target="_blank" class="file-link">📎 Ijazah</a><br>
                        @endif
                        @if($p->file_ktp)
                            <a href="{{ Storage::url($p->file_ktp) }}" target="_blank" class="file-link">🪪 KTP</a>
                        @endif
                    </td>
                    <td style="white-space:nowrap;">{{ $p->created_at->format('d M Y') }}</td>
                    <td><span class="badge {{ $p->status }}">{{ $p->label_status['label'] }}</span></td>
                    <td>
                        @if(in_array($p->status, ['menunggu','diproses']))
                        <button class="btn btn-xs btn-primary" onclick="bukaModal({{ $p->id }}, '{{ $p->nomor_pengajuan }}', '{{ addslashes($p->alumni?->nama ?? '-') }}')">
                            Tinjau
                        </button>
                        @else
                        <span style="font-size:12px; color:var(--text-muted);">
                            @if($p->catatan_operator) 💬 {{ Str::limit($p->catatan_operator, 30) }} @else — @endif
                        </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div style="padding:40px; text-align:center; color:var(--text-muted);">
            Tidak ada pengajuan dengan status <strong>{{ $status }}</strong>.
        </div>
        @endif
    </div>
    @if($pengajuans->hasPages())
    <div class="pagination-wrap">{{ $pengajuans->links() }}</div>
    @endif
</div>

<!-- Modal Tinjau -->
<div class="modal-backdrop" id="modalBackdrop" onclick="tutupModal(event)">
    <div class="modal" id="modalContent">
        <h3>Tinjau Pengajuan</h3>
        <p class="meta" id="modalMeta">—</p>
        <form method="POST" id="modalForm">
            @csrf
            <div class="form-group">
                <label class="form-label">Ubah Status</label>
                <select name="status" class="form-control" id="modalStatus">
                    <option value="diproses">🔄 Tandai Sedang Diproses</option>
                    <option value="disetujui">✅ Setujui Pengajuan</option>
                    <option value="ditolak">❌ Tolak Pengajuan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Catatan untuk Alumni (opsional)</label>
                <textarea name="catatan_operator" class="form-control" rows="3" placeholder="Contoh: Berkas kurang jelas, silakan upload ulang..."></textarea>
            </div>
            <div class="action-btns">
                <button type="button" onclick="tutupModal()" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function bukaModal(id, nomor, nama) {
    document.getElementById('modalMeta').textContent = nomor + ' — ' + nama;
    document.getElementById('modalForm').action = '/operator/verifikasi/' + id;
    document.getElementById('modalBackdrop').classList.add('open');
}
function tutupModal(e) {
    if (!e || e.target === document.getElementById('modalBackdrop')) {
        document.getElementById('modalBackdrop').classList.remove('open');
    }
}
</script>
@endsection
