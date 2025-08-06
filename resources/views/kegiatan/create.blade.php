@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Tambah Kegiatan</h3>

        <form action="{{ route('kegiatan.store') }}" method="POST">
            @csrf

            @include('kegiatan._form', ['button' => 'Simpan'])

        </form>
    </div>
@endsection
