<?php

namespace App\Http\Controllers;

use App\Models\KelasMataKuliah;
use App\Models\Tugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DosenController extends Controller
{
    /**
     * FR-13 (bagian 1): Dosen melihat daftar kelas/mata kuliah yang diampu.
     */
    public function index(): View
    {
        $dosen = auth()->user()->dosen;

        $daftarKelasMataKuliah = KelasMataKuliah::with(['kelas', 'mataKuliah'])
            ->where('dosen_id', $dosen->id)
            ->withCount('tugas')
            ->get();

        return view('dosen.index', compact('daftarKelasMataKuliah'));
    }

    /**
     * FR-13 (bagian 2): Dosen melihat daftar mahasiswa & status tugas
     * pada satu kelas/mata kuliah yang diampu.
     */
    public function mahasiswaList(KelasMataKuliah $kelasMataKuliah): View
    {
        $this->authorizeDosen($kelasMataKuliah);

        $mahasiswas = $kelasMataKuliah->kelas
            ->mahasiswas()
            ->with(['user'])
            ->get()
            ->map(function ($mhs) use ($kelasMataKuliah) {
                $mhs->tugas = Tugas::where('mahasiswa_id', $mhs->id)
                    ->where('kelas_mata_kuliah_id', $kelasMataKuliah->id)
                    ->first();
                return $mhs;
            });

        return view('dosen.mahasiswa', compact('kelasMataKuliah', 'mahasiswas'));
    }

    /**
     * FR-14: Dosen melihat detail berkas tugas mahasiswa.
     */
    public function tugasDetail(Tugas $tugas): View
    {
        $this->authorizeTugas($tugas);

        $tugas->load(['mahasiswa.user', 'kelasMataKuliah.mataKuliah', 'kelasMataKuliah.kelas']);

        return view('dosen.tugas-detail', compact('tugas'));
    }

    /**
     * Opsional (PRD open question): dosen memberi status/catatan pada tugas.
     */
    public function updateStatus(Request $request, Tugas $tugas): RedirectResponse
    {
        $this->authorizeTugas($tugas);

        $validated = $request->validate([
            'status' => ['required', 'in:submitted,revisi,diterima'],
        ]);

        $tugas->update($validated);

        return redirect()
            ->route('dosen.tugas.detail', $tugas)
            ->with('success', 'Status tugas berhasil diperbarui.');
    }

    /**
     * Pastikan kelas_mata_kuliah ini memang diampu oleh dosen yang login.
     */
    private function authorizeDosen(KelasMataKuliah $kmk): void
    {
        abort_unless(
            $kmk->dosen_id === auth()->user()->dosen?->id,
            403,
            'Anda tidak mengampu kelas/mata kuliah ini.'
        );
    }

    /**
     * Pastikan tugas ini berasal dari kelas/mata kuliah yang diampu dosen yang login.
     */
    private function authorizeTugas(Tugas $tugas): void
    {
        abort_unless(
            $tugas->kelasMataKuliah->dosen_id === auth()->user()->dosen?->id,
            403,
            'Anda tidak memiliki akses ke tugas ini.'
        );
    }
}