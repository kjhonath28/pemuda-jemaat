@extends('layouts.app')

@section('title', 'Tambah Transaksi Keuangan')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-4">Tambah Transaksi Keuangan</h3>

        <form action="{{ route('keuangan.store') }}" method="POST">
            @csrf

            @include('keuangan._form', ['submit' => 'Simpan'])
        </form>
    </div>
@endsection
