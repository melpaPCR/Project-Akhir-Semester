@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">Dashboard</h3>
<p class="text-muted small mb-4">Ringkasan informasi reservasi dan operasional restoran</p>

<!-- 3 Kartu Statistik Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ url('/admin/meja') }}" class="text-decoration-none text-dark">
            <div class="card card-figma p-3 h-100">
                <small class="text-muted">Total Meja</small>
                <h2 class="fw-bold my-1">{{ $totalMeja ?? 0 }}</h2>
                <small class="text-muted">Kelola data meja &rarr;</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ url('/admin/menu') }}" class="text-decoration-none text-dark">
            <div class="card card-figma p-3 h-100">
                <small class="text-muted">Menu Tersedia</small>
                <h2 class="fw-bold my-1">{{ $totalMenu ?? 0 }}</h2>
                <small class="text-muted">Kelola daftar menu &rarr;</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ url('/admin/reservasi') }}" class="text-decoration-none text-dark">
            <div class="card card-figma p-3 h-100">
                <small class="text-muted">Menunggu Konfirmasi / Total</small>
                <h2 class="fw-bold my-1">{{ $menungguKonfirmasi ?? 0 }} / {{ $totalReservasi ?? 0 }}</h2>
                <small class="text-muted">Lihat data reservasi &rarr;</small>
            </div>
        </a>
    </div>
</div>

<!-- Tabel Reservasi Terbaru (Sesuai Prototipe Figma) -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Reservasi Terbaru</h5>
        <small class="text-muted">Daftar reservasi pelanggan yang baru masuk</small>
    </div>
    <a href="{{ url('/admin/reservasi') }}" class="btn btn-brown btn-sm px-3">Lihat Semua Reservasi</a>
</div>

<div class="card card-figma p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID Reservasi</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal & Waktu</th>
                    <th>Meja / Tamu</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasiTerbaru ?? [] as $res)
                    <tr>
                        <td class="fw-semibold">#RSV-{{ str_pad($res->id_reservasi, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $res->user->nama }}</td>
                        <td>{{ $res->tanggal_reservasi }} &bull; {{ $res->waktu_reservasi }}</td>
                        <td>{{ $res->meja->nomor_meja }} ({{ $res->jumlah_tamu }} Tamu)</td>
                        <td>
                            @if($res->status_reservasi === 'dikonfirmasi')
                                <span class="badge bg-success">Dikonfirmasi</span>
                            @elseif($res->status_reservasi === 'dibatalkan')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ str_replace('_', ' ', $res->status_reservasi) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada reservasi masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection