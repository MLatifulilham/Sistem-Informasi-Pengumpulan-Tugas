@extends('layouts.app')

@section('content')
<div class="py-8">
    <h1 class="text-xl font-bold mb-6">Daftar Mata Kuliah & Status Tugas</h1>

    <div class="bg-white rounded-lg shadow divide-y">
        @forelse ($daftarMataKuliah as $kmk)
            <div class="p-4 flex justify-between items-center">
                <div>
                    <p class="font-semibold text-gray-800">{{ $kmk->mataKuliah->nama_mk }}</p>
                    <p class="text-sm text-gray-500">
                        Dosen: {{ $kmk->dosen->user->name ?? '-' }} &bull; {{ $kmk->mataKuliah->sks }} SKS
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    @if ($kmk->tugas_saya)
                        <span @class([
                            'text-xs font-semibold px-2 py-1 rounded',
                            'bg-yellow-100 text-yellow-700' => $kmk->tugas_saya->status === 'submitted',
                            'bg-red-100 text-red-700' => $kmk->tugas_saya->status === 'revisi',
                            'bg-green-100 text-green-700' => $kmk->tugas_saya->status === 'diterima',
                        ])>
                            {{ ucfirst($kmk->tugas_saya->status) }}
                        </span>
                        <a href="{{ route('tugas.edit', $kmk->tugas_saya) }}"
                            class="text-sm text-green-600 hover:underline font-semibold">
                            Edit Tugas
                        </a>
                    @else
                        <span class="text-xs font-semibold px-2 py-1 rounded bg-gray-100 text-gray-500">
                            Belum dikumpulkan
                        </span>
                        <a href="{{ route('tugas.create', $kmk) }}"
                            class="text-sm text-green-600 hover:underline font-semibold">
                            Kumpulkan Tugas
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="p-4 text-sm text-gray-500">Belum ada mata kuliah yang terdaftar untuk kelas Anda.</p>
        @endforelse
    </div>
</div>
@endsection
