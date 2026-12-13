<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Barang</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">
  <div class="max-w-3xl mx-auto px-4 py-8">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800">Edit Barang</h1>
      <p class="text-gray-500 mt-1">Perbarui data barang inventaris Lab RPL.</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
      <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data"
        class="space-y-5">
        @csrf
        @method('PUT')

        <div>
          <label class="block font-medium text-gray-700 mb-1">Kode Barang</label>
          <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          @error('kode_barang')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block font-medium text-gray-700 mb-1">Nama Barang</label>
          <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          @error('nama_barang')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block font-medium text-gray-700 mb-1">Spesifikasi</label>
          <textarea name="spesifikasi" rows="1"
            class="w-full resize-none overflow-hidden border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
          @error('spesifikasi')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block font-medium text-gray-700 mb-1">Foto Barang</label>

          @if ($barang->foto)
            <div class="mb-3">
              <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}"
                class="w-40 h-40 object-cover rounded-lg border border-gray-300">
              <p class="text-gray-500 text-sm mt-1">Foto saat ini</p>
            </div>
          @endif

          <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"
            class="w-full border border-gray-300 rounded-lg px-3 py-2">
          <p class="text-gray-500 text-sm mt-1">
            Pilih foto baru jika ingin mengganti foto. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
          </p>
          @error('foto')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block font-medium text-gray-700 mb-1">Kategori</label>
          <select name="kategori_id"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $kategori)
              <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama_kategori }}
              </option>
            @endforeach
          </select>
          @error('kategori_id')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block font-medium text-gray-700 mb-1">Stok</label>
          <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          @error('stok')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block font-medium text-gray-700 mb-1">Kondisi</label>
          <select name="kondisi"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">-- Pilih Kondisi --</option>
            <option value="Baik" {{ old('kondisi', $barang->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
            <option value="Rusak Ringan" {{ old('kondisi', $barang->kondisi) == 'Rusak Ringan' ? 'selected' : '' }}>
              Rusak Ringan
            </option>
            <option value="Rusak Berat" {{ old('kondisi', $barang->kondisi) == 'Rusak Berat' ? 'selected' : '' }}>
              Rusak Berat
            </option>
          </select>
          @error('kondisi')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block font-medium text-gray-700 mb-1">Status</label>
          <select name="status"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">-- Pilih Status --</option>
            <option value="Tersedia" {{ old('status', $barang->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia
            </option>
            <option value="Dipinjam" {{ old('status', $barang->status) == 'Dipinjam' ? 'selected' : '' }}>Dipinjam
            </option>
            <option value="Maintenance" {{ old('status', $barang->status) == 'Maintenance' ? 'selected' : '' }}>
              Maintenance
            </option>
          </select>
          @error('status')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
          <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
            Update Barang
          </button>
          <a href="{{ route('barang.index') }}"
            class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg text-center hover:bg-gray-300">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</body>

</html>