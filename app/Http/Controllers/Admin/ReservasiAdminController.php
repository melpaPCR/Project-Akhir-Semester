<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservasi::with(['user', 'meja', 'pesanan.menu'])->latest();

        if ($request->filled('status')) {
            $query->where('status_reservasi', $request->status);
        }

        $reservasis = $query->get();

        return view('admin.reservasi.index', compact('reservasis'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $request->validate([
            'status_reservasi' => 'required|in:dikonfirmasi,dibatalkan,selesai',
        ]);

        $reservasi = Reservasi::findOrFail($id);

        // Jika sudah ditolak atau selesai, kunci permanen
        if (in_array($reservasi->status_reservasi, ['dibatalkan', 'selesai'])) {
            return back()->with('error', 'Status reservasi ini sudah final dan tidak dapat diubah lagi.');
        }

        // Jika sudah dikonfirmasi, hanya boleh diubah ke 'selesai'
        if ($reservasi->status_reservasi === 'dikonfirmasi' && $request->status_reservasi !== 'selesai') {
            return back()->with('error', 'Reservasi yang sudah dikonfirmasi hanya dapat ditandai selesai.');
        }

        $reservasi->update([
            'status_reservasi' => $request->status_reservasi,
        ]);

        return back()->with('success', 'Status reservasi berhasil diperbarui.');
    }
}