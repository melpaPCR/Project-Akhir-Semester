@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Kelola Data Meja</h3>

<!-- Form Tambah Meja -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ url('/admin/meja') }}" method="POST" class="row g-2">
            @csrf
            <div class="col-md-4">
                <input type="text" name="nomor_meja" class="form-control" placeholder="Nomor Meja (cth: Meja 10)" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="kapasitas" class="form-control" placeholder="Kapasitas Orang" min="1" required>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="tersedia">Tersedia</option>
                    <option value="tidak_tersedia">Tidak Tersedia</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Tambah Meja</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Daftar Meja -->
<div class="table-responsive">
    <table class="table table-bordered bg-white shadow-sm align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nomor Meja</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mejas as $i => $meja)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $meja->nomor_meja }}</td>
                    <td>{{ $meja->kapasitas }} Orang</td>
                    <td>
                        @if($meja->status === 'tersedia')
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Tidak Tersedia</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditMeja{{ $meja->id_meja }}">
                                Edit
                            </button>
                            <form action="{{ url('/admin/meja/' . $meja->id_meja) }}" method="POST" onsubmit="return confirm('Hapus meja ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>

                <!-- Modal Edit Meja -->
                <div class="modal fade" id="modalEditMeja{{ $meja->id_meja }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title">Edit Data: {{ $meja->nomor_meja }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ url('/admin/meja/' . $meja->id_meja) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Meja</label>
                                        <input type="text" name="nomor_meja" class="form-control" value="{{ $meja->nomor_meja }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kapasitas (Orang)</label>
                                        <input type="number" name="kapasitas" class="form-control" value="{{ $meja->kapasitas }}" min="1" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Status Meja</label>
                                        <select name="status" class="form-select" required>
                                            <option value="tersedia" {{ $meja->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                            <option value="tidak_tersedia" {{ $meja->status === 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                                        </select>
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
                    <td colspan="5" class="text-center text-muted">Belum ada data meja.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection