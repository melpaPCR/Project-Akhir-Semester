@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-4">Dashboard Admin</h3>

<div class="row g-3">
    <!-- Kartu 1: Total Meja -> ke Kelola Meja -->
    <div class="col-md-3">
        <a href="{{ url('/admin/meja') }}" class="text-decoration-none">
            <div class="card text-bg-dark shadow-sm h-100 card-hover">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="mb-2">Total Meja</h6>
                        <h2 class="fw-bold mb-0">{{ $totalMeja ?? 0 }}</h2>
                    </div>
                    <small class="mt-3 d-block opacity-75">Kelola Meja <i class="bi bi-arrow-right"></i></small>
                </div>
            </div>
        </a>
    </div>

    <!-- Kartu 2: Total Menu -> ke Kelola Menu -->
    <div class="col-md-3">
        <a href="{{ url('/admin/menu') }}" class="text-decoration-none">
            <div class="card text-bg-primary shadow-sm h-100 card-hover">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="mb-2">Total Menu</h6>
                        <h2 class="fw-bold mb-0">{{ $totalMenu ?? 0 }}</h2>
                    </div>
                    <small class="mt-3 d-block opacity-75">Kelola Menu <i class="bi bi-arrow-right"></i></small>
                </div>
            </div>
        </a>
    </div>

    <!-- Kartu 3: Menunggu Konfirmasi -> ke Data Reservasi -->
    <div class="col-md-3">
        <a href="{{ url('/admin/reservasi') }}" class="text-decoration-none">
            <div class="card text-bg-warning shadow-sm h-100 card-hover">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="mb-2">Menunggu Konfirmasi</h6>
                        <h2 class="fw-bold mb-0">{{ $menungguKonfirmasi ?? 0 }}</h2>
                    </div>
                    <small class="mt-3 d-block opacity-75">Verifikasi Sekarang <i class="bi bi-arrow-right"></i></small>
                </div>
            </div>
        </a>
    </div>

    <!-- Kartu 4: Total Reservasi -> ke Data Reservasi -->
    <div class="col-md-3">
        <a href="{{ url('/admin/reservasi') }}" class="text-decoration-none">
            <div class="card text-bg-success shadow-sm h-100 card-hover">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="mb-2">Total Reservasi</h6>
                        <h2 class="fw-bold mb-0">{{ $totalReservasi ?? 0 }}</h2>
                    </div>
                    <small class="mt-3 d-block opacity-75">Lihat Semua <i class="bi bi-arrow-right"></i></small>
                </div>
            </div>
        </a>
    </div>
</div>

<style>
    .card-hover {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection