<?php

namespace App\Http\Controllers;

use App\Http\Requests\DataIbuRequest;
use App\Models\DataIbu;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DataIbuController extends Controller
{
    /**
     * Tampilkan form isi/edit data ibu milik mahasiswa yang login.
     */
    public function create(): View|RedirectResponse
    {
        $mahasiswa = auth()->user()->mahasiswa;

        // Kalau sudah pernah mengisi, arahkan ke halaman edit
        if ($mahasiswa->dataIbu) {
            return redirect()->route('data-ibu.edit', $mahasiswa->dataIbu);
        }

        return view('data-ibu.create');
    }

    /**
     * Simpan data ibu baru.
     */
    public function store(DataIbuRequest $request): RedirectResponse
    {
        $mahasiswa = auth()->user()->mahasiswa;

        // Cegah mahasiswa mengisi dua kali lewat request langsung
        if ($mahasiswa->dataIbu) {
            return redirect()
                ->route('data-ibu.edit', $mahasiswa->dataIbu)
                ->with('info', 'Anda sudah mengisi data ibu sebelumnya.');
        }

        DataIbu::create([
            ...$request->validated(),
            'mahasiswa_id' => $mahasiswa->id,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Data ibu berhasil disimpan.');
    }

    /**
     * Tampilkan form edit data ibu.
     */
    public function edit(DataIbu $dataIbu): View
    {
        $this->authorizeAccess($dataIbu);

        return view('data-ibu.edit', compact('dataIbu'));
    }

    /**
     * Perbarui data ibu.
     */
    public function update(DataIbuRequest $request, DataIbu $dataIbu): RedirectResponse
    {
        $this->authorizeAccess($dataIbu);

        $dataIbu->update($request->validated());

        return redirect()
            ->route('dashboard')
            ->with('success', 'Data ibu berhasil diperbarui.');
    }

    /**
     * Pastikan data ibu yang diakses memang milik mahasiswa yang login.
     */
    private function authorizeAccess(DataIbu $dataIbu): void
    {
        abort_unless(
            $dataIbu->mahasiswa_id === auth()->user()->mahasiswa?->id,
            403,
            'Anda tidak memiliki akses ke data ini.'
        );
    }
}