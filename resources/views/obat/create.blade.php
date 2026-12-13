@extends('layouts.klinik')
@section('title', 'Tambah Obat')
@section('content')
<div class="page-heading"><div><h2>Tambah Obat Baru</h2><p>Lengkapi informasi obat yang akan ditambahkan ke katalog farmasi.</p></div></div>
<form class="form-card" method="POST" action="{{ route('obat.store') }}">
    @csrf
    @include('obat._form', ['obat' => new \App\Models\Obat])
    <div class="form-aksi"><button type="submit" class="btn btn-success">Simpan Obat</button><a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a></div>
</form>
@endsection
