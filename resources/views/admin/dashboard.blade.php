@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-4">Dashboard Admin</h3>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-bg-dark shadow-sm">
            <div class="card-body">
                <h6>Total Meja</h6>
                <h2 class="fw-bold mb-0">{{ $totalMeja ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-primary shadow-sm">
            <div class="card-body">
                <h6>Total Menu</h6>
                <h2 class="fw-bold mb-0">{{ $totalMenu ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning shadow-sm">
            <div class="card-body">
                <h6>Menunggu Konfirmasi</h6>
                <h2 class="fw-bold mb-0">{{ $menungguKonfirmasi ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success shadow-sm">
            <div class="card-body">
                <h6>Total Reservasi</h6>
                <h2 class="fw-bold mb-0">{{ $totalReservasi ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection