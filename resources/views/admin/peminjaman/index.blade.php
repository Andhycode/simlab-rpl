<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kelola Peminjaman</title>
	@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">
	<div class="max-w-7xl mx-auto px-4 py-8">

		<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
			<div>
				<h1 class="text-2xl font-bold text-gray-800">Kelola Peminjaman</h1>
				<p class="text-gray-500 mt-1">Daftar pengajuan dan pengembalian barang laboratorium.</p>
			</div>

			<a href="{{ route('dashboard') }}"
				class="inline-block text-center bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg">
				Kembali ke Dashboard
			</a>
		</div>

		{{-- Flash Message --}}
		@if (session('success'))
			<div class="bg-emerald-100 text-emerald-800 border border-emerald-200 p-4 rounded-lg mb-5">
				{{ session('success') }}
			</div>
		@endif

		@if (session('error'))
			<div class="bg-rose-100 text-rose-800 border border-rose-200 p-4 rounded-lg mb-5">
				{{ session('error') }}
			</div>
		@endif

		{{-- Validation Errors --}}
		@if ($errors->any())
			<div class="bg-rose-100 text-rose-800 border border-rose-200 p-4 rounded-lg mb-5">
				<p class="font-semibold mb-2">Terjadi kesalahan:</p>
				<ul class="list-disc list-inside">
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		<div class="bg-white rounded-lg shadow-sm overflow-hidden">
			<div class="p-5 border-b border-gray-200">
				<h2 class="font-semibold text-gray-800">Daftar Transaksi Peminjaman</h2>
				<p class="text-sm text-gray-500 mt-1">
					Total {{ $peminjamans->total() }} transaksi.
				</p>
			</div>

			@if ($peminjamans->isEmpty())
				<div class="p-10 text-center">
					<h3 class="font-semibold text-gray-700">Belum Ada Transaksi</h3>
					<p class="text-sm text-gray-500 mt-2">
						Pengajuan peminjaman dari siswa akan muncul di sini.
					</p>
				</div>
			@else
				<div class="overflow-x-auto">
					<table class="w-full text-left text-sm">
						<thead class="bg-gray-200 text-gray-700">
							<tr>
								<th class="p-3">No.</th>
								<th class="p-3">Kode Transaksi</th>
								<th class="p-3">Siswa</th>
								<th class="p-3">Barang</th>
								<th class="p-3">Jumlah</th>
								<th class="p-3">Tanggal Pinjam</th>
								<th class="p-3">Rencana Kembali</th>
								<th class="p-3">Status</th>
								<th class="p-3">Catatan</th>
								<th class="p-3">Aksi</th>
							</tr>
						</thead>

						<tbody class="divide-y divide-gray-200">
							@foreach ($peminjamans as $index => $peminjaman)
								<tr class="hover:bg-gray-50 align-top">
									<td class="p-3">
										{{ $peminjamans->firstItem() + $index }}
									</td>

									<td class="p-3 font-medium whitespace-nowrap">
										{{ $peminjaman->kode_transaksi }}
									</td>

									<td class="p-3 whitespace-nowrap">
										<p class="font-medium text-gray-800">
											{{ $peminjaman->user->name ?? 'Siswa tidak ditemukan' }}
										</p>
										<p class="text-xs text-gray-500">
											{{ $peminjaman->user->nis_nip ?? '-' }}
										</p>
									</td>

									<td class="p-3 whitespace-nowrap">
										{{ $peminjaman->barang->nama_barang ?? 'Barang dihapus' }}
									</td>

									<td class="p-3 whitespace-nowrap">
										{{ $peminjaman->jumlah }} unit
									</td>

									<td class="p-3 whitespace-nowrap">
										{{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}
									</td>

									<td class="p-3 whitespace-nowrap">
										{{ $peminjaman->tanggal_kembali_rencana->format('d-m-Y') }}
									</td>

									{{-- Status Badge --}}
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

									<td class="p-3 min-w-40">
										{{ $peminjaman->catatan_laboran ?? '-' }}
									</td>

									{{-- Action --}}
									<td class="p-3 min-w-56">
										@if ($peminjaman->status_transaksi === 'Pending')
											<div class="flex flex-col gap-2">

												{{-- Approve --}}
												<form action="{{ route('admin.peminjaman.approve', $peminjaman->id) }}" method="POST">
													@csrf
													@method('PATCH')

													<button type="submit" onclick="return confirm('Yakin ingin menyetujui peminjaman ini?')"
														class="w-full bg-sky-600 hover:bg-sky-700 text-white px-3 py-2 rounded-lg text-xs font-medium">
														Setujui
													</button>
												</form>

												{{-- Reject --}}
												<form action="{{ route('admin.peminjaman.reject', $peminjaman->id) }}" method="POST">
													@csrf
													@method('PATCH')

													<textarea name="catatan_laboran" rows="2" required maxlength="1000"
														placeholder="Alasan penolakan..."
														class="w-full border border-gray-300 rounded-lg p-2 text-xs focus:ring-2 focus:ring-rose-500 focus:border-rose-500"></textarea>

													<button type="submit" onclick="return confirm('Yakin ingin menolak pengajuan ini?')"
														class="w-full mt-2 bg-rose-600 hover:bg-rose-700 text-white px-3 py-2 rounded-lg text-xs font-medium">
														Tolak Pengajuan
													</button>
												</form>
											</div>

										@elseif ($peminjaman->status_transaksi === 'Disetujui')
											<form action="{{ route('admin.peminjaman.return', $peminjaman->id) }}" method="POST" class="space-y-3"
												onsubmit="return confirm('Konfirmasi pengembalian barang ini?')">
												@csrf
												@method('PATCH')

												<div>
													<label class="block text-sm font-medium text-gray-700 mb-1">
														Kondisi Barang
													</label>

													<select name="kondisi" required
														class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
														<option value="Baik">Baik</option>
														<option value="Rusak Ringan">Rusak Ringan</option>
														<option value="Rusak Berat">Rusak Berat</option>
													</select>
												</div>

												<div>
													<label class="block text-sm font-medium text-gray-700 mb-1">
														Catatan Laboran
													</label>

													<textarea name="catatan_laboran" rows="2" maxlength="1000"
														placeholder="Catatan kondisi barang (opsional)"
														class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
												</div>

												<button type="submit"
													class="w-full rounded-lg bg-emerald-600 px-3 py-2 text-sm font-medium text-white hover:bg-emerald-700">
													Konfirmasi Pengembalian
												</button>
											</form>

										@else
											<span class="text-gray-400 text-xs">
												Tidak ada aksi
											</span>
										@endif
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>

				<div class="p-5">
					{{ $peminjamans->links() }}
				</div>
			@endif
		</div>
	</div>
</body>

</html>