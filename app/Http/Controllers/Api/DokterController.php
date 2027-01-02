<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DokterResource;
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

    // GET /api/dokter -> 200
    public function index()
    {
        return DokterResource::collection(Dokter::all());
    }

    // POST /api/dokter -> 201 (kolom kosong -> 422)
    public function store(Request $request)
    {
        return new DokterResource(Dokter::create($request->validate($this->rules())));
    }

    // GET /api/dokter/{dokter} -> 200 (tidak ada -> 404)
    public function show(Dokter $dokter)
    {
        return new DokterResource($dokter);
    }

    // PUT /api/dokter/{dokter} -> 200
    public function update(Request $request, Dokter $dokter)
    {
        $dokter->update($request->validate($this->rules()));
        return new DokterResource($dokter);
    }

    // DELETE /api/dokter/{dokter} -> 204
    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return response()->noContent();
    }

    
}
