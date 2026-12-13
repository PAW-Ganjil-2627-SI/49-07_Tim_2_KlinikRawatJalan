@extends('layouts.klinik')
@section('title', 'Daftar Pasien')
@section('content')
<div class="page-heading">
    <div><h2>Daftar Pasien</h2><p>Kelola profil pasien, nomor rekam medis, domisili, dan kontak darurat.</p></div>
    <a class="btn btn-success" href="{{ route('pasien.create') }}">+ Tambah Pasien</a>
</div>
<div class="panel">
    <form class="search" method="GET" action="{{ route('pasien.index') }}">
        <input name="search" value="{{ $search }}" placeholder="Cari nama atau nomor rekam medis">
        <button class="btn" type="submit">Cari</button>
        <a class="btn btn-secondary" href="{{ route('pasien.index') }}">Reset</a>
    </form>
    <div class="table-section"><table>
        <thead><tr><th>No. RM</th><th>Nama</th><th>Tanggal Lahir</th><th>Domisili</th><th>Kontak Darurat</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($pasien as $p)
            <tr>
                <td>{{ $p->rm }}</td><td><strong>{{ $p->nama }}</strong></td>
                <td>{{ $p->tgl_lahir ? $p->tgl_lahir->format('d-m-Y') : '-' }}</td>
                <td>{{ $p->domisili }}</td><td>{{ $p->kontak_nama }} — {{ $p->kontak_telp }}</td>
                <td class="aksi">
                    <a class="btn btn-warning btn-small" href="{{ route('pasien.edit', $p) }}">Edit</a>
                    @if(auth()->user()->role === 'admin')
                        <form method="POST" action="{{ route('pasien.destroy', $p) }}" onsubmit="return confirm('Yakin hapus data pasien ini?')">
                            @csrf @method('DELETE')<button class="btn btn-danger btn-small" type="submit">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty-state">Belum ada data pasien.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="pagination">{{ $pasien->links() }}</div>
</div>
@endsection
