<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Kelola Peminjaman</h2>
            <p class="mt-1 text-sm text-gray-500">Daftar pengajuan dan pengembalian barang laboratorium.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Cetak Laporan PDF --}}
            <form action="{{ route('admin.laporan.pdf') }}" method="GET"
                class="flex flex-col gap-3 rounded-xl border-l-4 border-blue-500 bg-white p-4 shadow-sm ring-1 ring-gray-200 sm:flex-row sm:items-end">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Bulan</label>
                    <select name="bulan"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $namaBulan)
                            <option value="{{ $loop->iteration }}" {{ now()->month == $loop->iteration ? 'selected' : '' }}>
                                {{ $namaBulan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Tahun</label>
                    <input type="number" name="tahun" value="{{ now()->year }}" min="2020" max="2100"
                        class="w-28 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit"
                    class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Cetak Laporan PDF
                </button>
            </form>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center justify-between border-b border-gray-100 bg-gradient-to-r from-slate-50 to-white px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="font-semibold text-gray-800">Daftar Transaksi Peminjaman</h3>
                            <p class="mt-0.5 text-xs text-gray-500">Total {{ $peminjamans->total() }} transaksi</p>
                        </div>
                    </div>
                </div>

                @if ($peminjamans->isEmpty())
                    <div class="p-10 text-center">
                        <h3 class="font-semibold text-gray-700">Belum Ada Transaksi</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Pengajuan peminjaman dari siswa akan muncul di sini.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[1100px] text-left text-sm">
                            <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="p-4">No.</th>
                                    <th class="p-4">Kode Transaksi</th>
                                    <th class="p-4">Siswa</th>
                                    <th class="p-4">Barang</th>
                                    <th class="p-4">Jumlah</th>
                                    <th class="p-4">Tanggal Pinjam</th>
                                    <th class="p-4">Rencana Kembali</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Catatan</th>
                                    <th class="p-4">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($peminjamans as $index => $peminjaman)
                                    <tr class="align-top transition-colors even:bg-slate-50/50 hover:bg-blue-50/40">
                                        <td class="p-4 text-gray-500">{{ $peminjamans->firstItem() + $index }}</td>

                                        <td class="whitespace-nowrap p-4">
                                            <p class="font-mono text-xs font-medium text-gray-800">{{ $peminjaman->kode_transaksi }}</p>
                                        </td>

                                        <td class="whitespace-nowrap p-4">
                                            <div class="flex items-center gap-2.5">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700">
                                                    {{ strtoupper(substr($peminjaman->user->name ?? '?', 0, 1)) }}
                                                </span>
                                                <div>
                                                    <p class="font-medium text-gray-800">{{ $peminjaman->user->name ?? 'Siswa tidak ditemukan' }}</p>
                                                    <p class="text-xs text-gray-500">{{ $peminjaman->user->nis_nip ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap p-4">
                                            <p class="font-medium text-gray-700">{{ $peminjaman->barang->nama_barang ?? 'Barang dihapus' }}</p>
                                            <p class="text-xs text-gray-500">{{ $peminjaman->barang->kode_barang ?? '-' }}</p>
                                        </td>

                                        <td class="whitespace-nowrap p-4 text-gray-600">{{ $peminjaman->jumlah }} unit</td>

                                        <td class="whitespace-nowrap p-4 text-gray-600">
                                            {{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}
                                        </td>

                                        <td class="whitespace-nowrap p-4 text-gray-600">
                                            {{ $peminjaman->tanggal_kembali_rencana->format('d-m-Y') }}
                                        </td>

                                        <td class="whitespace-nowrap p-4">
                                            <x-status-badge :status="$peminjaman->status_transaksi" />
                                        </td>

                                        <td class="max-w-[180px] p-4 text-xs leading-5 text-gray-600">
                                            {{ $peminjaman->catatan_laboran ?? '-' }}
                                        </td>

                                        <td class="min-w-56 p-4">
                                            @if ($peminjaman->status_transaksi === 'Pending')
                                                <div class="flex flex-col gap-2">
                                                    <form action="{{ route('admin.peminjaman.approve', $peminjaman->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            onclick="return confirm('Yakin ingin menyetujui peminjaman ini?')"
                                                            class="w-full rounded-lg bg-sky-600 px-3 py-2 text-xs font-medium text-white hover:bg-sky-700">
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('admin.peminjaman.reject', $peminjaman->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <textarea name="catatan_laboran" rows="2" required maxlength="1000"
                                                            placeholder="Alasan penolakan..."
                                                            class="w-full rounded-lg border border-gray-300 p-2 text-xs focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                                                        <button type="submit"
                                                            onclick="return confirm('Yakin ingin menolak pengajuan ini?')"
                                                            class="mt-2 w-full rounded-lg bg-rose-600 px-3 py-2 text-xs font-medium text-white hover:bg-rose-700">
                                                            Tolak Pengajuan
                                                        </button>
                                                    </form>
                                                </div>
                                            @elseif ($peminjaman->status_transaksi === 'Disetujui')
                                                <form action="{{ route('admin.peminjaman.return', $peminjaman->id) }}" method="POST"
                                                    class="space-y-3" onsubmit="return confirm('Konfirmasi pengembalian barang ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <div>
                                                        <label class="mb-1 block text-xs font-medium text-gray-700">Kondisi Barang</label>
                                                        <select name="kondisi" required
                                                            class="w-full rounded-lg border border-gray-300 p-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                            <option value="Baik">Baik</option>
                                                            <option value="Rusak Ringan">Rusak Ringan</option>
                                                            <option value="Rusak Berat">Rusak Berat</option>
                                                        </select>
                                                    </div>

                                                    <div>
                                                        <label class="mb-1 block text-xs font-medium text-gray-700">Catatan Laboran</label>
                                                        <textarea name="catatan_laboran" rows="2" maxlength="1000"
                                                            placeholder="Catatan kondisi barang (opsional)"
                                                            class="w-full rounded-lg border border-gray-300 p-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                                    </div>

                                                    <button type="submit"
                                                        class="w-full rounded-lg bg-emerald-600 px-3 py-2 text-xs font-medium text-white hover:bg-emerald-700">
                                                        Konfirmasi Pengembalian
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400">Tidak ada aksi</span>
                                            @endif
                                        </td>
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
