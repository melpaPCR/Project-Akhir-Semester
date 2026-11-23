@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Riwayat Reservasi Saya</h3>

@forelse($reservasis as $res)
    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div>
                <span class="badge bg-dark me-2">#RK-{{ str_pad($res->id_reservasi, 4, '0', STR_PAD_LEFT) }}</span>
                <strong>{{ $res->meja->nomor_meja }}</strong> — {{ $res->tanggal_reservasi }} ({{ $res->waktu_reservasi }})
            </div>
            <div>
                @if($res->status_reservasi === 'dikonfirmasi')
                    <span class="badge bg-success text-uppercase">Dikonfirmasi</span>
                @elseif($res->status_reservasi === 'dibatalkan')
                    <span class="badge bg-danger text-uppercase">Ditolak</span>
                @elseif($res->status_reservasi === 'selesai')
                    <span class="badge bg-primary text-uppercase">Selesai</span>
                @elseif($res->status_reservasi === 'menunggu_konfirmasi')
                    <span class="badge bg-warning text-dark text-uppercase">Menunggu Konfirmasi</span>
                @else
                    <span class="badge bg-secondary text-uppercase">{{ str_replace('_', ' ', $res->status_reservasi) }}</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <p class="mb-2"><strong>Pesanan Menu:</strong></p>
            <ul class="mb-3">
                @foreach($res->pesanan as $item)
                    <li>{{ $item->menu->nama_menu }} ({{ $item->jumlah }}x) - Rp {{ number_format($item->subtotal, 0, ',', '.') }}</li>
                @endforeach
            </ul>

            <div class="d-flex flex-wrap justify-content-between align-items-center border-top pt-3">
                <p class="fw-bold fs-5 mb-0 text-success">Total: Rp {{ number_format($res->pesanan->sum('subtotal'), 0, ',', '.') }}</p>

                <div>
                    @if($res->status_reservasi === 'menunggu_pembayaran')
                        <a href="{{ url('/reservasi/' . $res->id_reservasi . '/pembayaran') }}" class="btn btn-warning btn-sm">Selesaikan Pembayaran</a>
                    @elseif($res->status_reservasi === 'dikonfirmasi')
                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTiket{{ $res->id_reservasi }}">
                            <i class="bi bi-ticket-perforated me-1"></i> Lihat E-Ticket Reservasi
                        </button>
                    @elseif($res->status_reservasi === 'dibatalkan')
                        <a href="{{ url('/reservasi') }}" class="btn btn-outline-dark btn-sm">Buat Reservasi Baru</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal E-Ticket Pelanggan -->
    @if($res->status_reservasi === 'dikonfirmasi')
        <div class="modal fade" id="modalTiket{{ $res->id_reservasi }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title"><i class="bi bi-ticket-perforated text-warning me-2"></i>E-Ticket Restoran Kita</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center border-bottom pb-3 mb-3">
                            <small class="text-muted text-uppercase">Kode Booking Resmi</small>
                            <h2 class="fw-bold text-dark mb-1">#RK-{{ str_pad($res->id_reservasi, 4, '0', STR_PAD_LEFT) }}</h2>
                            <span class="badge bg-success">LUNAS & TERKONFIRMASI</span>
                        </div>
                        <div class="row g-2 small mb-3">
                            <div class="col-6"><strong>Nama Pemesan:</strong><br>{{ Auth::user()->nama }}</div>
                            <div class="col-6"><strong>Meja & Tamu:</strong><br>{{ $res->meja->nomor_meja }} ({{ $res->jumlah_tamu }} Orang)</div>
                            <div class="col-6"><strong>Tanggal:</strong><br>{{ $res->tanggal_reservasi }}</div>
                            <div class="col-6"><strong>Jam Kedatangan:</strong><br>{{ $res->waktu_reservasi }} WIB</div>
                        </div>
                        <div class="bg-light p-2 rounded small">
                            <strong>Menu Pre-Order:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach($res->pesanan as $item)
                                    <li>{{ $item->menu->nama_menu }} ({{ $item->jumlah }}x)</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <small class="text-muted">Tunjukkan tiket ini saat tiba di restoran.</small>
                        <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@empty
    <div class="alert alert-secondary">Anda belum memiliki riwayat reservasi.</div>
@endforelse
@endsection