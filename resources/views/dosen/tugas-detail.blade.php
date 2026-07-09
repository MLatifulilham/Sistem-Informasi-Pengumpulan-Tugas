@extends('layouts.app')

@section('content')
<div class="py-8">
    <a href="{{ route('dosen.mahasiswa', $tugas->kelasMataKuliah) }}" class="text-sm text-gray-500 hover:underline">
        &larr; Kembali ke daftar mahasiswa
    </a>

    <div class="max-w-xl mx-auto bg-white rounded-lg shadow p-6 mt-4 space-y-4">
        <div>
            <p class="text-sm text-gray-500">Mahasiswa</p>
            <p class="font-semibold text-gray-800">
                {{ $tugas->mahasiswa->user->name }} ({{ $tugas->mahasiswa->nim }})
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Mata Kuliah</p>
            <p class="font-semibold text-gray-800">
                {{ $tugas->kelasMataKuliah->mataKuliah->nama_mk }} &bull; {{ $tugas->kelasMataKuliah->kelas->nama_kelas }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Judul Project</p>
            <p class="font-semibold text-gray-800">{{ $tugas->judul_project }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">File Database (.sql)</p>
                @if ($tugas->file_database)
                    <a href="{{ Storage::url($tugas->file_database) }}" target="_blank"
                        class="text-green-600 hover:underline text-sm font-semibold">Unduh File</a>
                @else
                    <span class="text-sm text-gray-400">Tidak ada</span>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">File Laporan (.doc/.docx)</p>
                @if ($tugas->file_laporan)
                    <a href="{{ Storage::url($tugas->file_laporan) }}" target="_blank"
                        class="text-green-600 hover:underline text-sm font-semibold">Unduh File</a>
                @else
                    <span class="text-sm text-gray-400">Tidak ada</span>
                @endif
            </div>
        </div>

        <div class="space-y-2">
            @if ($tugas->link_gdrive)
                <p class="text-sm">
                    <span class="text-gray-500">Google Drive:</span>
                    <a href="{{ $tugas->link_gdrive }}" target="_blank" class="text-blue-600 hover:underline">{{ $tugas->link_gdrive }}</a>
                </p>
            @endif
            @if ($tugas->link_github)
                <p class="text-sm">
                    <span class="text-gray-500">GitHub:</span>
                    <a href="{{ $tugas->link_github }}" target="_blank" class="text-blue-600 hover:underline">{{ $tugas->link_github }}</a>
                </p>
            @endif
            @if ($tugas->link_youtube)
                <p class="text-sm">
                    <span class="text-gray-500">YouTube:</span>
                    <a href="{{ $tugas->link_youtube }}" target="_blank" class="text-blue-600 hover:underline">{{ $tugas->link_youtube }}</a>
                </p>
            @endif
        </div>

        <hr>

        <form method="POST" action="{{ route('dosen.tugas.update-status', $tugas) }}" class="flex items-center gap-3">
            @csrf
            @method('PUT')
            <label class="text-sm font-semibold text-gray-700">Status:</label>
            <select name="status" class="border rounded px-3 py-1.5 text-sm">
                <option value="submitted" @selected($tugas->status === 'submitted')>Submitted</option>
                <option value="revisi" @selected($tugas->status === 'revisi')>Revisi</option>
                <option value="diterima" @selected($tugas->status === 'diterima')>Diterima</option>
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-1.5 rounded">
                Simpan Status
            </button>
        </form>
    </div>
</div>
@endsection
