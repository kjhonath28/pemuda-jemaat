@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Edit Kegiatan</h3>

        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('kegiatan._form', ['button' => 'Update'])

        </form>
    </div>
@endsection
