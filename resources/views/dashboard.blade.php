<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard SIMLAB-RPL
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Sistem Manajemen Inventaris Lab RPL
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Salam Pengguna --}}
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Halo, {{ Auth::user()->name }}!
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    @if (Auth::user()->role === 'laboran')
                        Selamat datang di panel pengelolaan laboratorium.
                    @else
                        Selamat datang di sistem peminjaman alat laboratorium.
                    @endif
                </p>
            </div>

            {{-- DASHBOARD LABORAN --}}
            @if (Auth::user()->role === 'laboran')

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-500">Total Aset</p>
                        <p class="mt-3 text-3xl font-bold text-gray-800">
                            {{ $totalAset }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">Jenis barang terdaftar</p>
                    </div>

                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-500">Unit Tersedia</p>
                        <p class="mt-3 text-3xl font-bold text-emerald-600">
                            {{ $unitTersedia }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">Siap digunakan</p>
                    </div>

                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-500">Unit Dipinjam</p>
                        <p class="mt-3 text-3xl font-bold text-blue-600">
                            {{ $unitDipinjam }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">Sedang dipinjam siswa</p>
                    </div>

                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-500">Unit Maintenance</p>
                        <p class="mt-3 text-3xl font-bold text-amber-600">
                            {{ $unitMaintenance }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">Dalam perawatan</p>
                    </div>
                </div>

                {{-- Pengajuan Pending --}}
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-semibold text-amber-900">
                            Pengajuan Menunggu Persetujuan
                        </h3>
                        <p class="mt-1 text-sm text-amber-700">
                            Ada {{ $pengajuanPending }} pengajuan peminjaman yang perlu diperiksa.
                        </p>
                    </div>

                    <a href="{{ route('admin.peminjaman.index') }}"
                        class="mt-4 inline-flex items-center justify-center rounded-lg bg-amber-600 px-4 py-2 text-sm font-medium text-white hover:bg-amber-700 sm:mt-0">
                        Kelola Peminjaman
                    </a>
                </div>

                {{-- Menu Laboran --}}
                <div>
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">
                        Menu Pengelolaan
                    </h3>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <a href="{{ route('barang.index') }}"
                            class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md">
                            <h4 class="font-semibold text-gray-800">Data Barang</h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Tambah, ubah, dan kelola inventaris laboratorium.
                            </p>
                            <span class="mt-4 inline-block text-sm font-medium text-blue-600">
                                Lihat Data Barang →
                            </span>
                        </a>

                        <a href="{{ route('admin.peminjaman.index') }}"
                            class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md">
                            <h4 class="font-semibold text-gray-800">Kelola Peminjaman</h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Periksa pengajuan, persetujuan, dan pengembalian alat.
                            </p>
                            <span class="mt-4 inline-block text-sm font-medium text-blue-600">
                                Lihat Peminjaman →
                            </span>
                        </a>

                        <a href="{{ route('admin.laporan.pdf') }}"
                            class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md">
                            <h4 class="font-semibold text-gray-800">Laporan Peminjaman</h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Unduh rekapitulasi transaksi peminjaman dalam format PDF.
                            </p>
                            <span class="mt-4 inline-block text-sm font-medium text-blue-600">
                                Unduh Laporan PDF →
                            </span>
                        </a>

                    </div>
                </div>

                {{-- Transaksi Terbaru --}}
                <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                    <div class="flex items-center justify-between border-b border-gray-100 bg-gradient-to-r from-slate-50 to-white px-5 py-4">
                        <h3 class="font-semibold text-gray-800">
                            Pengajuan Terbaru
                        </h3>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                            {{ $peminjamansTerbaru->count() }} data
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Kode Transaksi</th>
                                    <th class="px-5 py-3">Siswa</th>
                                    <th class="px-5 py-3">Barang</th>
                                    <th class="px-5 py-3">Jumlah</th>
                                    <th class="px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($peminjamansTerbaru as $peminjaman)
                                    <tr class="transition-colors even:bg-slate-50/50 hover:bg-blue-50/40">
                                        <td class="whitespace-nowrap px-5 py-4 font-mono text-xs font-medium text-gray-800">
                                            {{ $peminjaman->kode_transaksi }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <div class="flex items-center gap-2">
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-100 text-[11px] font-semibold text-blue-700">
                                                    {{ strtoupper(substr($peminjaman->user->name, 0, 1)) }}
                                                </span>
                                                <span class="text-gray-700">{{ $peminjaman->user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-gray-600">
                                            {{ $peminjaman->barang->nama_barang }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                            {{ $peminjaman->jumlah }} unit
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <x-status-badge :status="$peminjaman->status_transaksi" />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                            Belum ada pengajuan peminjaman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- DASHBOARD SISWA --}}
            @else

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-500">Total Peminjaman</p>
                        <p class="mt-3 text-3xl font-bold text-gray-800">
                            {{ $totalPeminjaman }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-500">Menunggu Persetujuan</p>
                        <p class="mt-3 text-3xl font-bold text-amber-600">
                            {{ $peminjamanPending }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-500">Sedang Dipinjam</p>
                        <p class="mt-3 text-3xl font-bold text-blue-600">
                            {{ $peminjamanDisetujui }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-500">Dikembalikan</p>
                        <p class="mt-3 text-3xl font-bold text-emerald-600">
                            {{ $peminjamanDikembalikan }}
                        </p>
                    </div>
                </div>

                {{-- Menu Siswa --}}
                <div>
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">
                        Menu Peminjaman
                    </h3>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <a href="{{ route('katalog.index') }}"
                            class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md">
                            <h4 class="font-semibold text-gray-800">Katalog Barang</h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Cari dan ajukan peminjaman alat laboratorium.
                            </p>
                            <span class="mt-4 inline-block text-sm font-medium text-blue-600">
                                Buka Katalog →
                            </span>
                        </a>

                        <a href="{{ route('riwayat-pinjam') }}"
                            class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md">
                            <h4 class="font-semibold text-gray-800">Riwayat Peminjaman</h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Pantau status pengajuan dan riwayat transaksi.
                            </p>
                            <span class="mt-4 inline-block text-sm font-medium text-blue-600">
                                Lihat Riwayat →
                            </span>
                        </a>
                    </div>
                </div>

                {{-- Riwayat Terbaru Siswa --}}
                <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                    <div class="flex items-center justify-between border-b border-gray-100 bg-gradient-to-r from-slate-50 to-white px-5 py-4">
                        <h3 class="font-semibold text-gray-800">
                            Peminjaman Terbaru
                        </h3>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                            {{ $peminjamansTerbaru->count() }} data
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Kode Transaksi</th>
                                    <th class="px-5 py-3">Barang</th>
                                    <th class="px-5 py-3">Jumlah</th>
                                    <th class="px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($peminjamansTerbaru as $peminjaman)
                                    <tr class="transition-colors even:bg-slate-50/50 hover:bg-blue-50/40">
                                        <td class="whitespace-nowrap px-5 py-4 font-mono text-xs font-medium text-gray-800">
                                            {{ $peminjaman->kode_transaksi }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <p class="font-medium text-gray-700">{{ $peminjaman->barang->nama_barang }}</p>
                                            <p class="text-xs text-gray-500">{{ $peminjaman->barang->kode_barang }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                            {{ $peminjaman->jumlah }} unit
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <x-status-badge :status="$peminjaman->status_transaksi" />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-10 text-center text-gray-500">
                                            Belum ada riwayat peminjaman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>