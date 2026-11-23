@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Kelola Data Menu</h3>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ url('/admin/menu') }}" method="POST" enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-3">
                <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu" required>
            </div>
            <div class="col-md-2">
                <select name="kategori" class="form-select">
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="harga" class="form-control" placeholder="Harga (Rp)" required>
            </div>
            <div class="col-md-3">
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Tambah Menu</button>
            </div>
            <div class="col-12">
                <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi singkat menu">
            </div>
        </form>
    </div>
</div>

<table class="table table-bordered bg-white shadow-sm align-middle">
    <thead class="table-dark">
        <tr>
            <th>Gambar</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($menus as $menu)
            <tr>
                <td style="width: 80px;">
                    @if($menu->gambar)
                        <img src="{{ asset('storage/' . $menu->gambar) }}" width="60" class="rounded">
                    @else
                        <span class="text-muted small">-</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $menu->nama_menu }}</strong><br>
                    <small class="text-muted">{{ $menu->deskripsi }}</small>
                </td>
                <td>{{ $menu->kategori }}</td>
                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                <td>
                    <form action="{{ url('/admin/menu/' . $menu->id_menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection