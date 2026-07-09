@extends('layouts.app')

@section('content')
<div class="py-8">
    <h1 class="text-xl font-bold mb-6">Kelas & Mata Kuliah yang Diampu</h1>

    <div class="bg-white rounded-lg shadow divide-y">
        @forelse ($daftarKelasMataKuliah as $kmk)
            <div class="p-4 flex justify-between items-center">
                <div>
                    <p class="font-semibold text-gray-800">{{ $kmk->mataKuliah->nama_mk }}</p>
                    <p class="text-sm text-gray-500">
                        Kelas: {{ $kmk->kelas->nama_kelas }} &bull; {{ $kmk->tugas_count }} tugas masuk
                    </p>
                </div>

                <a href="{{ route('dosen.mahasiswa', $kmk) }}"
                    class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded">
                    Lihat Mahasiswa
                </a>
            </div>
        @empty
            <p class="p-4 text-sm text-gray-500">Anda belum ditugaskan mengampu kelas/mata kuliah manapun oleh Admin.</p>
        @endforelse
    </div>
</div>
@endsection
