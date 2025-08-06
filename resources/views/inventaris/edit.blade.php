@extends('layouts.app')

@section('title', 'Edit Inventaris')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-4">Edit Inventaris</h3>
        <form action="{{ route('inventaris.update', $inventaris) }}" method="POST">
            @csrf
            @method('PUT')
            @include('inventaris._form', ['submit' => 'Perbarui'])
        </form>
    </div>
@endsection
