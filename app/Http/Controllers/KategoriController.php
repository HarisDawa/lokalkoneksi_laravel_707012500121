<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriRequest;
use App\Models\KategoriJasa;

class KategoriController extends Controller
{
    public function index()
    {
        return response()->json(KategoriJasa::orderBy('id')->get());
    }

    public function show($id)
    {
        $kategori = KategoriJasa::find($id);
        if (! $kategori) {
            abort(404, 'Kategori jasa tidak ditemukan');
        }
        return response()->json($kategori);
    }

    public function store(StoreKategoriRequest $request)
    {
        $data = $request->validated();
        if (KategoriJasa::where('nama_kategori', $data['nama_kategori'])->exists()) {
            return response()->json(['message' => 'Nama kategori jasa sudah terdaftar'], 409);
        }

        $kategori = KategoriJasa::create([
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'tingkat_prioritas' => $data['tingkat_prioritas'] ?? 'Sedang',
            'tarif_mulai' => $data['tarif_mulai'] ?? 35000,
        ]);

        return response()->json($kategori, 201);
    }

    public function destroy($id)
    {
        $kategori = KategoriJasa::find($id);
        if (! $kategori) {
            abort(404, 'Kategori jasa tidak ditemukan');
        }
        $kategori->delete();
        return response()->json(['message' => 'Kategori jasa berhasil dihapus']);
    }
}
