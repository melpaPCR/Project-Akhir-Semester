@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h3 class="fw-bold mb-1">Login dan Registrasi</h3>
    <p class="text-muted small">Masuk ke akun Anda untuk melakukan reservasi meja dan pemesanan menu</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-figma p-4">
            <div class="row g-4">
                <!-- Kolom Kiri: Login -->
                <div class="col-md-6 border-end pe-md-4">
                    <h5 class="fw-bold mb-3">Login ke Akun Anda</h5>
                    <form action="{{ url('/login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Email</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Masukkan password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('loginPassword', 'iconLogin')">
                                    <i class="bi bi-eye" id="iconLogin"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-brown w-100 py-2">Login</button>
                    </form>
                </div>

                <!-- Kolom Kanan: Registrasi -->
                <div class="col-md-6 ps-md-4">
                    <h5 class="fw-bold mb-3">Belum Punya Akun?</h5>
                    <form action="{{ url('/register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="regPassword" class="form-control" minlength="6" placeholder="Minimal 6 karakter" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('regPassword', 'iconReg')">
                                    <i class="bi bi-eye" id="iconReg"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-2">Daftar Akun</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
@endsection