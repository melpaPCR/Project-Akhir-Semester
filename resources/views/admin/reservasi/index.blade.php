@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="fw-bold mb-0">Verifikasi & Data Reservasi</h3>

    <!-- Filter Status -->
    <div class="btn-group btn-group-sm" role="group">
        <a href="{{ url('/admin/reservasi') }}" class="btn {{ !request('status') ? 'btn-dark' : 'btn-outline-dark' }}">Semua</a>
        <a href="{{ url('/admin/reservasi?status=menunggu_konfirmasi') }}" class="btn {{ request('status') === 'menunggu_konfirmasi' ? 'btn-warning' : 'btn-outline-dark' }}">Perlu Verifikasi</a>
        <a href="{{ url('/admin/reservasi?status=dikonfirmasi') }}" class="btn {{ request('status') === 'dikonfirmasi' ? 'btn-success' : 'btn-outline-dark' }}">Dikonfirmasi</a>
        <a href="{{ url('/admin/reservasi?status=selesai') }}" class="btn {{ request('status') === 'selesai' ? 'btn-primary' : 'btn-outline-dark' }}">Selesai</a>
        <a href="{{ url('/admin/reservasi?status=dibatalkan') }}" class="btn {{ request('status') === 'dibatalkan' ? 'btn-danger' : 'btn-outline-dark' }}">Ditolak</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered bg-white shadow-sm align-middle">
        <thead class="table-dark">
            <tr>
                <th>Kode</th>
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
                    <td class="fw-bold text-muted">#RK-{{ str_pad($res->id_reservasi, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $res->user->nama }}</td>
                    <td>
                        <strong>{{ $res->meja->nomor_meja }}</strong> ({{ $res->jumlah_tamu }} Org)<br>
                        <small class="text-muted">{{ $res->tanggal_reservasi }} | {{ $res->waktu_reservasi }}</small>
                    </td>
                    <td class="fw-semibold">Rp {{ number_format($res->pesanan->sum('subtotal'), 0, ',', '.') }}</td>
                    <td>
                        @if($res->bukti_pembayaran)
                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalBukti{{ $res->id_reservasi }}">
                                <i class="bi bi-image me-1"></i> Lihat Bukti
                            </button>

                            <div class="modal fade" id="modalBukti{{ $res->id_reservasi }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-dark text-white">
                                            <h5 class="modal-title">Bukti Transfer - {{ $res->user->nama }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" title="Tutup"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <p class="small text-muted mb-2">
                                                Kode: <strong>#RK-{{ str_pad($res->id_reservasi, 4, '0', STR_PAD_LEFT) }}</strong> | Total: <strong>Rp {{ number_format($res->pesanan->sum('subtotal'), 0, ',', '.') }}</strong>
                                            </p>
                                            <img src="{{ asset('storage/' . $res->bukti_pembayaran) }}" class="img-fluid rounded border" alt="Bukti Pembayaran">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
                        @elseif($res->status_reservasi === 'selesai')
                            <span class="badge bg-primary text-uppercase">Selesai</span>
                        @elseif($res->status_reservasi === 'menunggu_konfirmasi')
                            <span class="badge bg-warning text-dark text-uppercase">Menunggu Konfirmasi</span>
                        @else
                            <span class="badge bg-secondary text-uppercase">{{ str_replace('_', ' ', $res->status_reservasi) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($res->status_reservasi === 'menunggu_konfirmasi')
                            <form action="{{ url('/admin/reservasi/' . $res->id_reservasi . '/konfirmasi') }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <button name="status_reservasi" value="dikonfirmasi" class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pembayaran reservasi ini?')">Konfirmasi</button>
                                <button name="status_reservasi" value="dibatalkan" class="btn btn-danger btn-sm" onclick="return confirm('Tolak reservasi ini?')">Tolak</button>
                            </form>
                        @elseif($res->status_reservasi === 'dikonfirmasi')
                            <form action="{{ url('/admin/reservasi/' . $res->id_reservasi . '/konfirmasi') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button name="status_reservasi" value="selesai" class="btn btn-outline-primary btn-sm" onclick="return confirm('Tandai kunjungan pelanggan ini telah selesai?')">
                                    <i class="bi bi-check2-all me-1"></i> Tandai Selesai
                                </button>
                            </form>
                        @elseif($res->status_reservasi === 'selesai')
                            <span class="text-primary fw-semibold small"><i class="bi bi-flag-fill me-1"></i> Kunjungan Selesai</span>
                        @elseif($res->status_reservasi === 'dibatalkan')
                            <span class="text-danger fw-semibold small"><i class="bi bi-x-circle-fill me-1"></i> Ditolak</span>
                        @else
                            <span class="text-muted small">Menunggu bukti bayar</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada data reservasi untuk kategori ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection