@extends('layouts.app')
@section('title', 'Detail Dokter')
@section('content')
<a href="{{ route('dokter.index') }}">&larr; Kembali ke Daftar Dokter</a>
<h2>{{ $dokter->nama }}</h2>
<p>Spesialisasi: {{ $dokter->spesialisasi }}</p>
<p>No. SIP: {{ $dokter->no_sip }}</p>
@endsection
