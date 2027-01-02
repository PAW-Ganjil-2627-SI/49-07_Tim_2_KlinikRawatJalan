<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'         => 'required|max:100',
            'spesialisasi' => 'required|max:50',
            'no_sip'       => 'required|max:50',
        ];
    }

    // READ (daftar)
    public function index()
    {
        return view('dokter.index', ['dokters' => Dokter::all()]);
    }

    // CREATE (form)
    public function create()
    {
        return view('dokter.create');
    }

    // CREATE (simpan)
    public function store(Request $request)
    {
        Dokter::create($request->validate($this->rules()));
        return redirect()->route('dokter.index')->with('success', 'Data berhasil disimpan');
    }

    // READ (detail)
    public function show(Dokter $dokter)
    {
        return view('dokter.show', compact('dokter'));
    }

    // UPDATE (form)
    public function edit(Dokter $dokter)
    {
        return view('dokter.edit', compact('dokter'));
    }

    // UPDATE (simpan)
    public function update(Request $request, Dokter $dokter)
    {
        $dokter->update($request->validate($this->rules()));
        return redirect()->route('dokter.index')->with('success', 'Data berhasil diubah');
    }

    // DELETE
    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokter.index')->with('success', 'Data berhasil dihapus');
    }

    // DokterController@index(Request $request)
    public function index(Request $request) {
    $ruangans = Ruangan::all();
    $query = Dokter::With('Ruangan');
    if ($request->filled('ruangan_id')) $query->where('ruangan_id', $request->ruangan_id);
    $dokters = $query->get();
    return view('dokter'.'index', compact('dokters', 'ruangans'));
    }

}
