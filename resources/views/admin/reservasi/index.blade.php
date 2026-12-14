@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Verifikasi & Data Reservasi</h3>

<div class="table-responsive">
    <table class="table table-bordered bg-white align-middle">
        <thead class="table-dark">
            <tr>
                <th>Pelanggan</th>
                <th>Meja & Jadwal</th>
                <th>Total Tagihan</th>
                <th>Bukti Bayar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservasis as $res)
                <tr>
                    <td>{{ $res->user->nama }}</td>
                    <td>
                        <strong>{{ $res->meja->nomor_meja }}</strong><br>
                        <small>{{ $res->tanggal_reservasi }} ({{ $res->waktu_reservasi }})</small>
                    </td>
                    <td>Rp {{ number_format($res->pesanan->sum('subtotal'), 0, ',', '.') }}</td>
                    <td>
                        @if($res->bukti_pembayaran)
                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalBukti{{ $res->id_reservasi }}">
                                Lihat Bukti
                            </button>

                            <!-- Modal Bukti Transfer -->
                            <div class="modal fade" id="modalBukti{{ $res->id_reservasi }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Bukti Transfer - {{ $res->user->nama }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img src="{{ asset('storage/' . $res->bukti_pembayaran) }}" class="img-fluid rounded" alt="Bukti Pembayaran">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <span class="text-muted small">Belum upload</span>
                        @endif
                    </td>
                    <td>
                        @if($res->status_reservasi === 'dikonfirmasi')
                            <span class="badge bg-success text-uppercase">Dikonfirmasi</span>
                        @elseif($res->status_reservasi === 'dibatalkan')
                            <span class="badge bg-danger text-uppercase">Ditolak</span>
                        @else
                            <span class="badge bg-warning text-dark text-uppercase">{{ str_replace('_', ' ', $res->status_reservasi) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($res->status_reservasi === 'menunggu_konfirmasi')
                            <form action="{{ url('/admin/reservasi/' . $res->id_reservasi . '/konfirmasi') }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <button name="status_reservasi" value="dikonfirmasi" class="btn btn-success btn-sm">Konfirmasi</button>
                                <button name="status_reservasi" value="dibatalkan" class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                        @elseif($res->status_reservasi === 'dikonfirmasi')
                            <span class="text-success small fw-semibold">Sudah Dikonfirmasi</span>
                        @elseif($res->status_reservasi === 'dibatalkan')
                            <span class="text-danger small fw-semibold">Sudah Ditolak</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data reservasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection