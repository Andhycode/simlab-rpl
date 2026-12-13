
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Barang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">Katalog Barang</h1>

        {{-- Flash Alert --}}
        @if (session('success'))
            <div class="bg-emerald-100 text-emerald-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-100 text-rose-800 p-4 rounded-lg mb-5">
                <p class="font-semibold mb-2">Pengajuan gagal:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('katalog.index') }}" method="GET"
            class="bg-white p-4 rounded-lg shadow-sm mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">

            <input type="text" name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau kode barang..."
                class="border border-gray-300 rounded-lg px-3 py-2">

            <select name="kategori" class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Status</option>
                <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>
                    Tersedia
                </option>
                <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>
                    Dipinjam
                </option>
                <option value="Maintenance" {{ request('status') == 'Maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>
            </select>

            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2">
                Cari Barang
            </button>
        </form>

        {{-- Katalog --}}
        @if ($barangs->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-8 text-center text-gray-500">
                Tidak ada barang yang ditemukan.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($barangs as $barang)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                        {{-- Foto Barang --}}
                        @if ($barang->foto)
                            <img src="{{ asset('storage/' . $barang->foto) }}"
                                alt="{{ $barang->nama_barang }}"
                                class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                                Tidak ada foto
                            </div>
                        @endif

                        <div class="p-5">
                            <div class="flex justify-between items-start gap-3 mb-2">
                                <h2 class="text-lg font-semibold">
                                    {{ $barang->nama_barang }}
                                </h2>

                                @if ($barang->status === 'Tersedia')
                                    <span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-1 rounded-full">
                                        Tersedia
                                    </span>
                                @elseif ($barang->status === 'Dipinjam')
                                    <span class="bg-amber-100 text-amber-800 text-xs px-2 py-1 rounded-full">
                                        Dipinjam
                                    </span>
                                @else
                                    <span class="bg-rose-100 text-rose-800 text-xs px-2 py-1 rounded-full">
                                        Maintenance
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm text-gray-500">
                                {{ $barang->kode_barang }}
                            </p>

                            <p class="text-sm text-gray-600 mt-2">
                                Kategori: {{ $barang->kategori->nama_kategori }}
                            </p>

                            <p class="text-sm font-medium mt-2">
                                Sisa stok: {{ $barang->stok }} unit
                            </p>

                            <div class="border-t mt-4 pt-4">
                                <form action="{{ route('peminjaman.store') }}"
                                    method="POST" data-loan-form>
                                    @csrf

                                    <input type="hidden" name="barang_id"
                                        value="{{ $barang->id }}">

                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-sm font-medium mb-1">
                                                Jumlah
                                            </label>
                                            <input type="number" name="jumlah"
                                                min="1" max="{{ $barang->stok }}"
                                                value="{{ old('barang_id') == $barang->id ? old('jumlah') : '' }}"
                                                required
                                                class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                                {{ $barang->stok < 1 ? 'disabled' : '' }}>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium mb-1">
                                                Tanggal Pinjam
                                            </label>
                                            <input type="date" name="tanggal_pinjam"
                                                min="{{ now()->toDateString() }}"
                                                value="{{ old('barang_id') == $barang->id ? old('tanggal_pinjam') : '' }}"
                                                required
                                                class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                                {{ $barang->stok < 1 ? 'disabled' : '' }}>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium mb-1">
                                                Rencana Tanggal Kembali
                                            </label>
                                            <input type="date" name="tanggal_kembali_rencana"
                                                min="{{ old('barang_id') == $barang->id ? old('tanggal_pinjam', now()->toDateString()) : now()->toDateString() }}"
                                                value="{{ old('barang_id') == $barang->id ? old('tanggal_kembali_rencana') : '' }}"
                                                required
                                                class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                                {{ $barang->stok < 1 ? 'disabled' : '' }}>
                                        </div>

                                        <button type="submit"
                                            class="w-full rounded-lg px-4 py-2 text-white
                                            {{ $barang->stok > 0 && $barang->status === 'Tersedia'
                                                ? 'bg-blue-600 hover:bg-blue-700'
                                                : 'bg-gray-400 cursor-not-allowed' }}"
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
</body>
</html>
