@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Rapat</h2>

        <form action="{{ route('rapat.update', $rapat->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('rapat.form', ['rapat' => $rapat])

            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
@endsection
