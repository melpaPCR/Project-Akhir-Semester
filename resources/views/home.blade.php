@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="row align-items-center g-4 mb-5">
    <div class="col-md-6">
        <small class="text-uppercase text-muted fw-semibold">Reservasi Online</small>
        <h1 class="display-5 fw-bold mt-1 mb-3">Selamat Datang di Restoran Kami</h1>
        <p class="text-muted mb-4">
            Nikmati pengalaman bersantap yang nyaman tanpa perlu antre. Pesan meja dan pilih menu favorit Anda lebih awal.
        </p>
        @auth
            <a href="{{ Auth::user()->role === 'admin' ? url('/admin/dashboard') : url('/reservasi') }}" class="btn btn-brown px-4 py-2">
                Buat Reservasi Sekarang
            </a>
        @else
            <a href="{{ url('/login') }}" class="btn btn-brown px-4 py-2">Buat Reservasi Sekarang</a>
        @endauth
    </div>
    <div class="col-md-6">
        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80"
             class="img-fluid rounded-4 shadow-sm" alt="Suasana Restoran Kita">
    </div>
</div>

<!-- Menu Favorit -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Menu Favorit</h4>
        <small class="text-muted">Pilihan hidangan terpopuler dari dapur kami</small>
    </div>
    <a href="{{ url('/menu') }}" class="text-decoration-none fw-semibold" style="color: #5C4033;">
        Lihat Semua Menu &rarr;
    </a>
</div>

<div class="row g-3 mb-4">
    @forelse($menuFavorit ?? [] as $menu)
        <div class="col-md-4">
            <div class="card card-figma h-100 overflow-hidden">
                @if($menu->gambar)
                    <img src="{{ asset('storage/' . $menu->gambar) }}" style="height: 180px; object-fit: cover;" alt="{{ $menu->nama_menu }}">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 180px;">
                        Foto Menu
                    </div>
                @endif
                <div class="card-body d-flex justify-content-between align-items-center">
                    <span class="fw-bold">{{ $menu->nama_menu }}</span>
                    <span class="fw-semibold" style="color: #5C4033;">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-figma p-3 text-muted text-center">Belum ada data menu.</div>
        </div>
    @endforelse
</div>

<div class="card card-figma p-3 d-flex flex-md-row justify-content-between align-items-center small text-muted">
    <span><i class="bi bi-clock me-1"></i> Buka Setiap Hari: 10.00 - 22.00 WIB</span>
    <span><i class="bi bi-geo-alt me-1"></i> Jl. Sudirman No. 123, Pekanbaru</span>
</div>
@endsection