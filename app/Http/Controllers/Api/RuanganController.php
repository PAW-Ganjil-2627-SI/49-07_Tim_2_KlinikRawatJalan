<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RuanganResource;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    // GET /api/ruangan : tampilkan semua data (200)
    public function index()
    {
        return RuanganResource::collection(Ruangan::orderBy('kode')->get());
    }

    // POST /api/ruangan : tambah data (201)
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        return new RuanganResource(Ruangan::create($data));
    }

    // GET /api/ruangan/{ruangan} : tampilkan satu data (200, atau 404 kalau tidak ada)
    public function show(Ruangan $ruangan)
    {
        return new RuanganResource($ruangan);
    }

    // PUT /api/ruangan/{ruangan} : ubah data (200)
    public function update(Request $request, Ruangan $ruangan)
    {
        $data = $request->validate($this->aturan($ruangan->id));

        $ruangan->update($data);

        return new RuanganResource($ruangan);
    }

    // DELETE /api/ruangan/{ruangan} : hapus data (204)
    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();

        return response()->noContent();
    }

    // Aturan validasi. Saat update, kode milik data itu sendiri tidak dianggap kembar.
    private function aturan(?int $id = null): array
    {
        return [
            'kode'          => 'required|max:10|unique:ruangan,kode' . ($id ? ',' . $id : ''),
            'nama_ruangan'  => 'required|max:100',
            'jenis_poli'    => 'required|max:50',
            'lokasi_gedung' => 'required|max:100',
            'status'        => 'required|in:Tersedia,Terpakai,Maintenance',
        ];
    }
}
