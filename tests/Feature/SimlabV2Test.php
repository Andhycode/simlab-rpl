<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SimlabV2Test extends TestCase
{
    use RefreshDatabase;

    private function barang(array $attributes = []): Barang
    {
        $kategori = Kategori::firstOrCreate([
            'nama_kategori' => 'Komputer & Laptop',
        ]);

        return Barang::create(array_merge([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'LAB-RPL-001',
            'nama_barang' => 'Laptop Praktik',
            'spesifikasi' => 'Core i5',
            'stok' => 4,
            'kondisi' => 'Baik',
            'status' => 'Tersedia',
        ], $attributes));
    }

    public function test_siswa_cannot_access_laboran_routes(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($siswa)->get('/barang/create')->assertForbidden();
        $this->actingAs($siswa)->get('/admin/peminjaman')->assertForbidden();
    }

    public function test_foto_upload_rejects_non_image(): void
    {
        Storage::fake('public');
        $laboran = User::factory()->create(['role' => 'laboran']);
        $kategori = Kategori::create(['nama_kategori' => 'Multimedia']);

        $response = $this->actingAs($laboran)->post('/barang', [
            'kode_barang' => 'LAB-RPL-002',
            'nama_barang' => 'Proyektor',
            'kategori_id' => $kategori->id,
            'stok' => 1,
            'kondisi' => 'Baik',
            'status' => 'Tersedia',
            'foto' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('foto');
        $this->assertDatabaseMissing('barangs', ['kode_barang' => 'LAB-RPL-002']);
    }

    public function test_katalog_search_and_filter(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $this->barang();
        $this->barang(['kode_barang' => 'LAB-RPL-002', 'nama_barang' => 'Proyektor']);

        $this->actingAs($siswa)->get('/katalog?search=Laptop')
            ->assertOk()
            ->assertSee('Laptop Praktik')
            ->assertDontSee('Proyektor');
    }

    public function test_katalog_secara_default_hanya_menampilkan_barang_tersedia(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $this->barang();
        $this->barang(['kode_barang' => 'LAB-RPL-002', 'nama_barang' => 'Proyektor', 'status' => 'Maintenance']);

        $this->actingAs($siswa)->get('/katalog')
            ->assertOk()
            ->assertSee('Laptop Praktik')
            ->assertDontSee('Proyektor');

        $this->actingAs($siswa)->get('/katalog?status=all')
            ->assertOk()
            ->assertSee('Proyektor');
    }

    public function test_kode_transaksi_memakai_format_trx_tanggal_urutan(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $barang = $this->barang();

        foreach ([1, 2] as $_) {
            $this->actingAs($siswa)->post('/peminjaman', [
                'barang_id' => $barang->id,
                'jumlah' => 1,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_kembali_rencana' => now()->addDay()->toDateString(),
            ])->assertRedirect(route('riwayat-pinjam'));
        }

        $kode = Peminjaman::orderBy('id')->pluck('kode_transaksi')->all();

        $this->assertMatchesRegularExpression('/^TRX-\d{8}-001$/', $kode[0]);
        $this->assertMatchesRegularExpression('/^TRX-\d{8}-002$/', $kode[1]);
    }

    public function test_pengajuan_melebihi_stok_ditolak(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $barang = $this->barang();

        $response = $this->actingAs($siswa)->post('/peminjaman', [
            'barang_id' => $barang->id,
            'jumlah' => 10,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali_rencana' => now()->addDay()->toDateString(),
        ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertDatabaseCount('peminjamans', 0);
    }

    public function test_approve_mengurangi_stok_dan_return_menambah_stok(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $laboran = User::factory()->create(['role' => 'laboran']);
        $barang = $this->barang(['stok' => 2]);

        $peminjaman = Peminjaman::create([
            'kode_transaksi' => 'TRX-TEST-001',
            'user_id' => $siswa->id,
            'barang_id' => $barang->id,
            'jumlah' => 2,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali_rencana' => now()->addDay()->toDateString(),
            'status_transaksi' => 'Pending',
        ]);

        $this->actingAs($laboran)->patch("/admin/peminjaman/{$peminjaman->id}/approve")->assertRedirect();

        $this->assertSame('Disetujui', $peminjaman->fresh()->status_transaksi);
        $this->assertSame(0, $barang->fresh()->stok);
        $this->assertSame('Dipinjam', $barang->fresh()->status);

        $this->actingAs($laboran)->patch("/admin/peminjaman/{$peminjaman->id}/return", [
            'kondisi' => 'Baik',
            'catatan_laboran' => 'Lengkap',
        ])->assertRedirect();

        $this->assertSame('Dikembalikan', $peminjaman->fresh()->status_transaksi);
        $this->assertNotNull($peminjaman->fresh()->tanggal_kembali_aktual);
        $this->assertSame(2, $barang->fresh()->stok);
        $this->assertSame('Tersedia', $barang->fresh()->status);
    }

    public function test_laporan_pdf_dapat_diunduh(): void
    {
        $laboran = User::factory()->create(['role' => 'laboran']);

        $response = $this->actingAs($laboran)->get('/admin/laporan/pdf');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_halaman_utama_dapat_dirender_untuk_kedua_peran(): void
    {
        $barang = $this->barang();
        $laboran = User::factory()->create(['role' => 'laboran']);
        $siswa = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($laboran)->get('/dashboard')->assertOk();
        $this->actingAs($laboran)->get('/barang')->assertOk();
        $this->actingAs($laboran)->get('/barang/create')->assertOk();
        $this->actingAs($laboran)->get("/barang/{$barang->id}/edit")->assertOk();
        $this->actingAs($laboran)->get('/admin/peminjaman')->assertOk();

        $this->actingAs($siswa)->get('/dashboard')->assertOk();
        $this->actingAs($siswa)->get('/katalog')->assertOk();
        $this->actingAs($siswa)->get('/riwayat-pinjam')->assertOk();
    }
}
