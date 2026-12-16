<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaPeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);

        if ($barang->status !== 'Tersedia' || $barang->stok < 1) {
            return back()
                ->withErrors(['barang_id' => 'Barang sedang tidak tersedia.'])
                ->withInput();
        }

        $validated += $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $barang->stok,
        ], [
            'jumlah.max' => 'Jumlah peminjaman melebihi stok yang tersedia.',
        ]);

        // shortcut: urutan harian dari kode terakhir; retry menangani pengajuan bersamaan.
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                DB::transaction(function () use ($request, $barang, $validated) {
                    Peminjaman::create([
                        'kode_transaksi' => $this->kodeTransaksi(),
                        'user_id' => $request->user()->id,
                        'barang_id' => $barang->id,
                        'jumlah' => $validated['jumlah'],
                        'tanggal_pinjam' => $validated['tanggal_pinjam'],
                        'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
                        'status_transaksi' => 'Pending',
                    ]);
                });

                break;
            } catch (QueryException $e) {
                if ($attempt === 3 || $e->getCode() !== '23000') {
                    throw $e;
                }
            }
        }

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

    private function kodeTransaksi(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';
        $terakhir = Peminjaman::where('kode_transaksi', 'like', $prefix . '%')
            ->orderByDesc('kode_transaksi')
            ->lockForUpdate()
            ->value('kode_transaksi');

        $urutan = $terakhir ? (int) substr($terakhir, -3) + 1 : 1;

        return $prefix . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
    }
}
