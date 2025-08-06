@extends('layouts.app')

@section('title', 'Tambah Inventaris')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-4">Tambah Inventaris</h3>
        <form action="{{ route('inventaris.store') }}" method="POST">
            @csrf
            @include('inventaris._form', ['submit' => 'Simpan'])
        </form>
    </div>
@endsection
