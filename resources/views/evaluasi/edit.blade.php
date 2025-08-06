@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Edit Evaluasi Pelayanan</h3>

        <form action="{{ route('evaluasi.update', $evaluasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('evaluasi._form', ['button' => 'Update'])

        </form>
    </div>
@endsection
