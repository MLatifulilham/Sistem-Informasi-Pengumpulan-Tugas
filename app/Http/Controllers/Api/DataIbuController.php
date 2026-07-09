<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DataIbuRequest;
use App\Models\DataIbu;
use Illuminate\Http\JsonResponse;

class DataIbuController extends Controller
{
    /**
     * Ambil data ibu milik mahasiswa yang login (kalau sudah pernah isi).
     */
    public function show(): JsonResponse
    {
        $dataIbu = auth()->user()->mahasiswa?->dataIbu;

        if (! $dataIbu) {
            return response()->json(['message' => 'Data ibu belum diisi.'], 404);
        }

        return response()->json($dataIbu);
    }

    /**
     * Simpan data ibu baru dari mobile.
     */
    public function store(DataIbuRequest $request): JsonResponse
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if ($mahasiswa->dataIbu) {
            return response()->json([
                'message' => 'Anda sudah mengisi data ibu sebelumnya.',
                'data_ibu' => $mahasiswa->dataIbu,
            ], 409);
        }

        $dataIbu = DataIbu::create([
            ...$request->validated(),
            'mahasiswa_id' => $mahasiswa->id,
        ]);

        return response()->json([
            'message' => 'Data ibu berhasil disimpan.',
            'data_ibu' => $dataIbu,
        ], 201);
    }

    /**
     * Update data ibu yang sudah ada.
     */
    public function update(DataIbuRequest $request, DataIbu $dataIbu): JsonResponse
    {
        abort_unless(
            $dataIbu->mahasiswa_id === auth()->user()->mahasiswa?->id,
            403,
            'Anda tidak memiliki akses ke data ini.'
        );

        $dataIbu->update($request->validated());

        return response()->json([
            'message' => 'Data ibu berhasil diperbarui.',
            'data_ibu' => $dataIbu,
        ]);
    }
}
