<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    /**
     * FR-08 (bagian tampil): daftar mahasiswa & kelas saat ini.
     */
    public function index(): View
    {
        $mahasiswas = Mahasiswa::with(['user', 'kelas'])
            ->latest()
            ->paginate(15);

        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('admin.mahasiswa.index', compact('mahasiswas', 'kelas'));
    }

    /**
     * FR-08: Admin memetakan mahasiswa ke kelas tertentu.
     */
    public function updateKelas(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
        ]);

        $mahasiswa->update($validated);

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', "Mahasiswa {$mahasiswa->user->name} berhasil dipetakan ke kelas.");
    }
}