@extends('layouts.klinik')
@section('title', 'Dashboard')
@section('content')
<div class="page-heading">
    <div><h2>Dashboard Klinik</h2><p>Selamat datang, {{ Auth::user()->name }}. Pilih modul yang ingin kamu kelola.</p></div>
</div>
<div class="dashboard-grid">
    <article class="card"><div class="card-icon">RM</div><h3>Manajemen Pasien</h3><p>Kelola profil pasien, nomor rekam medis, dan kontak darurat.</p><a href="{{ route('pasien.index') }}">Buka modul pasien →</a></article>
    <article class="card"><div class="card-icon">DR</div><h3>Manajemen Dokter</h3><p>Kelola data dokter, spesialisasi, dan nomor SIP.</p><a href="{{ route('dokter.index') }}">Buka modul dokter →</a></article>
    <article class="card"><div class="card-icon">RG</div><h3>Manajemen Ruangan</h3><p>Kelola ruang poliklinik dan status ketersediaannya.</p><a href="{{ route('ruangan.index') }}">Buka modul ruangan →</a></article>
    <article class="card"><div class="card-icon">OB</div><h3>Manajemen Obat</h3><p>Kelola katalog farmasi, harga, dan stok obat.</p><a href="{{ route('obat.index') }}">Buka modul obat →</a></article>
</div>
@endsection
