@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Riwayat Reservasi Saya</h3>

@forelse($reservasis as $res)
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><strong>{{ $res->meja->nomor_meja }}</strong> — {{ $res->tanggal_reservasi }} ({{ $res->waktu_reservasi }})</span>
            <span class="badge bg-primary text-uppercase">{{ str_replace('_', ' ', $res->status_reservasi) }}</span>
        </div>
        <div class="card-body">
            <p class="mb-2"><strong>Pesanan Menu:</strong></p>
            <ul class="mb-2">
                @foreach($res->pesanan as $item)
                    <li>{{ $item->menu->nama_menu }} ({{ $item->jumlah }}x) - Rp {{ number_format($item->subtotal, 0, ',', '.') }}</li>
                @endforeach
            </ul>
            <p class="fw-bold mb-0">Total: Rp {{ number_format($res->pesanan->sum('subtotal'), 0, ',', '.') }}</p>

            @if($res->status_reservasi === 'menunggu_pembayaran')
                <a href="{{ url('/reservasi/' . $res->id_reservasi . '/pembayaran') }}" class="btn btn-warning btn-sm mt-2">Selesaikan Pembayaran</a>
            @endif
        </div>
    </div>
@empty
    <div class="alert alert-secondary">Anda belum memiliki riwayat reservasi.</div>
@endforelse
@endsection