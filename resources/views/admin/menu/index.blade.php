@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Kelola Data Menu</h3>
    <button type="button" class="btn btn-warning fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
        <i class="bi bi-plus-circle me-1"></i> Tambah Menu Baru
    </button>
</div>

<div class="table-responsive">
    <table class="table table-bordered bg-white shadow-sm align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $i => $menu)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="width: 85px;">
                        @if($menu->gambar)
                            <img src="{{ asset('storage/' . $menu->gambar) }}" width="65" height="65" style="object-fit: cover;" class="rounded">
                        @else
                            <span class="text-muted small">Tanpa Foto</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $menu->nama_menu }}</strong><br>
                        <small class="text-muted">{{ $menu->deskripsi ?: '-' }}</small>
                    </td>
                    <td><span class="badge bg-secondary">{{ $menu->kategori }}</span></td>
                    <td class="fw-semibold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditMenu{{ $menu->id_menu }}">
                                Edit
                            </button>
                            <form action="{{ url('/admin/menu/' . $menu->id_menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>

                <!-- Modal Edit Menu -->
                <div class="modal fade" id="modalEditMenu{{ $menu->id_menu }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title">Edit Menu: {{ $menu->nama_menu }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ url('/admin/menu/' . $menu->id_menu) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Menu</label>
                                        <input type="text" name="nama_menu" class="form-control" value="{{ $menu->nama_menu }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kategori</label>
                                        <select name="kategori" class="form-select">
                                            <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                            <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                            <option value="Dessert" {{ $menu->kategori == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Harga (Rp)</label>
                                        <input type="number" name="harga" class="form-control" value="{{ $menu->harga }}" min="0" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="2">{{ $menu->deskripsi }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ganti Foto Menu (Opsional)</label>
                                        <input type="file" name="gambar" class="form-control" accept="image/*">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data menu. Klik "Tambah Menu Baru" untuk menambahkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Menu Baru -->
<div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Tambah Menu Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('/admin/menu') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Menu</label>
                        <input type="text" name="nama_menu" class="form-control" placeholder="Contoh: Sate Ayam Madura" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Dessert">Dessert</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 35000" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Menu</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Deskripsi singkat hidangan..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Menu (JPG/PNG, Maks 2MB)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection