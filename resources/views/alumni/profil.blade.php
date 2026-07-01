@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Alumni')
@section('page-subtitle', 'Kelola informasi profil dan data akun Anda')

@section('styles')
<style>
    .profile-grid { display: grid; grid-template-columns: 280px 1fr; gap: 24px; align-items: start; }
    .profile-avatar { background: linear-gradient(135deg, #0f2238, #2563a8); border-radius: 12px; padding: 32px 24px; text-align: center; color: white; }
    .avatar-circle { width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px; border: 3px solid rgba(255,255,255,.35); }
    .avatar-name { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
    .avatar-nisn { font-size: 12px; opacity: .7; font-family: monospace; margin-bottom: 16px; }
    .avatar-meta { font-size: 13px; opacity: .85; line-height: 1.8; }
    .section-title { font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border); }
</style>
@endsection

@section('content')
@php $user = auth()->user(); $alumni = $user->alumni; @endphp

<div class="profile-grid">
    <div style="display:flex; flex-direction:column; gap:16px;">
        <div class="card">
            <div class="profile-avatar">
                <div class="avatar-circle">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div class="avatar-name">{{ $user->name }}</div>
                @if($alumni)
                    <div class="avatar-nisn">NISN: {{ $alumni->nisn }}</div>
                    <div class="avatar-meta">
                        📚 Lulus {{ $alumni->tahun_lulus }}<br>
                        🏫 Jurusan {{ $alumni->jurusan ?? '-' }}<br>
                        <span class="{{ $alumni->label_status['class'] ?? '' }}" style="font-size:12px; margin-top:8px; display:inline-block;">
                            {{ $alumni->label_status['label'] ?? '-' }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="section-title">Statistik Aktivitas</div>
                @if($alumni)
                <div style="display:flex; flex-direction:column; gap:12px; font-size:14px;">
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-muted);">Tracer Study</span>
                        <strong style="color:{{ $alumni->tracerStudy ? '#10b981' : '#ef4444' }}">
                            {{ $alumni->tracerStudy ? '✓ Sudah diisi' : '✗ Belum diisi' }}
                        </strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-muted);">Total Legalisir</span>
                        <strong>{{ $alumni->total_legalisir ?? 0 }} lembar</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-muted);">Pengajuan</span>
                        <strong>{{ $alumni->legalisirs()->count() }} pengajuan</strong>
                    </div>
                </div>
                @else
                <p style="font-size:13px; color:var(--text-muted);">Data alumni tidak terhubung.</p>
                @endif
            </div>
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:20px;">
        {{-- Update Password --}}
        <div class="card">
            <div class="card-header"><h3>🔑 Ubah Password</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('alumni.profil.password') }}" style="max-width:480px;">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                        @error('current_password') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control" required minlength="8" placeholder="Minimal 8 karakter">
                        @error('password') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password baru">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Password Baru</button>
                </form>
            </div>
        </div>

        {{-- Data Akun --}}
        <div class="card">
            <div class="card-header">
                <h3>👤 Informasi Akun</h3>
            </div>
            <div class="card-body">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; max-width:600px;">
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Nama</div>
                        <div style="font-size:15px; font-weight:600;">{{ $user->name }}</div>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Email</div>
                        <div style="font-size:15px;">{{ $user->email }}</div>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Role</div>
                        <span class="badge disetujui">{{ $user->role->value }}</span>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Bergabung Sejak</div>
                        <div style="font-size:14px; color:var(--text-muted);">{{ $user->created_at->format('d F Y') }}</div>
                    </div>
                    @if($alumni)
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">No. Telepon</div>
                        <div style="font-size:14px;">{{ $alumni->no_telepon ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Email Alternatif</div>
                        <div style="font-size:14px;">{{ $alumni->email ?? '—' }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if($alumni)
        {{-- Data Alumni (Read) --}}
        <div class="card">
            <div class="card-header">
                <h3>🎓 Data Profil Alumni</h3>
                <a href="{{ route('alumni.tracer-study.form') }}" class="btn btn-sm btn-outline">Update Tracer Study</a>
            </div>
            <div class="card-body">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">NISN</div>
                        <div style="font-family:monospace; font-size:15px; font-weight:700;">{{ $alumni->nisn }}</div>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Tahun Lulus</div>
                        <div style="font-size:15px;">{{ $alumni->tahun_lulus }}</div>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Jurusan</div>
                        <div style="font-size:14px;">{{ $alumni->jurusan ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Status</div>
                        <span class="{{ $alumni->label_status['class'] ?? '' }}">{{ $alumni->label_status['label'] ?? '-' }}</span>
                    </div>
                    @if($alumni->tracerStudy)
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Instansi / Kampus</div>
                        <div style="font-size:14px;">{{ $alumni->tracerStudy->nama_instansi ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:4px;">Posisi / Prodi</div>
                        <div style="font-size:14px;">{{ $alumni->tracerStudy->posisi_jabatan ?? '—' }}</div>
                    </div>
                    @endif
                </div>
                @if($alumni->alamat)
                <div style="margin-top:16px;">
                    <div class="form-label" style="margin-bottom:4px;">Alamat</div>
                    <div style="font-size:14px; color:var(--text-muted);">{{ $alumni->alamat }}</div>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
