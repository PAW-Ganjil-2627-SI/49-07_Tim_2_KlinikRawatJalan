@extends('layouts.app')
@section('title', 'Edit Dokter')
@section('content')
<a href="{{ route('dokter.index') }}">&larr; Kembali ke Beranda</a>
<h2>Edit Dokter</h2>

<form action="{{ route('dokter.update', $dokter) }}" method="POST">
  @csrf
  @method('PUT')
  <p>Nama: <input type="text" name="nama" value="{{ old('nama', $dokter->nama) }}" required></p>
  <p>Spesialisasi: <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" required></p>
  <p>No. SIP: <input type="text" name="no_sip" value="{{ old('no_sip', $dokter->no_sip) }}" required></p>
  <button type="submit" class="tombol" style="border:0;cursor:pointer">Update</button>
</form>
@endsection
