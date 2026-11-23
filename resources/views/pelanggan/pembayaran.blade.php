@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                <span>Ringkasan Tagihan & Pembayaran</span>
                <a href="{{ url('/riwayat') }}" class="btn-close btn-close-white" aria-label="Close" title="Kembali ke Riwayat"></a>
            </div>
            <div class="card-body">
                <p><strong>Meja:</strong> {{ $reservasi->meja->nomor_meja }} ({{ $reservasi->jumlah_tamu }} Tamu)</p>
                <p><strong>Jadwal:</strong> {{ $reservasi->tanggal_reservasi }} pukul {{ $reservasi->waktu_reservasi }}</p>

                <table class="table table-bordered mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>Menu</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservasi->pesanan as $item)
                            <tr>
                                <td>{{ $item->menu->nama_menu }}</td>
                                <td>{{ $item->jumlah }}x</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-warning fw-bold">
                            <td colspan="2">Total Pembayaran</td>
                            <td>Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>

                <div class="alert alert-info small">
                    Silakan transfer sesuai total tagihan ke rekening <strong>BCA 1234567890 a.n. Restoran Kita</strong>, lalu unggah bukti transfer di bawah ini.
                </div>

                <form action="{{ url('/reservasi/' . $reservasi->id_reservasi . '/pembayaran') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Bukti Pembayaran (JPG/PNG, Maks 2MB)</label>
                        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Kirim Bukti Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection