@extends('layouts.klinik')
@section('title', 'Edit Dokter')
@section('content')
<div class="page-heading"><div><h2>Edit Data Dokter</h2><p>Perbarui informasi dokter, lalu simpan perubahan.</p></div></div>
<form class="form-card" action="{{ route('dokter.update', $dokter) }}" method="POST">
    @csrf
    @method('PUT')
    @include('dokter._form')
</form>
@endsection
