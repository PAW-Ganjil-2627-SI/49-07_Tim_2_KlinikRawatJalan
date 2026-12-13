@extends('layouts.klinik')
@section('title', 'Tambah Dokter')
@section('content')
<div class="page-heading"><div><h2>Tambah Dokter</h2><p>Masukkan informasi dokter yang akan didaftarkan.</p></div></div>
<form class="form-card" action="{{ route('dokter.store') }}" method="POST">
    @csrf
    @include('dokter._form')
</form>
@endsection
