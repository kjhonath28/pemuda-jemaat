@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Tambah Rapat</h2>

        <form action="{{ route('rapat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('rapat.form', ['rapat' => new \App\Models\Rapat()])

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection
