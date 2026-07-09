@extends('layouts.app')

@section('content')
<div class="py-8">
    <h1 class="text-xl font-bold text-center mb-6">Edit Data Ibu</h1>

    @include('data-ibu._form', ['dataIbu' => $dataIbu])
</div>
@endsection