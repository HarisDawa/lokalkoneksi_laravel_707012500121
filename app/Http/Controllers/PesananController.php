<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePesananRequest;
use App\Http\Requests\UpdatePesananRequest;
use App\Models\KategoriJasa;
use App\Models\PesananJasa;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PesananController extends Controller
{
    public function index()
    {
        return response()->json(
            PesananJasa::with(['kategori:id,nama_kategori,tingkat_prioritas', 'user:id,name,email'])
                ->latest()
                ->get()
        );
    }

    public function show($id)
    {
        return response()->json($this->findPesanan($id));
    }

    public function store(StorePesananRequest $request)
    {
        $data = $request->safe()->only([
            'kategori_id', 'nama_pemesan', 'lokasi_alamat', 'keterangan', 'estimasi_tarif',
        ]);
        $kategori = KategoriJasa::findOrFail($data['kategori_id']);
        $data['estimasi_tarif'] = $data['estimasi_tarif'] ?? $kategori->tarif_mulai ?? 50000;
        $data['status'] = 'Menunggu Konfirmasi';

        if ($request->hasFile('foto')) {
            $data = [...$data, ...$this->storeFoto($request->file('foto'))];
        }

        $pesanan = $request->user()->pesanans()->create($data);

        return response()->json(
            $pesanan->load(['kategori:id,nama_kategori,tingkat_prioritas', 'user:id,name,email']),
            201
        );
    }

    public function update(UpdatePesananRequest $request, $id)
    {
        $pesanan = $this->findOwnedPesanan($request, $id);
        $data = $request->safe()->only([
            'lokasi_alamat', 'keterangan', 'estimasi_tarif', 'status',
        ]);

        if ($request->hasFile('foto')) {
            $this->deleteFoto($pesanan);
            $data = [...$data, ...$this->storeFoto($request->file('foto'))];
        } elseif ($request->boolean('remove_foto')) {
            $this->deleteFoto($pesanan);
            $data = [...$data, 'foto_path' => null, 'foto_name' => null];
        }

        $pesanan->update($data);

        return response()->json(
            $pesanan->load(['kategori:id,nama_kategori,tingkat_prioritas', 'user:id,name,email'])
        );
    }

    public function destroy(Request $request, $id)
    {
        $pesanan = $this->findOwnedPesanan($request, $id);
        $this->deleteFoto($pesanan);
        $pesanan->delete();

        return response()->json(['message' => 'Pesanan jasa berhasil dihapus']);
    }

    public function foto($id): StreamedResponse
    {
        $pesanan = $this->findPesanan($id);
        $disk = Storage::disk('local');

        if (! $pesanan->foto_path || ! $disk->exists($pesanan->foto_path)) {
            abort(404, 'Foto lampiran pesanan tidak ditemukan');
        }

        return $disk->response($pesanan->foto_path, $pesanan->foto_name, [], 'inline');
    }

    private function findPesanan($id): PesananJasa
    {
        $pesanan = PesananJasa::with(['kategori:id,nama_kategori,tingkat_prioritas', 'user:id,name,email'])
            ->find($id);

        if (! $pesanan) {
            abort(404, 'Pesanan jasa tidak ditemukan');
        }

        return $pesanan;
    }

    private function findOwnedPesanan(Request $request, $id): PesananJasa
    {
        $pesanan = $this->findPesanan($id);

        if ($pesanan->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah pesanan jasa ini');
        }

        return $pesanan;
    }

    private function storeFoto(UploadedFile $file): array
    {
        return [
            'foto_path' => $file->store('pesanans', 'local'),
            'foto_name' => $file->getClientOriginalName(),
        ];
    }

    private function deleteFoto(PesananJasa $pesanan): void
    {
        if ($pesanan->foto_path) {
            Storage::disk('local')->delete($pesanan->foto_path);
        }
    }
}
