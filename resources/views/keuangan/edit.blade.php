@extends('layouts.app')

@section('title', 'Edit Transaksi Keuangan')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-4">Edit Transaksi Keuangan</h3>

        <form action="{{ route('keuangan.update', $keuangan) }}" method="POST">
            @csrf
            @method('PUT')

            @include('keuangan._form', ['submit' => 'Perbarui'])
        </form>
    </div>
@endsection
