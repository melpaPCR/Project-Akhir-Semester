@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">Pemesanan Menu</h3>
<p class="text-muted small mb-3">Pilih hidangan yang ingin Anda pesan untuk reservasi meja</p>

<!-- Tombol Filter Kategori Sesuai Prototipe -->
<div class="d-flex gap-2 mb-4">
    <button type="button" class="btn btn-outline-brown btn-sm active btn-filter" onclick="filterMenu('Semua', this)">Semua</button>
    <button type="button" class="btn btn-outline-brown btn-sm btn-filter" onclick="filterMenu('Makanan', this)">Makanan</button>
    <button type="button" class="btn btn-outline-brown btn-sm btn-filter" onclick="filterMenu('Minuman', this)">Minuman</button>
</div>

<form action="{{ url('/reservasi/' . $reservasi->id_reservasi . '/pesan-menu') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-md-8">
            <div class="row g-3">
                @foreach($menus as $menu)
                    <div class="col-md-4 item-menu" data-kategori="{{ $menu->kategori }}">
                        <div class="card card-figma h-100 overflow-hidden">
                            @if($menu->gambar)
                                <img src="{{ asset('storage/' . $menu->gambar) }}" style="height: 130px; object-fit: cover;" alt="{{ $menu->nama_menu }}">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center text-muted small" style="height: 130px;">
                                    {{ $menu->kategori }}
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column p-3">
                                <h6 class="fw-bold mb-1">{{ $menu->nama_menu }}</h6>
                                <small class="text-muted mb-2">Rp {{ number_format($menu->harga, 0, ',', '.') }}</small>

                                <div class="input-group input-group-sm mt-auto">
                                    <button type="button" class="btn btn-outline-secondary" onclick="ubahQty({{ $menu->id_menu }}, -1)">-</button>
                                    <input type="number" name="menu[{{ $menu->id_menu }}]" id="qty{{ $menu->id_menu }}"
                                           class="form-control text-center input-menu" min="0" value="0"
                                           data-nama="{{ $menu->nama_menu }}" data-harga="{{ $menu->harga }}"
                                           onchange="hitungKeranjang()">
                                    <button type="button" class="btn btn-outline-secondary" onclick="ubahQty({{ $menu->id_menu }}, 1)">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-figma p-3">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Keranjang Pesanan</h5>
                <div class="small text-muted mb-3">
                    <strong>{{ $reservasi->meja->nomor_meja }}</strong> ({{ $reservasi->jumlah_tamu }} Tamu)<br>
                    {{ $reservasi->tanggal_reservasi }} &bull; {{ $reservasi->waktu_reservasi }}
                </div>

                <div id="daftarKeranjang" class="small mb-3">
                    <p class="text-muted mb-0">Belum ada menu dipilih.</p>
                </div>

                <div class="d-flex justify-content-between fw-bold border-top pt-2 mb-3">
                    <span>Total Harga</span>
                    <span id="totalHarga">Rp 0</span>
                </div>

                <button type="submit" class="btn btn-brown w-100">Konfirmasi Pesanan</button>
            </div>
        </div>
    </div>
</form>

<script>
function filterMenu(kategori, btn) {
    document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('.item-menu').forEach(card => {
        if (kategori === 'Semua' || card.dataset.kategori === kategori) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function ubahQty(id, delta) {
    const input = document.getElementById('qty' + id);
    let val = parseInt(input.value || 0) + delta;
    if (val < 0) val = 0;
    input.value = val;
    hitungKeranjang();
}

function hitungKeranjang() {
    const inputs = document.querySelectorAll('.input-menu');
    const wadah = document.getElementById('daftarKeranjang');
    let html = '';
    let total = 0;

    inputs.forEach(inp => {
        const qty = parseInt(inp.value || 0);
        if (qty > 0) {
            const harga = parseInt(inp.dataset.harga);
            const subtotal = qty * harga;
            total += subtotal;
            html += `<div class="d-flex justify-content-between mb-2">
                        <span>${inp.dataset.nama} (${qty}x)</span>
                        <span class="fw-semibold">Rp ${subtotal.toLocaleString('id-ID')}</span>
                     </div>`;
        }
    });

    wadah.innerHTML = html || '<p class="text-muted mb-0">Belum ada menu dipilih.</p>';
    document.getElementById('totalHarga').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
@endsection