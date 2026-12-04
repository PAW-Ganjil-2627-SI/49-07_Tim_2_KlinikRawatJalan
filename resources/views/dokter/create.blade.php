@extends('layouts.app')
@section('title', 'Tambah Dokter')
@section('content')
<a href="{{ route('dokter.index') }}">&larr; Kembali ke Beranda</a>
<h2>Tambah Dokter</h2>

<form action="{{ route('dokter.store') }}" method="POST">
  @csrf
  <p>Nama: <input type="text" name="nama" value="{{ old('nama') }}" required></p>
  <p>Spesialisasi: <input type="text" name="spesialisasi" value="{{ old('spesialisasi') }}" required></p>
  <p>No. SIP: <input type="text" name="no_sip" value="{{ old('no_sip') }}" required></p>
  <button type="submit" class="tombol" style="border:0;cursor:pointer">Simpan</button>
</form>
@endsection
