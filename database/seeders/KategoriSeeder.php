<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::firstOrCreate([
            'nama_kategori' => 'Komputer & Laptop',
            'deskripsi' => 'Perangkat komputer dan laptop untuk praktik.',
        ]);
        Kategori::firstOrCreate([
            'nama_kategori' => 'Perangkat Jaringan',
            'deskripsi' => 'Perangkat infrastruktur jaringan lab.',
        ]);
        Kategori::firstOrCreate([
            'nama_kategori' => 'Alat Perkabelan',
            'deskripsi' => 'Peralatan untuk instalasi kabel jaringan.',
        ]);
        Kategori::firstOrCreate([
            'nama_kategori' => 'Multimedia',
            'deskripsi' => 'Perangkat proyeksi dan pendukung presentasi.',
        ]);
    }
}
