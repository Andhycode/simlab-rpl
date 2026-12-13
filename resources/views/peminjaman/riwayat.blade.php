
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto p-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Riwayat Peminjaman
            </h1>
            <p class="text-gray-500 mt-1">
                Daftar transaksi peminjaman barang milik Anda.
            </p>
        </div>

        {{-- Flash Alert --}}
        @if (session('success'))
            <div class="bg-emerald-100 text-emerald-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-100 text-rose-800 p-4 rounded-lg mb-5">
                <p class="font-semibold mb-2">Terjadi kesalahan:</p>

                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Informasi Siswa --}}
        <div class="bg-white rounded-lg shadow-sm p-5 mb-6">
            <p class="text-sm text-gray-500">Nama Siswa</p>
            <p class="font-semibold text-gray-800">
                {{ auth()->user()->name }}
            </p>

            <p class="text-sm text-gray-500 mt-3">NIS/NIP</p>
            <p class="font-semibold text-gray-800">
                {{ auth()->user()->nis_nip }}
            </p>
        </div>

        {{-- Daftar Riwayat --}}
        @if ($peminjamans->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                <h2 class="font-semibold text-gray-700">
                    Belum Ada Peminjaman
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Pengajuan peminjaman yang Anda lakukan akan muncul di sini.
                </p>

                <a href="{{ route('katalog.index') }}"
                    class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Lihat Katalog
                </a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="p-3">No.</th>
                            <th class="p-3">Kode Transaksi</th>
                            <th class="p-3">Nama Barang</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Tanggal Pinjam</th>
                            <th class="p-3">Rencana Kembali</th>
                            <th class="p-3">Tanggal Kembali</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Catatan Laboran</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @foreach ($peminjamans as $index => $peminjaman)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3">
                                    {{ $peminjamans->firstItem() + $index }}
                                </td>

                                <td class="p-3 font-medium">
                                    {{ $peminjaman->kode_transaksi }}
                                </td>

                                <td class="p-3">
                                    {{ $peminjaman->barang->nama_barang ?? 'Barang dihapus' }}
                                </td>

                                <td class="p-3">
                                    {{ $peminjaman->jumlah }} unit
                                </td>

                                <td class="p-3 whitespace-nowrap">
                                    {{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}
                                </td>

                                <td class="p-3 whitespace-nowrap">
                                    {{ $peminjaman->tanggal_kembali_rencana->format('d-m-Y') }}
                                </td>

                                <td class="p-3 whitespace-nowrap">
                                    {{ $peminjaman->tanggal_kembali_aktual
                                        ? $peminjaman->tanggal_kembali_aktual->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td class="p-3 whitespace-nowrap">
                                    @if ($peminjaman->status_transaksi === 'Pending')
                                        <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded-full text-xs font-medium">
                                            Pending
                                        </span>
                                    @elseif ($peminjaman->status_transaksi === 'Disetujui')
                                        <span class="bg-sky-100 text-sky-800 px-2 py-1 rounded-full text-xs font-medium">
                                            Disetujui
                                        </span>
                                    @elseif ($peminjaman->status_transaksi === 'Dikembalikan')
                                        <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded-full text-xs font-medium">
                                            Dikembalikan
                                        </span>
                                    @elseif ($peminjaman->status_transaksi === 'Ditolak')
                                        <span class="bg-rose-100 text-rose-800 px-2 py-1 rounded-full text-xs font-medium">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td class="p-3">
                                    {{ $peminjaman->catatan_laboran ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $peminjamans->links() }}
            </div>
        @endif

    </div>
</body>

</html>
