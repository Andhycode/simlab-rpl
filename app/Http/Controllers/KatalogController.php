<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $status = $request->input('status', 'Tersedia');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $barangs = $query->latest()->paginate(9)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('katalog.index', compact('barangs', 'kategoris'));
    }
}
