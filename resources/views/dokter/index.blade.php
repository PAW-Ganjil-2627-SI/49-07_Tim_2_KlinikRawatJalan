@extends('layouts.klinik')
@section('title', 'Direktori Dokter')
@section('content')
<th>Ruangan</th>
<tb>{{ $dokter->ruangan->nama_ruangan ?? 'Belum ditentukan'}}</tb>
<div class="page-heading">
    <div><h2>Daftar Dokter</h2><p>Informasi dokter dan spesialisasi yang tersedia di klinik.</p></div>
    <a class="btn btn-success" href="{{ route('dokter.create') }}">+ Tambah Dokter</a>
</div>
<div class="dashboard-grid">
    @forelse ($dokters as $d)
        <article class="kartu-dokter">
            <div class="card-icon">DR</div>
            <h3>{{ $d->nama }}</h3>
            <p><strong>Spesialisasi:</strong> {{ $d->spesialisasi }}</p>
            <p><strong>No. SIP:</strong> {{ $d->no_sip }}</p>
            <div class="actions">
                <a class="btn" href="{{ route('dokter.show', $d) }}">Detail</a>
                <a class="btn btn-warning" href="{{ route('dokter.edit', $d) }}">Edit</a>
                @if(auth()->user()->role === 'admin')
                    <form action="{{ route('dokter.destroy', $d) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data dokter ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Hapus</button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="panel empty-state">Belum ada data dokter. Silakan tambahkan dokter baru.</div>
    @endforelse
</div>
@endsection
