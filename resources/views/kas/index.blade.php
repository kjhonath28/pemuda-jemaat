@extends('layouts.app')

@section('title', 'Kas')

@section('content')
    <div class="container">
        <h3 class="mb-4">Saldo Kas Pemuda</h3>

        <div class="card mb-3">
            <div class="card-body">
                <h4>Saldo Saat Ini: <span class="text-success">Rp {{ number_format($saldo, 0, ',', '.') }}</span></h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card border-success mb-3">
                    <div class="card-header bg-success text-white">Total Pemasukan</div>
                    <div class="card-body">
                        <h5>Rp {{ number_format($pemasukan, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-danger mb-3">
                    <div class="card-header bg-danger text-white">Total Pengeluaran</div>
                    <div class="card-body">
                        <h5>Rp {{ number_format($pengeluaran, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
