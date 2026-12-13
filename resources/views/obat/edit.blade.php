@extends('layouts.klinik')
@section('title', 'Edit Obat')
@section('content')
<div class="page-heading"><div><h2>Edit Data Obat</h2><p>Perbarui informasi obat, kemudian simpan perubahan.</p></div></div>
<form class="form-card" method="POST" action="{{ route('obat.update', $obat) }}">
    @csrf
    @method('PUT')
    @include('obat._form')
    <div class="form-aksi"><button type="submit" class="btn btn-success">Simpan Perubahan</button><a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a></div>
</form>
@endsection
