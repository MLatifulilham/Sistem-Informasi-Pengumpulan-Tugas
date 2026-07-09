@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold">Penugasan Dosen ke Kelas & Mata Kuliah</h1>
        <a href="{{ route('admin.kelas-mata-kuliah.create') }}"
            class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded">
            + Tambah Penugasan
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="p-3">Kelas</th>
                    <th class="p-3">Mata Kuliah</th>
                    <th class="p-3">Dosen Pengampu</th>
                    <th class="p-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($items as $item)
                    <tr>
                        <td class="p-3">{{ $item->kelas->nama_kelas }}</td>
                        <td class="p-3">{{ $item->mataKuliah->nama_mk }}</td>
                        <td class="p-3">{{ $item->dosen->user->name }}</td>
                        <td class="p-3 text-right space-x-2">
                            <a href="{{ route('admin.kelas-mata-kuliah.edit', $item) }}"
                                class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.kelas-mata-kuliah.destroy', $item) }}"
                                class="inline" onsubmit="return confirm('Yakin hapus penugasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">Belum ada data penugasan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
</div>
@endsection
