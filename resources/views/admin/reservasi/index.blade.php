@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Verifikasi & Data Reservasi</h3>

<table class="table table-bordered bg-white shadow-sm align-middle">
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
        @foreach($reservasis as $res)
            <tr>
                <td>{{ $res->user->nama }}</td>
                <td>
                    <strong>{{ $res->meja->nomor_meja }}</strong><br>
                    <small>{{ $res->tanggal_reservasi }} ({{ $res->waktu_reservasi }})</small>
                </td>
                <td>Rp {{ number_format($res->pesanan->sum('subtotal'), 0, ',', '.') }}</td>
                <td>
                    @if($res->bukti_pembayaran)
                        <a href="{{ asset('storage/' . $res->bukti_pembayaran) }}" target="_blank" class="btn btn-outline-primary btn-sm">Lihat Bukti</a>
                    @else
                        <span class="text-muted small">Belum upload</span>
                    @endif
                </td>
                <td><span class="badge bg-info text-dark text-uppercase">{{ str_replace('_', ' ', $res->status_reservasi) }}</span></td>
                <td>
                    <form action="{{ url('/admin/reservasi/' . $res->id_reservasi . '/konfirmasi') }}" method="POST" class="d-flex gap-1">
                        @csrf
                        @method('PATCH')
                        <button name="status_reservasi" value="dikonfirmasi" class="btn btn-success btn-sm">Konfirmasi</button>
                        <button name="status_reservasi" value="dibatalkan" class="btn btn-danger btn-sm">Tolak</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection