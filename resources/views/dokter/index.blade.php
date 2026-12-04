@extends('layouts.app')
@section('title', 'Direktori Dokter')
@section('content')
<h2>Daftar Dokter</h2>
<p>Berikut adalah data dokter yang terdaftar di klinik.</p>

@forelse ($dokters as $d)
<div class="kartu-dokter">
  <h3>{{ $d->nama }}</h3>
  <p>Spesialisasi: {{ $d->spesialisasi }}</p>
  <p>No. SIP: {{ $d->no_sip }}</p>
  <a class="tombol" href="{{ route('dokter.show', $d) }}">Lihat Detail</a>
  <a class="tombol" href="{{ route('dokter.edit', $d) }}">Edit</a>
  @can('hapus-dokter')
  <form action="{{ route('dokter.destroy', $d) }}" method="POST" style="display:inline"
        onsubmit="return confirm('Hapus data ini?')">
    @csrf
    @method('DELETE')
    <button class="tombol" type="submit" style="border:0;cursor:pointer">Hapus</button>
  </form>
  @endcan
</div>
@empty
<p>Belum ada data dokter.</p>
@endforelse
@endsection
