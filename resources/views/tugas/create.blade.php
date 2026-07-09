@extends('layouts.app')

@section('content')
<div class="py-8">
    <h1 class="text-xl font-bold text-center mb-6">Kumpulkan Tugas</h1>
    @include('tugas._form', ['kelasMataKuliah' => $kelasMataKuliah])
</div>
@endsection
