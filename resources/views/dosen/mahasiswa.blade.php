@extends('layouts.app')

@section('content')
<div class="py-8">
    <a href="{{ route('dosen.index') }}" class="text-sm text-gray-500 hover:underline">&larr; Kembali</a>

    <h1 class="text-xl font-bold mt-2 mb-1">{{ $kelasMataKuliah->mataKuliah->nama_mk }}</h1>
    <p class="text-sm text-gray-500 mb-6">Kelas: {{ $kelasMataKuliah->kelas->nama_kelas }}</p>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="p-3">NIM</th>
                    <th class="p-3">Nama Mahasiswa</th>
                    <th class="p-3">Status Tugas</th>
                    <th class="p-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($mahasiswas as $mhs)
                    <tr>
                        <td class="p-3">{{ $mhs->nim }}</td>
                        <td class="p-3">{{ $mhs->user->name }}</td>
                        <td class="p-3">
                            @if ($mhs->tugas)
                                <span @class([
                                    'text-xs font-semibold px-2 py-1 rounded',
                                    'bg-yellow-100 text-yellow-700' => $mhs->tugas->status === 'submitted',
                                    'bg-red-100 text-red-700' => $mhs->tugas->status === 'revisi',
                                    'bg-green-100 text-green-700' => $mhs->tugas->status === 'diterima',
                                ])>
                                    {{ ucfirst($mhs->tugas->status) }}
                                </span>
                            @else
                                <span class="text-xs font-semibold px-2 py-1 rounded bg-gray-100 text-gray-500">
                                    Belum dikumpulkan
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-right">
                            @if ($mhs->tugas)
                                <a href="{{ route('dosen.tugas.detail', $mhs->tugas) }}"
                                    class="text-blue-600 hover:underline font-semibold">
                                    Lihat Detail
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">Belum ada mahasiswa di kelas ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
