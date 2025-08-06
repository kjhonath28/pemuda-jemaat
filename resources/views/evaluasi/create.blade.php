@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Tambah Evaluasi Pelayanan</h3>

        <form action="{{ route('evaluasi.store') }}" method="POST">
            @csrf

            @include('evaluasi._form', ['button' => 'Simpan'])

        </form>
    </div>
@endsection
