@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Riwayat Reservasi dan Pesanan</h3>
        <p class="text-muted small mb-0">Lihat daftar reservasi meja serta status konfirmasi pembayaran Anda</p>
    </div>
    <a href="{{ url('/reservasi') }}" class="btn btn-brown btn-sm px-3">+ Reservasi Baru</a>
</div>

<!-- 3 Kartu Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-figma p-3">
            <small class="text-muted">Total Reservasi</small>
            <h3 class="fw-bold mb-0">{{ $reservasis->count() }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-figma p-3">
            <small class="text-muted">Dikonfirmasi</small>
            <h3 class="fw-bold mb-0 text-success">{{ $reservasis->where('status_reservasi', 'dikonfirmasi')->count() }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-figma p-3">
            <small class="text-muted">Menunggu Proses</small>
            <h3 class="fw-bold mb-0 text-warning">{{ $reservasis->whereIn('status_reservasi', ['menunggu_pembayaran', 'menunggu_konfirmasi'])->count() }}</h3>
        </div>
    </div>
</div>

<!-- Tabel Riwayat -->
<div class="card card-figma p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Meja & Tamu</th>
                    <th>Pesanan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasis as $res)
                    <tr>
                        <td>{{ $res->tanggal_reservasi }} &bull; {{ $res->waktu_reservasi }}</td>
                        <td><strong>{{ $res->meja->nomor_meja }}</strong> ({{ $res->jumlah_tamu }} Tamu)</td>
                        <td class="small">
                            @foreach($res->pesanan as $item)
                                {{ $item->menu->nama_menu }} ({{ $item->jumlah }}x)@if(!$loop->last), @endif
                            @endforeach
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($res->pesanan->sum('subtotal'), 0, ',', '.') }}</td>
                        <td>
                            @if($res->status_reservasi === 'dikonfirmasi')
                                <span class="badge bg-success">Dikonfirmasi</span>
                            @elseif($res->status_reservasi === 'dibatalkan')
                                <span class="badge bg-danger">Ditolak</span>
                            @elseif($res->status_reservasi === 'menunggu_pembayaran')
                                <a href="{{ url('/reservasi/' . $res->id_reservasi . '/pembayaran') }}" class="btn btn-gold btn-sm">Bayar Sekarang</a>
                            @else
                                <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada riwayat reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection