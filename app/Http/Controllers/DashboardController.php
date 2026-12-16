<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role === 'laboran') {
            $totalAset = Barang::count();

            $unitTersedia = Barang::where('status', 'Tersedia')
                ->sum('stok');

            $unitMaintenance = Barang::where('status', 'Maintenance')
                ->sum('stok');

            $unitDipinjam = Peminjaman::where(
                'status_transaksi',
                'Disetujui'
            )->sum('jumlah');

            $pengajuanPending = Peminjaman::where(
                'status_transaksi',
                'Pending'
            )->count();

            $peminjamansTerbaru = Peminjaman::with(['user', 'barang'])
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard', compact(
                'totalAset',
                'unitTersedia',
                'unitMaintenance',
                'unitDipinjam',
                'pengajuanPending',
                'peminjamansTerbaru'
            ));
        }

        $userId = $request->user()->id;

        $totalPeminjaman = Peminjaman::where('user_id', $userId)
            ->count();

        $peminjamanPending = Peminjaman::where('user_id', $userId)
            ->where('status_transaksi', 'Pending')
            ->count();

        $peminjamanDisetujui = Peminjaman::where('user_id', $userId)
            ->where('status_transaksi', 'Disetujui')
            ->count();

        $peminjamanDikembalikan = Peminjaman::where('user_id', $userId)
            ->where('status_transaksi', 'Dikembalikan')
            ->count();

        $peminjamansTerbaru = Peminjaman::with('barang')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalPeminjaman',
            'peminjamanPending',
            'peminjamanDisetujui',
            'peminjamanDikembalikan',
            'peminjamansTerbaru'
        ));
    }
}
