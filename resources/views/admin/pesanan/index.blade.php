@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">Data Pesanan Pelanggan</h3>
<p class="text-muted small mb-3">Daftar makanan dan minuman yang dipesan pada setiap reservasi</p>

<div class="card card-figma p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Meja & Jadwal</th>
                    <th>Menu Dipesan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Status Reservasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanans as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->reservasi->user->nama }}</td>
                        <td>
                            <strong>{{ $item->reservasi->meja->nomor_meja }}</strong><br>
                            <small class="text-muted">{{ $item->reservasi->tanggal_reservasi }} ({{ $item->reservasi->waktu_reservasi }})</small>
                        </td>
                        <td class="fw-semibold">{{ $item->menu->nama_menu }}</td>
                        <td>{{ $item->jumlah }}x</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        <td>
                            @if($item->reservasi->status_reservasi === 'dikonfirmasi')
                                <span class="badge bg-success">Dikonfirmasi</span>
                            @elseif($item->reservasi->status_reservasi === 'dibatalkan')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ str_replace('_', ' ', $item->reservasi->status_reservasi) }}</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ url('/admin/pesanan/' . $item->id_pesanan) }}" method="POST" onsubmit="return confirm('Hapus item pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-3">Belum ada data pesanan makanan/minuman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection