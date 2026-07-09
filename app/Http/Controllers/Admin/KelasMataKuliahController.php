<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\KelasMataKuliah;
use App\Models\MataKuliah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasMataKuliahController extends Controller
{
    /**
     * FR-07 (bagian tampil): daftar penugasan dosen ke kelas/mata kuliah.
     */
    public function index(): View
    {
        $items = KelasMataKuliah::with(['kelas', 'mataKuliah', 'dosen.user'])
            ->latest()
            ->paginate(15);

        return view('admin.kelas-mata-kuliah.index', compact('items'));
    }

    /**
     * Form tambah penugasan baru.
     */
    public function create(): View
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();
        $dosen = Dosen::with('user')->get();

        return view('admin.kelas-mata-kuliah.create', compact('kelas', 'mataKuliah', 'dosen'));
    }

    /**
     * FR-07: Admin menetapkan dosen pengampu untuk mata kuliah pada kelas tertentu.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliahs,id'],
            'dosen_id' => ['required', 'exists:dosens,id'],
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'mata_kuliah_id.required' => 'Mata kuliah wajib dipilih.',
            'dosen_id.required' => 'Dosen pengampu wajib dipilih.',
        ]);

        // Cegah duplikasi mata kuliah pada kelas yang sama
        $exists = KelasMataKuliah::where('kelas_id', $validated['kelas_id'])
            ->where('mata_kuliah_id', $validated['mata_kuliah_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['mata_kuliah_id' => 'Mata kuliah ini sudah ditetapkan pada kelas tersebut.']);
        }

        KelasMataKuliah::create($validated);

        return redirect()
            ->route('admin.kelas-mata-kuliah.index')
            ->with('success', 'Penugasan dosen ke kelas/mata kuliah berhasil ditambahkan.');
    }

    /**
     * Form edit penugasan.
     */
    public function edit(KelasMataKuliah $kelasMataKuliah): View
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();
        $dosen = Dosen::with('user')->get();

        return view('admin.kelas-mata-kuliah.edit', compact('kelasMataKuliah', 'kelas', 'mataKuliah', 'dosen'));
    }

    /**
     * Update penugasan.
     */
    public function update(Request $request, KelasMataKuliah $kelasMataKuliah): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliahs,id'],
            'dosen_id' => ['required', 'exists:dosens,id'],
        ]);

        $exists = KelasMataKuliah::where('kelas_id', $validated['kelas_id'])
            ->where('mata_kuliah_id', $validated['mata_kuliah_id'])
            ->where('id', '!=', $kelasMataKuliah->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['mata_kuliah_id' => 'Mata kuliah ini sudah ditetapkan pada kelas tersebut.']);
        }

        $kelasMataKuliah->update($validated);

        return redirect()
            ->route('admin.kelas-mata-kuliah.index')
            ->with('success', 'Penugasan berhasil diperbarui.');
    }

    /**
     * Hapus penugasan.
     */
    public function destroy(KelasMataKuliah $kelasMataKuliah): RedirectResponse
    {
        $kelasMataKuliah->delete();

        return redirect()
            ->route('admin.kelas-mata-kuliah.index')
            ->with('success', 'Penugasan berhasil dihapus.');
    }
}