<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Inventaris Lab RPL
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar barang laboratorium
                </p>
            </div>

            <a href="{{ route('barang.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                + Tambah Barang
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center justify-between border-b border-gray-100 bg-gradient-to-r from-slate-50 to-white px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="font-semibold text-gray-800">Daftar Inventaris</h3>
                            <p class="mt-0.5 text-xs text-gray-500">{{ $barangs->count() }} jenis barang terdaftar</p>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3.5">Foto</th>
                                <th class="px-4 py-3.5">Kode</th>
                                <th class="px-4 py-3.5">Nama</th>
                                <th class="px-4 py-3.5">Spesifikasi</th>
                                <th class="px-4 py-3.5">Kategori</th>
                                <th class="px-4 py-3.5">Stok</th>
                                <th class="px-4 py-3.5">Kondisi</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($barangs as $barang)
                                <tr class="transition-colors even:bg-slate-50/50 hover:bg-blue-50/40">
                                    <td class="px-4 py-3">
                                        @if ($barang->foto)
                                            <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}"
                                                class="h-12 w-12 rounded-lg object-cover ring-1 ring-gray-200">
                                        @else
                                            <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-slate-100 text-xs text-slate-400 ring-1 ring-slate-200">
                                                -
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-600">{{ $barang->kode_barang }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $barang->nama_barang }}</td>
                                    <td class="max-w-xs px-4 py-3 text-gray-600">{{ $barang->spesifikasi ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $barang->kategori->nama_kategori }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 font-semibold text-gray-700">{{ $barang->stok }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        @php
                                            $kondisiClass = match ($barang->kondisi) {
                                                'Baik' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                                'Rusak Ringan' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                                'Rusak Berat' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                                default => 'bg-gray-50 text-gray-700 ring-gray-200',
                                            };
                                        @endphp
                                        <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $kondisiClass }}">
                                            {{ $barang->kondisi }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <x-status-badge :status="$barang->status" />
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('barang.edit', $barang) }}"
                                                class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-amber-600">
                                                Edit
                                            </a>
                                            <form action="{{ route('barang.destroy', $barang) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')"
                                                    class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-rose-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-12 text-center">
                                        <p class="font-medium text-gray-600">Belum ada barang.</p>
                                        <p class="mt-1 text-sm text-gray-500">Tambahkan barang pertama ke inventaris laboratorium.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
