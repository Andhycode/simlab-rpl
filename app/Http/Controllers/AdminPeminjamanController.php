<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->latest()
            ->paginate(10);

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function approve($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $peminjaman = Peminjaman::lockForUpdate()
                    ->findOrFail($id);

                if ($peminjaman->status_transaksi !== 'Pending') {
                    throw new \Exception('Pengajuan ini sudah diproses.');
                }

                $barang = Barang::whereKey($peminjaman->barang_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($barang->stok < $peminjaman->jumlah) {
                    throw new \Exception('Stok barang tidak mencukupi.');
                }

                $barang->stok -= $peminjaman->jumlah;

                if ((int) $barang->stok === 0) {
                    $barang->status = 'Dipinjam';
                }

                $barang->save();

                $peminjaman->update([
                    'status_transaksi' => 'Disetujui',
                ]);
            });

            return back()->with(
                'success',
                'Peminjaman berhasil disetujui.'
            );
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan_laboran' => 'required|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($id, $validated) {
                $peminjaman = Peminjaman::lockForUpdate()
                    ->findOrFail($id);

                if ($peminjaman->status_transaksi !== 'Pending') {
                    throw new \Exception('Pengajuan ini sudah diproses.');
                }

                $peminjaman->update([
                    'status_transaksi' => 'Ditolak',
                    'catatan_laboran' => $validated['catatan_laboran'],
                ]);
            });

            return back()->with(
                'success',
                'Pengajuan peminjaman berhasil ditolak.'
            );
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function returnItem(Request $request, $id)
    {
        $validated = $request->validate([
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'catatan_laboran' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($id, $validated) {
                $peminjaman = Peminjaman::lockForUpdate()
                    ->findOrFail($id);

                if ($peminjaman->status_transaksi !== 'Disetujui') {
                    throw new \Exception(
                        'Transaksi ini tidak dapat dikembalikan.'
                    );
                }

                $barang = Barang::whereKey($peminjaman->barang_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $barang->stok += $peminjaman->jumlah;
                $barang->kondisi = $validated['kondisi'];

                if ($barang->status !== 'Maintenance') {
                    $barang->status = 'Tersedia';
                }

                $barang->save();

                $peminjaman->update([
                    'status_transaksi' => 'Dikembalikan',
                    'tanggal_kembali_aktual' => now()->toDateString(),
                    'catatan_laboran' => $validated['catatan_laboran'] ?? null,
                ]);
            });

            return back()->with(
                'success',
                'Barang berhasil dikembalikan.'
            );
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
