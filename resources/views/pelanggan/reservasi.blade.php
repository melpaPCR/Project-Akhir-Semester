@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Reservasi Meja</h3>

<!-- Form Cek Ketersediaan Meja -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ url('/reservasi') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal Reservasi</label>
                <input type="date" name="tanggal_reservasi" class="form-control" value="{{ request('tanggal_reservasi', date('Y-m-d')) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Waktu</label>
                <input type="time" name="waktu_reservasi" class="form-control" value="{{ request('waktu_reservasi', '19:00') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jumlah Tamu</label>
                <input type="number" name="jumlah_tamu" class="form-control" min="1" value="{{ request('jumlah_tamu', 2) }}" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark w-100">Cek Meja Tersedia</button>
            </div>
        </form>
    </div>
</div>

<!-- Form Konfirmasi Pilihan Meja -->
<form action="{{ url('/reservasi') }}" method="POST">
    @csrf
    <input type="hidden" name="tanggal_reservasi" value="{{ request('tanggal_reservasi', date('Y-m-d')) }}">
    <input type="hidden" name="waktu_reservasi" value="{{ request('waktu_reservasi', '19:00') }}">
    <input type="hidden" name="jumlah_tamu" value="{{ request('jumlah_tamu', 2) }}">

    <div class="row g-3 mb-4">
        @forelse($mejaTersedia as $meja)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">{{ $meja->nomor_meja }}</h5>
                        <p class="text-muted mb-2">Kapasitas: {{ $meja->kapasitas }} Orang</p>
                        <div class="form-check d-inline-block">
                            <input class="form-check-input" type="radio" name="id_meja" id="meja{{ $meja->id_meja }}" value="{{ $meja->id_meja }}" required>
                            <label class="form-check-label fw-semibold" for="meja{{ $meja->id_meja }}">Pilih Meja</label>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Tidak ada meja tersedia untuk kriteria jadwal/kapasitas tersebut.</div>
            </div>
        @endforelse
    </div>

    @if($mejaTersedia->count() > 0)
        <button type="submit" class="btn btn-warning fw-bold px-4">Lanjut Pilih Menu &rarr;</button>
    @endif
</form>
@endsection