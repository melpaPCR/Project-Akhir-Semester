<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class PesananAdminController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['reservasi.user', 'reservasi.meja', 'menu'])
            ->latest()
            ->get();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function destroy($id)
    {
        Pesanan::findOrFail($id)->delete();
        return back()->with('success', 'Data item pesanan berhasil dihapus.');
    }
}