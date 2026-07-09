@extends('layouts.app')

@section('content')
<div class="py-8">
    <h1 class="text-xl font-bold mb-4">Selamat datang, {{ auth()->user()->name }}</h1>

    @if ($mahasiswa)
        <div class="bg-white rounded-lg shadow p-6 space-y-3">
            <p class="text-sm text-gray-600">NIM: <span class="font-semibold text-gray-800">{{ $mahasiswa->nim }}</span></p>
            <p class="text-sm text-gray-600">
                Kelas:
                <span class="font-semibold text-gray-800">
                    {{ $mahasiswa->kelas->nama_kelas ?? 'Belum dipetakan oleh Admin' }}
                </span>
            </p>

            <div class="pt-3 flex gap-3">
                <a href="{{ route('tugas.index') }}"
                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded">
                    Lihat Mata Kuliah & Tugas
                </a>

                @if ($mahasiswa->dataIbu)
                    <a href="{{ route('data-ibu.edit', $mahasiswa->dataIbu) }}"
                        class="inline-block bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded">
                        Edit Data Ibu
                    </a>
                @else
                    <a href="{{ route('data-ibu.create') }}"
                        class="inline-block bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded">
                        Isi Data Ibu
                    </a>
                @endif
            </div>
        </div>
    @else
        <p class="text-gray-600 text-sm">Akun Anda belum terhubung ke data mahasiswa.</p>
    @endif
</div>
@endsection