<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Katalog Barang</h2>
            <p class="mt-1 text-sm text-gray-500">Cari perangkat yang tersedia dan ajukan peminjaman.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Pencarian dan Filter --}}
            <form action="{{ route('katalog.index') }}" method="GET"
                class="mb-6 grid grid-cols-1 gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-200 md:grid-cols-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama atau kode barang..."
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                <select name="kategori"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Tersedia" {{ request('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Dipinjam" {{ request('status', 'Tersedia') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Maintenance" {{ request('status', 'Tersedia') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="all" {{ request('status', 'Tersedia') == 'all' ? 'selected' : '' }}>Semua Status</option>
                </select>

                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Cari Barang
                </button>
            </form>

            {{-- Katalog --}}
            @if ($barangs->isEmpty())
                <div class="rounded-xl bg-white p-8 text-center text-gray-500 shadow-sm ring-1 ring-gray-200">
                    Tidak ada barang yang ditemukan.
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($barangs as $barang)
                        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 transition hover:shadow-md">
                            @if ($barang->foto)
                                <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}"
                                    class="h-48 w-full object-cover">
                            @else
                                <div class="flex h-48 w-full items-center justify-center bg-gray-100 text-sm text-gray-400">
                                    Tidak ada foto
                                </div>
                            @endif

                            <div class="p-5">
                                <div class="mb-2 flex items-start justify-between gap-3">
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $barang->nama_barang }}</h3>
                                    <x-status-badge :status="$barang->status" class="shrink-0" />
                                </div>

                                <p class="text-sm text-gray-500">{{ $barang->kode_barang }}</p>
                                <p class="mt-2 text-sm text-gray-600">Kategori: {{ $barang->kategori->nama_kategori }}</p>
                                <p class="mt-1 text-sm font-medium text-gray-800">Sisa stok: {{ $barang->stok }} unit</p>

                                <div class="mt-4 border-t border-gray-100 pt-4">
                                    <form action="{{ route('peminjaman.store') }}" method="POST" data-loan-form>
                                        @csrf
                                        <input type="hidden" name="barang_id" value="{{ $barang->id }}">

                                        <div class="space-y-3">
                                            <div>
                                                <label class="mb-1 block text-sm font-medium text-gray-700">Jumlah</label>
                                                <input type="number" name="jumlah" min="1" max="{{ $barang->stok }}"
                                                    value="{{ old('barang_id') == $barang->id ? old('jumlah') : '' }}"
                                                    required
                                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                    {{ $barang->stok < 1 ? 'disabled' : '' }}>
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                                                <input type="date" name="tanggal_pinjam"
                                                    min="{{ now()->toDateString() }}"
                                                    value="{{ old('barang_id') == $barang->id ? old('tanggal_pinjam') : '' }}"
                                                    required
                                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                    {{ $barang->stok < 1 ? 'disabled' : '' }}>
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-sm font-medium text-gray-700">Rencana Tanggal Kembali</label>
                                                <input type="date" name="tanggal_kembali_rencana"
                                                    min="{{ old('barang_id') == $barang->id ? old('tanggal_pinjam', now()->toDateString()) : now()->toDateString() }}"
                                                    value="{{ old('barang_id') == $barang->id ? old('tanggal_kembali_rencana') : '' }}"
                                                    required
                                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                    {{ $barang->stok < 1 ? 'disabled' : '' }}>
                                            </div>

                                            <button type="submit"
                                                class="w-full rounded-lg px-4 py-2 text-sm font-medium text-white {{ $barang->stok > 0 && $barang->status === 'Tersedia' ? 'bg-blue-600 hover:bg-blue-700' : 'cursor-not-allowed bg-gray-400' }}"
                                                {{ $barang->stok < 1 || $barang->status !== 'Tersedia' ? 'disabled' : '' }}>
                                                Ajukan Peminjaman
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $barangs->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
