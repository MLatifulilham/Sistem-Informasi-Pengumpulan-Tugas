@php
    $item = $kelasMataKuliah ?? null;
@endphp

<div class="max-w-lg mx-auto bg-white rounded-lg shadow p-6">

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
        action="{{ $item ? route('admin.kelas-mata-kuliah.update', $item) : route('admin.kelas-mata-kuliah.store') }}"
        class="space-y-4">
        @csrf
        @if ($item)
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
            <select name="kelas_id" class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Pilih Kelas</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" @selected(old('kelas_id', $item->kelas_id ?? '') == $k->id)>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Mata Kuliah</label>
            <select name="mata_kuliah_id" class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Pilih Mata Kuliah</option>
                @foreach ($mataKuliah as $mk)
                    <option value="{{ $mk->id }}" @selected(old('mata_kuliah_id', $item->mata_kuliah_id ?? '') == $mk->id)>
                        {{ $mk->nama_mk }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Dosen Pengampu</label>
            <select name="dosen_id" class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Pilih Dosen</option>
                @foreach ($dosen as $d)
                    <option value="{{ $d->id }}" @selected(old('dosen_id', $item->dosen_id ?? '') == $d->id)>
                        {{ $d->user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded transition">
            Simpan
        </button>
    </form>
</div>
