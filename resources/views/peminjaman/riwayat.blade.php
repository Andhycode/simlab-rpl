<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Riwayat Peminjaman</h2>
                <p class="mt-1 text-sm text-gray-500">Daftar transaksi peminjaman barang milik Anda.</p>
            </div>

            <a href="{{ route('katalog.index') }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                Lihat Katalog
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Informasi Siswa --}}
            <div class="grid grid-cols-1 gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 sm:grid-cols-3">
                <div class="rounded-lg bg-blue-50 p-4 ring-1 ring-blue-100">
                    <p class="text-xs uppercase text-blue-600">Nama Siswa</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 ring-1 ring-slate-200">
                    <p class="text-xs uppercase text-slate-500">NIS</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ auth()->user()->nis_nip }}</p>
                </div>
                <div class="rounded-lg bg-emerald-50 p-4 ring-1 ring-emerald-100">
                    <p class="text-xs uppercase text-emerald-600">Total Peminjaman</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ $peminjamans->total() }} transaksi</p>
                </div>
            </div>

            {{-- Daftar Riwayat --}}
            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center gap-3 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-white px-5 py-4">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-semibold text-gray-800">Daftar Riwayat</h3>
                        <p class="mt-0.5 text-xs text-gray-500">{{ $peminjamans->total() }} transaksi tercatat</p>
                    </div>
                </div>

                @if ($peminjamans->isEmpty())
                    <div class="p-10 text-center">
                        <h3 class="font-semibold text-gray-700">Belum Ada Peminjaman</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Pengajuan peminjaman yang Anda lakukan akan muncul di sini.
                        </p>
                        <a href="{{ route('katalog.index') }}"
                            class="mt-4 inline-block rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            Lihat Katalog
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px] text-left text-sm">
                            <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="p-4">No.</th>
                                    <th class="p-4">Kode Transaksi</th>
                                    <th class="p-4">Nama Barang</th>
                                    <th class="p-4">Jumlah</th>
                                    <th class="p-4">Tanggal Pinjam</th>
                                    <th class="p-4">Rencana Kembali</th>
                                    <th class="p-4">Tanggal Kembali</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Catatan Laboran</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($peminjamans as $index => $peminjaman)
                                    <tr class="transition-colors even:bg-slate-50/50 hover:bg-blue-50/40">
                                        <td class="p-4 text-gray-500">{{ $peminjamans->firstItem() + $index }}</td>
                                        <td class="whitespace-nowrap p-4">
                                            <p class="font-mono text-xs font-medium text-gray-800">{{ $peminjaman->kode_transaksi }}</p>
                                        </td>
                                        <td class="p-4">
                                            <p class="font-medium text-gray-700">{{ $peminjaman->barang->nama_barang ?? 'Barang dihapus' }}</p>
                                            <p class="text-xs text-gray-500">{{ $peminjaman->barang->kode_barang ?? '-' }}</p>
                                        </td>
                                        <td class="whitespace-nowrap p-4 text-gray-600">{{ $peminjaman->jumlah }} unit</td>
                                        <td class="whitespace-nowrap p-4 text-gray-600">{{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}</td>
                                        <td class="whitespace-nowrap p-4 text-gray-600">{{ $peminjaman->tanggal_kembali_rencana->format('d-m-Y') }}</td>
                                        <td class="whitespace-nowrap p-4 text-gray-600">
                                            {{ $peminjaman->tanggal_kembali_aktual ? $peminjaman->tanggal_kembali_aktual->format('d-m-Y') : '-' }}
                                        </td>
                                        <td class="whitespace-nowrap p-4">
                                            <x-status-badge :status="$peminjaman->status_transaksi" />
                                        </td>
                                        <td class="max-w-[200px] p-4 text-xs leading-5 text-gray-600">{{ $peminjaman->catatan_laboran ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-gray-100 p-4">
                        {{ $peminjamans->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
