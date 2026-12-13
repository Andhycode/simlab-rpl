<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);

        if ($barang->status !== 'Tersedia' || $barang->stok < 1) {
            return back()
                ->withErrors(['barang_id' => 'Barang sedang tidak tersedia.'])
                ->withInput();
        }

        if ($validated['jumlah'] > $barang->stok) {
            return back()
                ->withErrors(['jumlah' => 'Jumlah peminjaman melebihi stok yang tersedia.'])
                ->withInput();
        }

        Peminjaman::create([
            'kode_transaksi' => 'SIM-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(4)),
            'user_id' => $request->user()->id,
            'barang_id' => $barang->id,
            'jumlah' => $validated['jumlah'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
            'status_transaksi' => 'Pending',
        ]);

        return redirect()->route('riwayat-pinjam')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function riwayat(Request $request)
    {
        $peminjamans = Peminjaman::with('barang')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('peminjaman.riwayat', compact('peminjamans'));
    }
}
