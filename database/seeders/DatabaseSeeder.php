<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Kategori::create([
            'nama_kategori' => 'Komputer & Laptop',
            'deskripsi' => 'Perangkat komputer dan laptop untuk praktik.',
        ]);
        Kategori::create([
            'nama_kategori' => 'Perangkat Jaringan',
            'deskripsi' => 'Perangkat infrastruktur jaringan lab.',
        ]);
        Kategori::create([
            'nama_kategori' => 'Alat Perkabelan',
            'deskripsi' => 'Peralatan untuk instalasi kabel jaringan.',
        ]);
        Kategori::create([
            'nama_kategori' => 'Multimedia',
            'deskripsi' => 'Perangkat proyeksi dan pendukung presentasi.',
        ]);
    }
}
