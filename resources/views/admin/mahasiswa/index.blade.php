@extends('layouts.app')

@section('content')
<div class="py-8">
    <h1 class="text-xl font-bold mb-6">Pemetaan Mahasiswa ke Kelas</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="p-3">NIM</th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Kelas Saat Ini</th>
                    <th class="p-3">Ubah Kelas</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($mahasiswas as $mhs)
                    <tr>
                        <td class="p-3">{{ $mhs->nim }}</td>
                        <td class="p-3">{{ $mhs->user->name }}</td>
                        <td class="p-3">
                            @if ($mhs->kelas)
                                <span class="text-xs font-semibold px-2 py-1 rounded bg-green-100 text-green-700">
                                    {{ $mhs->kelas->nama_kelas }}
                                </span>
                            @else
                                <span class="text-xs font-semibold px-2 py-1 rounded bg-gray-100 text-gray-500">
                                    Belum dipetakan
                                </span>
                            @endif
                        </td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.mahasiswa.update-kelas', $mhs) }}"
                                class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="kelas_id" class="border rounded px-2 py-1 text-sm">
                                    <option value="">Pilih Kelas</option>
                                    @foreach ($kelas as $k)
                                        <option value="{{ $k->id }}" @selected($mhs->kelas_id === $k->id)>
                                            {{ $k->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">Belum ada mahasiswa terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $mahasiswas->links() }}
    </div>
</div>
@endsection
