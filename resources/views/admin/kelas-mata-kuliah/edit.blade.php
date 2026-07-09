@extends('layouts.app')

@section('content')
<div class="py-8">
    <h1 class="text-xl font-bold text-center mb-6">Edit Penugasan Dosen</h1>
    @include('admin.kelas-mata-kuliah._form', ['kelasMataKuliah' => $kelasMataKuliah])
</div>
@endsection
