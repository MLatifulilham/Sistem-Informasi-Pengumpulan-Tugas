@extends('layouts.app')

@section('content')
<div class="py-8">
    <h1 class="text-xl font-bold mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Mahasiswa</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['total_mahasiswa'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Dosen</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['total_dosen'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Kelas</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['total_kelas'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Tugas Masuk</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['total_tugas_masuk'] }}</p>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('admin.kelas-mata-kuliah.index') }}"
            class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded">
            Kelola Kelas Mata Kuliah
        </a>
        <a href="{{ route('admin.mahasiswa.index') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded">
            Kelola Mahasiswa
        </a>
    </div>
</div>
@endsection
