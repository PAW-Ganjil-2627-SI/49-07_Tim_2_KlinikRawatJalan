@extends('layouts.klinik')
@section('title', 'Daftar Ruangan')
@section('content')
<div class="page-heading">
    <div><h2>Daftar Ruang Poliklinik</h2><p>Kelola nama ruangan, lokasi gedung, jenis poli, dan status ketersediaan.</p></div>
    @can('create', \App\Models\Ruangan::class)
        <a href="{{ route('ruangan.create') }}" class="btn btn-success">+ Tambah Ruangan</a>
    @endcan
</div>
<div class="table-section"><table>
    <thead><tr><th>Kode</th><th>Nama Ruangan</th><th>Jenis Poli</th><th>Lokasi Gedung</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($daftarRuangan as $r)
        <tr>
            <td><strong>{{ $r->kode }}</strong></td><td>{{ $r->nama_ruangan }}</td><td>{{ $r->jenis_poli }}</td><td>{{ $r->lokasi_gedung }}</td>
            <td><span class="badge {{ strtolower($r->status) }}">{{ $r->status }}</span></td>
            <td class="aksi">
                @can('update', $r)<a href="{{ route('ruangan.edit', $r->id) }}" class="btn btn-warning btn-small">Edit</a>@endcan
                @can('delete', $r)
                    <form action="{{ route('ruangan.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
                        @csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-small">Hapus</button>
                    </form>
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="empty-state">Belum ada data ruangan.</td></tr>
    @endforelse
    </tbody>
</table></div>
@endsection
