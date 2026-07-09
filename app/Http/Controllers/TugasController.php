<?php

namespace App\Http\Controllers;

use App\Http\Requests\TugasRequest;
use App\Models\KelasMataKuliah;
use App\Models\Tugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TugasController extends Controller
{
    /**
     * FR-09: Mahasiswa melihat daftar mata kuliah sesuai kelasnya,
     * beserta status tugas yang sudah/belum dikumpulkan.
     */
    public function index(): View
    {
        $mahasiswa = auth()->user()->mahasiswa;

        abort_if(! $mahasiswa || ! $mahasiswa->kelas_id, 403,
            'Anda belum dipetakan ke kelas oleh Admin. Hubungi Admin untuk info lebih lanjut.'
        );

        $daftarMataKuliah = KelasMataKuliah::with(['mataKuliah', 'dosen.user'])
            ->where('kelas_id', $mahasiswa->kelas_id)
            ->get()
            ->map(function ($kmk) use ($mahasiswa) {
                $kmk->tugas_saya = Tugas::where('mahasiswa_id', $mahasiswa->id)
                    ->where('kelas_mata_kuliah_id', $kmk->id)
                    ->first();
                return $kmk;
            });

        return view('tugas.index', compact('daftarMataKuliah'));
    }

    /**
     * FR-10: Form pengumpulan tugas baru untuk satu mata kuliah.
     */
    public function create(KelasMataKuliah $kelasMataKuliah): View|RedirectResponse
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $this->authorizeKelas($kelasMataKuliah, $mahasiswa);
        

        $existing = Tugas::where('mahasiswa_id', $mahasiswa->id)
            ->where('kelas_mata_kuliah_id', $kelasMataKuliah->id)
            ->first();

        if ($existing) {
            return redirect()->route('tugas.edit', $existing);
        }

        return view('tugas.create', compact('kelasMataKuliah'));
    }

    /**
     * FR-10 & FR-11: Simpan tugas baru + validasi format file.
     */
    public function store(TugasRequest $request): RedirectResponse
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $validated = $request->validated();

        $filePathDb = $request->file('file_database')->store('tugas/database', 'public');
        $filePathLaporan = $request->file('file_laporan')->store('tugas/laporan', 'public');

        Tugas::create([
            ...$validated,
            'mahasiswa_id' => $mahasiswa->id,
            'file_database' => $filePathDb,
            'file_laporan' => $filePathLaporan,
        ]);

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }

    /**
     * Form edit tugas yang sudah dikumpulkan.
     */
    public function edit(Tugas $tugas): View
    {
        $this->authorizeOwner($tugas);

        return view('tugas.edit', compact('tugas'));
    }

    /**
     * FR-12: Mahasiswa mengedit/memperbarui tugas yang sudah dikumpulkan.
     */
    public function update(TugasRequest $request, Tugas $tugas): RedirectResponse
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

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    private function authorizeKelas(KelasMataKuliah $kmk, $mahasiswa): void
    {
        abort_unless(
            $mahasiswa && $kmk->kelas_id === $mahasiswa->kelas_id,
            403,
            'Anda tidak terdaftar pada mata kuliah/kelas ini.'
        );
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