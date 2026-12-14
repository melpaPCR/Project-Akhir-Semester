@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">Reservasi Meja</h3>
<p class="text-muted small mb-4">Pilih tanggal, waktu kedatangan, dan meja yang tersedia</p>

<!-- Form Filter Jadwal -->
<div class="card card-figma p-3 mb-4">
    <form action="{{ url('/reservasi') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tanggal Kedatangan</label>
            <input type="date" name="tanggal_reservasi" class="form-control" value="{{ request('tanggal_reservasi', date('Y-m-d')) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Waktu Kedatangan</label>
            <input type="time" name="waktu_reservasi" class="form-control" value="{{ request('waktu_reservasi', '19:00') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Jumlah Tamu</label>
            <input type="number" name="jumlah_tamu" class="form-control" min="1" value="{{ request('jumlah_tamu', 2) }}" required>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-brown w-100">Cek Meja</button>
        </div>
    </form>
</div>

<h5 class="fw-bold mb-3">Meja Tersedia</h5>

<form action="{{ url('/reservasi') }}" method="POST">
    @csrf
    <input type="hidden" name="tanggal_reservasi" value="{{ request('tanggal_reservasi', date('Y-m-d')) }}">
    <input type="hidden" name="waktu_reservasi" value="{{ request('waktu_reservasi', '19:00') }}">
    <input type="hidden" name="jumlah_tamu" value="{{ request('jumlah_tamu', 2) }}">

    <div class="row g-3 mb-4">
        @forelse($mejaTersedia as $meja)
            <div class="col-md-3">
                <div class="card card-figma h-100 p-3 text-center meja-card" id="cardMeja{{ $meja->id_meja }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">{{ $meja->nomor_meja }}</span>
                        <span class="badge d-none badge-dipilih" style="background-color: #C49A5B;">Dipilih</span>
                    </div>
                    <div class="py-3 my-2 bg-light rounded">
                        <i class="bi bi-people fs-3 text-muted"></i>
                    </div>
                    <p class="small text-muted mb-3">Kapasitas: {{ $meja->kapasitas }} orang</p>

                    <input type="radio" class="btn-check" name="id_meja" id="meja{{ $meja->id_meja }}"
                           value="{{ $meja->id_meja }}" data-nama="{{ $meja->nomor_meja }}" required
                           onchange="pilihMeja(this)">
                    <label class="btn btn-outline-brown btn-sm w-100 label-meja" for="meja{{ $meja->id_meja }}">
                        Pilih Meja
                    </label>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Tidak ada meja tersedia untuk jadwal atau jumlah tamu tersebut.</div>
            </div>
        @endforelse
    </div>

    @if($mejaTersedia->count() > 0)
        <div class="card card-figma p-3 d-flex flex-md-row justify-content-between align-items-center gap-2">
            <div class="small">
                <strong id="infoMejaTerpilih">Belum ada meja dipilih</strong> &bull;
                {{ request('tanggal_reservasi', date('Y-m-d')) }} ({{ request('waktu_reservasi', '19:00') }})
            </div>
            <button type="submit" class="btn btn-brown px-4">Lanjut ke Pemesanan &rarr;</button>
        </div>
    @endif
</form>

<script>
function pilihMeja(radio) {
    document.querySelectorAll('.meja-card').forEach(c => c.classList.remove('card-meja-selected'));
    document.querySelectorAll('.badge-dipilih').forEach(b => b.classList.add('d-none'));
    document.querySelectorAll('.label-meja').forEach(l => l.textContent = 'Pilih Meja');

    const card = radio.closest('.meja-card');
    card.classList.add('card-meja-selected');
    card.querySelector('.badge-dipilih').classList.remove('d-none');
    card.querySelector('.label-meja').textContent = 'Meja Dipilih';
    document.getElementById('infoMejaTerpilih').textContent = radio.dataset.nama + ' dipilih';
}
</script>
@endsection