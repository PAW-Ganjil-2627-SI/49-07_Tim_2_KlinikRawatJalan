@extends('layouts.klinik')
@section('title', 'Detail Dokter')
@section('content')
<div class="page-heading"><div><h2>Detail Dokter</h2><p>Informasi lengkap dokter yang terdaftar.</p></div><a href="{{ route('dokter.index') }}" class="btn btn-secondary">Kembali</a></div>
<div class="panel">
    <h3>{{ $dokter->nama }}</h3>
    <p><strong>Spesialisasi:</strong> {{ $dokter->spesialisasi }}</p>
    <p><strong>No. SIP:</strong> {{ $dokter->no_sip }}</p>
    <a class="btn btn-warning" href="{{ route('dokter.edit', $dokter) }}">Edit Data</a>
</div>
@endsection
