@extends('layouts.klinik')
@section('title', 'Katalog Obat')
@section('content')
<div class="page-heading">
    <div><h2>Katalog Farmasi</h2><p>Daftar obat, informasi harga, dan ketersediaan stok klinik.</p></div>
    <a href="{{ route('obat.create') }}" class="btn btn-success">+ Tambah Obat</a>
</div>
<div class="table-section"><table>
    <thead><tr><th>Nama Obat</th><th>Kategori</th><th>Sediaan</th><th>Pabrikan</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($daftarObat as $obat)
        <tr>
            <td><strong>{{ $obat->nama_obat }}</strong></td><td>{{ $obat->kategori }}</td><td>{{ $obat->sediaan }}</td><td>{{ $obat->pabrikan }}</td>
            <td>Rp{{ number_format($obat->harga, 0, ',', '.') }}</td><td>{{ $obat->stok }}</td>
            <td class="aksi">
                <a href="{{ route('obat.edit', $obat) }}" class="btn btn-warning btn-small">Edit</a>
                @if(auth()->user()->role === 'admin')
                    <form method="POST" action="{{ route('obat.destroy', $obat) }}" onsubmit="return confirm('Yakin ingin menghapus obat ini?')">
                        @csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-small">Hapus</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="empty-state">Belum ada data obat.</td></tr>
    @endforelse
    </tbody>
</table></div>
<ul>
    @foreach($ringkasan as $r)
        <li>{{ $r->nama }}: {{ $r->obats_count }} obats</li>
    @endforeach
</ul>
@endsection
