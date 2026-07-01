@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang di Sistem Informasi Alumni')

@section('content')
{{-- Redirect otomatis berdasarkan role (seharusnya sudah ditangani route) --}}
@php
    $user = auth()->user();
@endphp
<div class="card">
    <div class="card-body" style="text-align:center; padding: 48px 24px;">
        <div style="font-size: 48px; margin-bottom: 16px;">🎓</div>
        <h2 style="font-size: 22px; font-weight: 800; color: var(--text-main); margin-bottom: 10px;">
            Selamat datang, {{ $user->name }}!
        </h2>
        <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 28px;">
            Sistem Informasi Alumni — silakan akses menu sesuai peran Anda.
        </p>
        @if($user->role->value === 'alumni')
            <a href="{{ route('alumni.dashboard') }}" class="btn btn-primary">Buka Portal Alumni →</a>
        @elseif(in_array($user->role->value, ['admin','operator']))
            <a href="{{ route('operator.dashboard') }}" class="btn btn-primary">Buka Dashboard Operator →</a>
        @elseif($user->role->value === 'kepala_sekolah')
            <a href="{{ route('pimpinan.dashboard') }}" class="btn btn-primary">Buka Dashboard Eksekutif →</a>
        @endif
    </div>
</div>

<div class="stats-grid" style="margin-top: 24px;">
    <div class="stat-card blue">
        <div class="stat-label">Total Alumni</div>
        <div class="stat-value">{{ $stats['total_alumni'] }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Bekerja</div>
        <div class="stat-value">{{ $stats['alumni_bekerja'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kuliah</div>
        <div class="stat-value">{{ $stats['alumni_kuliah'] }}</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Wirausaha</div>
        <div class="stat-value">{{ $stats['alumni_wirausaha'] }}</div>
    </div>
</div>
@endsection
