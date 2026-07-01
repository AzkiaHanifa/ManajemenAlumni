@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun dan hak akses pengguna sistem')

@section('styles')
<style>
    .role-badge { padding: 3px 9px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
    .role-alumni         { background: #dbeafe; color: #1d4ed8; }
    .role-admin          { background: #fee2e2; color: #dc2626; }
    .role-kepala_sekolah { background: #ede9fe; color: #7c3aed; }
    .modal-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 200; align-items: center; justify-content: center; }
    .modal-backdrop.open { display: flex; }
    .modal { background: white; border-radius: 12px; padding: 28px; width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
    .modal h3 { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
    .modal .meta { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
    .search-row { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; }
    .role-option { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border: 1.5px solid var(--border); border-radius: 8px; cursor: pointer; transition: all .15s; margin-bottom: 8px; }
    .role-option:hover { border-color: #2563a8; background: #f0f6ff; }
    .role-option.selected { border-color: #2563a8; background: #eff6ff; }
    .role-dot { width: 14px; height: 14px; border-radius: 50%; border: 2px solid #cbd5e1; transition: all .15s; flex-shrink: 0; }
    .role-option.selected .role-dot { background: #2563a8; border-color: #2563a8; }
    .role-info .rname { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 2px; }
    .role-info .rdesc { font-size: 12px; color: var(--text-muted); }
</style>
@endsection

@section('content')
<form method="GET" class="search-row">
    <input type="text" name="cari" class="form-control" style="flex:1; min-width:200px;"
        placeholder="🔍 Cari nama atau email..." value="{{ $cari }}">
    <select name="role" class="form-control" style="width:200px;" onchange="this.form.submit()">
        <option value="">Semua Role</option>
        @foreach($roles as $r)
            <option value="{{ $r->value }}" {{ $role === $r->value ? 'selected' : '' }}>
                {{ $r->label() }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
    @if($cari || $role)
        <a href="{{ route('operator.pengguna') }}" class="btn btn-outline">Reset</a>
    @endif
</form>

<div class="card">
    <div class="card-header">
        <h3>Daftar Pengguna ({{ $users->total() }})</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Data Alumni</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td style="color:var(--text-light);">{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                        <strong>{{ $u->name }}</strong>
                        @if($u->id === auth()->id())
                            <span style="font-size:11px; color:var(--text-muted); margin-left:4px;">(Anda)</span>
                        @endif
                    </td>
                    <td style="font-size:13px;">{{ $u->email }}</td>
                    <td>
                        <span class="role-badge role-{{ $u->role->value }}">
                            {{ $u->role->label() }}
                        </span>
                    </td>
                    <td style="font-size:13px; color:var(--text-muted);">
                        @if($u->alumni)
                            {{ $u->alumni->nama }}
                            <span style="font-family:monospace; font-size:11px;">({{ $u->alumni->nisn }})</span>
                        @else
                            <em>—</em>
                        @endif
                    </td>
                    <td style="font-size:12px; color:var(--text-muted);">{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        @if($u->id !== auth()->id())
                        <div style="display:flex; gap:6px;">
                            <button class="btn btn-xs btn-outline"
                                onclick="bukaModalRole({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->role->value }}')">
                                Ubah Role
                            </button>
                            <button class="btn btn-xs btn-warning"
                                onclick="bukaModalPass({{ $u->id }}, '{{ addslashes($u->name) }}')">
                                Reset Pass
                            </button>
                        </div>
                        @else
                            <span style="font-size:12px; color:var(--text-muted);">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="pagination-wrap">{{ $users->links() }}</div>
    @endif
</div>

{{-- Modal Ubah Role --}}
<div class="modal-backdrop" id="modalRole" onclick="tutupModal('modalRole', event)">
    <div class="modal">
        <h3>Ubah Role Pengguna</h3>
        <p class="meta" id="roleModalMeta">—</p>
        <form method="POST" id="roleForm">
            @csrf @method('PATCH')
            @php
                $roleDescriptions = [
                    'admin'          => 'Akses penuh ke seluruh fitur sistem',
                    'alumni'         => 'Akses portal alumni, tracer study, legalisir',
                    'kepala_sekolah' => 'Lihat dashboard & laporan saja (read-only)',
                ];
            @endphp
            @foreach($roles as $r)
            <div class="role-option" id="opt_{{ $r->value }}" onclick="selectRole('{{ $r->value }}')">
                <div class="role-dot" id="dot_{{ $r->value }}"></div>
                <input type="radio" name="role" value="{{ $r->value }}" id="radio_{{ $r->value }}" style="display:none">
                <div class="role-info">
                    <div class="rname">
                        <span class="role-badge role-{{ $r->value }}">{{ $r->label() }}</span>
                    </div>
                    <div class="rdesc">{{ $roleDescriptions[$r->value] ?? '' }}</div>
                </div>
            </div>
            @endforeach
            <div style="display:flex; gap:10px; margin-top:20px;">
                <button type="button"
                    onclick="document.getElementById('modalRole').classList.remove('open')"
                    class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Reset Password --}}
<div class="modal-backdrop" id="modalPass" onclick="tutupModal('modalPass', event)">
    <div class="modal">
        <h3>Reset Password</h3>
        <p class="meta" id="passModalMeta">—</p>
        <form method="POST" id="passForm">
            @csrf @method('PATCH')
            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" required
                    minlength="8" placeholder="Minimal 8 karakter">
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control"
                    required placeholder="Ulangi password baru">
            </div>
            <div style="display:flex; gap:10px;">
                <button type="button"
                    onclick="document.getElementById('modalPass').classList.remove('open')"
                    class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-danger" style="flex:1;">Reset Password</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function selectRole(value) {
    document.querySelectorAll('.role-option').forEach(el => el.classList.remove('selected'));
    document.querySelectorAll('.role-dot').forEach(el => {
        el.style.background = '';
        el.style.borderColor = '#cbd5e1';
    });
    const opt   = document.getElementById('opt_'   + value);
    const dot   = document.getElementById('dot_'   + value);
    const radio = document.getElementById('radio_' + value);
    if (opt)   opt.classList.add('selected');
    if (dot)   { dot.style.background = '#2563a8'; dot.style.borderColor = '#2563a8'; }
    if (radio) radio.checked = true;
}

function bukaModalRole(id, nama, roleNow) {
    document.getElementById('roleModalMeta').textContent = 'Pengguna: ' + nama;
    document.getElementById('roleForm').action = '/operator/pengguna/' + id + '/role';
    selectRole(roleNow);
    document.getElementById('modalRole').classList.add('open');
}

function bukaModalPass(id, nama) {
    document.getElementById('passModalMeta').textContent = 'Reset password untuk: ' + nama;
    document.getElementById('passForm').action = '/operator/pengguna/' + id + '/password';
    document.getElementById('modalPass').classList.add('open');
}

function tutupModal(id, e) {
    if (!e || e.target === document.getElementById(id)) {
        document.getElementById(id).classList.remove('open');
    }
}
</script>
@endsection
