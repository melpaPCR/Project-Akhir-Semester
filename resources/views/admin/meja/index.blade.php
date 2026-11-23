@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Kelola Data Meja</h3>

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

<table class="table table-bordered bg-white shadow-sm">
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
        @foreach($mejas as $i => $meja)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $meja->nomor_meja }}</td>
                <td>{{ $meja->kapasitas }} Orang</td>
                <td><span class="badge bg-success">{{ $meja->status }}</span></td>
                <td>
                    <form action="{{ url('/admin/meja/' . $meja->id_meja) }}" method="POST" onsubmit="return confirm('Hapus meja ini?')">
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