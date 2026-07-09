<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TugasRequest;
use App\Models\KelasMataKuliah;
use App\Models\Tugas;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    /**
     * FR-09: Daftar mata kuliah sesuai kelas mahasiswa + status tugas.
     */
    public function index(): JsonResponse
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (! $mahasiswa || ! $mahasiswa->kelas_id) {
            return response()->json([
                'message' => 'Anda belum dipetakan ke kelas oleh Admin.',
            ], 403);
        }

        $daftarMataKuliah = KelasMataKuliah::with(['mataKuliah', 'dosen.user'])
            ->where('kelas_id', $mahasiswa->kelas_id)
            ->get()
            ->map(function ($kmk) use ($mahasiswa) {
                $tugas = Tugas::where('mahasiswa_id', $mahasiswa->id)
                    ->where('kelas_mata_kuliah_id', $kmk->id)
                    ->first();

                return [
                    'kelas_mata_kuliah_id' => $kmk->id,
                    'mata_kuliah' => $kmk->mataKuliah->nama_mk,
                    'sks' => $kmk->mataKuliah->sks,
                    'dosen' => $kmk->dosen->user->name,
                    'tugas' => $tugas,
                ];
            });

        return response()->json($daftarMataKuliah);
    }

    /**
     * FR-10 & FR-11: Simpan tugas baru dari mobile (multipart/form-data).
     */
    public function store(TugasRequest $request): JsonResponse
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $validated = $request->validated();

        $filePathDb = $request->file('file_database')->store('tugas/database', 'public');
        $filePathLaporan = $request->file('file_laporan')->store('tugas/laporan', 'public');

        $tugas = Tugas::create([
            ...$validated,
            'mahasiswa_id' => $mahasiswa->id,
            'file_database' => $filePathDb,
            'file_laporan' => $filePathLaporan,
        ]);

        return response()->json([
            'message' => 'Tugas berhasil dikumpulkan.',
            'tugas' => $tugas,
        ], 201);
    }

    /**
     * Detail 1 tugas milik mahasiswa yang login.
     */
    public function show(Tugas $tugas): JsonResponse
    {
        $this->authorizeOwner($tugas);

        $tugas->load('kelasMataKuliah.mataKuliah');

        return response()->json($tugas);
    }

    /**
     * FR-12: Update tugas yang sudah dikumpulkan.
     */
    public function update(TugasRequest $request, Tugas $tugas): JsonResponse
    {
        $this->authorizeOwner($tugas);

        $validated = $request->validated();

        if ($request->hasFile('file_database')) {
            if ($tugas->file_database) {
                Storage::disk('public')->delete($tugas->file_database);
            }
            $validated['file_database'] = $request->file('file_database')->store('tugas/database', 'public');
        }

        if ($request->hasFile('file_laporan')) {
            if ($tugas->file_laporan) {
                Storage::disk('public')->delete($tugas->file_laporan);
            }
            $validated['file_laporan'] = $request->file('file_laporan')->store('tugas/laporan', 'public');
        }

        $tugas->update($validated);

        return response()->json([
            'message' => 'Tugas berhasil diperbarui.',
            'tugas' => $tugas,
        ]);
    }

    private function authorizeOwner(Tugas $tugas): void
    {
        abort_unless(
            $tugas->mahasiswa_id === auth()->user()->mahasiswa?->id,
            403,
            'Anda tidak memiliki akses ke tugas ini.'
        );
    }
}
