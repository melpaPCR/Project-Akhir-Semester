@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-dark text-white rounded-3 shadow">
    <div class="container-fluid py-3">
        <h1 class="display-5 fw-bold">Selamat Datang di Restoran Kita</h1>
        <p class="col-md-8 fs-5">Pesan meja favorit Anda lebih awal dan pilih hidangan spesial tanpa perlu menunggu lama di tempat.</p>
        @auth
            @if(Auth::user()->role === 'pelanggan')
                <a href="{{ url('/reservasi') }}" class="btn btn-warning btn-lg fw-bold">Buat Reservasi Sekarang</a>
            @else
                <a href="{{ url('/admin/dashboard') }}" class="btn btn-warning btn-lg fw-bold">Ke Dashboard Admin</a>
            @endif
        @else
            <a href="{{ url('/login') }}" class="btn btn-warning btn-lg fw-bold">Login untuk Reservasi</a>
        @endauth
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">1. Pilih Jadwal & Meja</h5>
                <p class="card-text text-muted">Cek ketersediaan meja secara real-time sesuai tanggal, jam kedatangan, dan jumlah tamu.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">2. Pre-Order Menu</h5>
                <p class="card-text text-muted">Pesan makanan dan minuman langsung saat reservasi agar hidangan siap saat Anda tiba.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">3. Konfirmasi Cepat</h5>
                <p class="card-text text-muted">Unggah bukti pembayaran dan pantau status konfirmasi reservasi Anda dari halaman riwayat.</p>
            </div>
        </div>
    </div>
</div>
@endsection