@php
    $tugas = $tugas ?? null;
@endphp

<div class="max-w-xl mx-auto bg-white rounded-lg shadow p-6">

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
        action="{{ $tugas ? route('tugas.update', $tugas) : route('tugas.store') }}"
        enctype="multipart/form-data"
        class="space-y-4">
        @csrf
        @if ($tugas)
            @method('PUT')
        @else
            <input type="hidden" name="kelas_mata_kuliah_id" value="{{ $kelasMataKuliah->id }}">
        @endif

        <div>
            <p class="text-sm text-gray-500">Mata Kuliah</p>
            <p class="font-semibold text-gray-800">
                {{ ($tugas->kelasMataKuliah ?? $kelasMataKuliah)->mataKuliah->nama_mk }}
            </p>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Project</label>
            <input type="text" name="judul_project"
                value="{{ old('judul_project', $tugas->judul_project ?? '') }}"
                class="w-full border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                File Database (.sql)
                @if ($tugas) <span class="text-xs text-gray-400">(kosongkan jika tidak ganti)</span> @endif
            </label>
            <input type="file" name="file_database" accept=".sql"
                class="w-full border rounded px-3 py-2 text-sm">
            @if ($tugas?->file_database)
                <a href="{{ Storage::url($tugas->file_database) }}" target="_blank"
                    class="text-xs text-green-600 hover:underline">Lihat file saat ini</a>
            @endif
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                File Laporan (.doc/.docx)
                @if ($tugas) <span class="text-xs text-gray-400">(kosongkan jika tidak ganti)</span> @endif
            </label>
            <input type="file" name="file_laporan" accept=".doc,.docx"
                class="w-full border rounded px-3 py-2 text-sm">
            @if ($tugas?->file_laporan)
                <a href="{{ Storage::url($tugas->file_laporan) }}" target="_blank"
                    class="text-xs text-green-600 hover:underline">Lihat file saat ini</a>
            @endif
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Link Google Drive</label>
            <input type="url" name="link_gdrive" value="{{ old('link_gdrive', $tugas->link_gdrive ?? '') }}"
                placeholder="https://drive.google.com/..."
                class="w-full border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Link GitHub</label>
            <input type="url" name="link_github" value="{{ old('link_github', $tugas->link_github ?? '') }}"
                placeholder="https://github.com/..."
                class="w-full border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Link YouTube</label>
            <input type="url" name="link_youtube" value="{{ old('link_youtube', $tugas->link_youtube ?? '') }}"
                placeholder="https://youtube.com/..."
                class="w-full border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded transition">
            Simpan
        </button>
    </form>
</div>
