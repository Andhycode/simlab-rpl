<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function cetakPdf(Request $request)
    {
        $validated = $request->validate([
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2020|max:2100',
        ]);

        $bulan = (int) ($validated['bulan'] ?? now()->month);
        $tahun = (int) ($validated['tahun'] ?? now()->year);

        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->orderBy('created_at')
            ->get();

        $ringkasan = [
            'total' => $peminjamans->count(),
            'pending' => $peminjamans->where('status_transaksi', 'Pending')->count(),
            'disetujui' => $peminjamans->where('status_transaksi', 'Disetujui')->count(),
            'ditolak' => $peminjamans->where('status_transaksi', 'Ditolak')->count(),
            'dikembalikan' => $peminjamans->where('status_transaksi', 'Dikembalikan')->count(),
        ];

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'peminjamans',
            'ringkasan',
            'bulan',
            'tahun',
            'namaBulan'
        ))->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-peminjaman-' . $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '.pdf'
        );
    }
}
