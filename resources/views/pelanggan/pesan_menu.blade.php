@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">Pilih Menu (Pre-Order)</h3>
<p class="text-muted mb-4">
    Reservasi: <strong>{{ $reservasi->meja->nomor_meja }}</strong> |
    Tanggal: <strong>{{ $reservasi->tanggal_reservasi }}</strong> ({{ $reservasi->waktu_reservasi }})
</p>

<form action="{{ url('/reservasi/' . $reservasi->id_reservasi . '/pesan-menu') }}" method="POST">
    @csrf
    <div class="row g-3 mb-4">
        @foreach($menus as $menu)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    @if($menu->gambar)
                        <img src="{{ asset('storage/' . $menu->gambar) }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $menu->nama_menu }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary align-self-start mb-2">{{ $menu->kategori }}</span>
                        <h5 class="fw-bold">{{ $menu->nama_menu }}</h5>
                        <p class="text-muted small flex-grow-1">{{ $menu->deskripsi }}</p>
                        <p class="fw-bold text-success fs-5 mb-2">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                        <div class="input-group">
                            <span class="input-group-text">Jumlah</span>
                            <input type="number" name="menu[{{ $menu->id_menu }}]" class="form-control" min="0" value="0">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Menu & Lanjut Bayar &rarr;</button>
</form>
@endsection