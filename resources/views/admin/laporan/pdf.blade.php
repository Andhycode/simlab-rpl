<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<title>Laporan Peminjaman SIMLAB-RPL</title>

	<style>
		body {
			font-family: DejaVu Sans, sans-serif;
			font-size: 10px;
			color: #1f2937;
		}

		.header {
			text-align: center;
			border-bottom: 2px solid #1f2937;
			padding-bottom: 12px;
			margin-bottom: 18px;
		}

		.header h1 {
			margin: 0;
			font-size: 20px;
		}

		.header p {
			margin: 5px 0 0;
			color: #4b5563;
		}

		.period {
			text-align: center;
			font-size: 13px;
			font-weight: bold;
			margin-bottom: 18px;
		}

		.summary {
			width: 100%;
			margin-bottom: 18px;
		}

		.summary td {
			border: 1px solid #d1d5db;
			padding: 9px;
			text-align: center;
		}

		.summary strong {
			display: block;
			font-size: 16px;
			margin-top: 4px;
		}

		table.report {
			width: 100%;
			border-collapse: collapse;
		}

		.report th,
		.report td {
			border: 1px solid #d1d5db;
			padding: 7px;
			text-align: left;
		}

		.report th {
			background: #e5e7eb;
			font-weight: bold;
		}

		.report tr:nth-child(even) {
			background: #f9fafb;
		}

		.footer {
			margin-top: 25px;
			text-align: right;
			font-size: 9px;
			color: #6b7280;
		}

		.empty {
			text-align: center !important;
			padding: 20px !important;
		}
	</style>
</head>

<body>
	<div class="header">
		<h1>SIMLAB-RPL</h1>
		<p>Sistem Manajemen Inventaris Laboratorium RPL</p>
		<p>Laporan Rekapitulasi Peminjaman</p>
	</div>

	<div class="period">
		Periode {{ $namaBulan[(int) $bulan] ?? 'Tidak diketahui' }} {{ $tahun }}
	</div>

	<table class="summary">
		<tr>
			<td>Total Transaksi<strong>{{ $ringkasan['total'] }}</strong></td>
			<td>Pending<strong>{{ $ringkasan['pending'] }}</strong></td>
			<td>Disetujui<strong>{{ $ringkasan['disetujui'] }}</strong></td>
			<td>Ditolak<strong>{{ $ringkasan['ditolak'] }}</strong></td>
			<td>Dikembalikan<strong>{{ $ringkasan['dikembalikan'] }}</strong></td>
		</tr>
	</table>

	<table class="report">
		<thead>
			<tr>
				<th>No.</th>
				<th>Kode Transaksi</th>
				<th>Nama Siswa</th>
				<th>NIS/NIP</th>
				<th>Nama Barang</th>
				<th>Jumlah</th>
				<th>Tanggal Pinjam</th>
				<th>Rencana Kembali</th>
				<th>Aktual Kembali</th>
				<th>Status</th>
				<th>Catatan Laboran</th>
			</tr>
		</thead>

		<tbody>
			@forelse ($peminjamans as $peminjaman)
					<tr>
						<td>{{ $loop->iteration }}</td>
						<td>{{ $peminjaman->kode_transaksi }}</td>
						<td>{{ $peminjaman->user->name }}</td>
						<td>{{ $peminjaman->user->nis_nip }}</td>
						<td>{{ $peminjaman->barang->nama_barang }}</td>
						<td>{{ $peminjaman->jumlah }}</td>
						<td>{{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}</td>
						<td>{{ $peminjaman->tanggal_kembali_rencana->format('d-m-Y') }}</td>
						<td>
							{{ $peminjaman->tanggal_kembali_aktual
				? $peminjaman->tanggal_kembali_aktual->format('d-m-Y')
				: '-' }}
						</td>
						<td>{{ $peminjaman->status_transaksi }}</td>
						<td>{{ $peminjaman->catatan_laboran ?? '-' }}</td>
					</tr>
			@empty
				<tr>
					<td colspan="11" class="empty">
						Tidak ada transaksi pada periode ini.
					</td>
				</tr>
			@endforelse
		</tbody>
	</table>

	<div class="footer">
		Dicetak pada {{ now()->format('d-m-Y H:i') }}
	</div>
</body>

</html>