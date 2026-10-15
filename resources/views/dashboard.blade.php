<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
</head>

<body>

  <h1>Dashboard</h1>

  <p>Total Aset</p>
  <p>{{ $totalAset }}</p>

  <p>Unit tersedia</p>
  <p>{{ $unitTersedia }}</p>

  <p>Unit Dipinjam / Maintenance</p>
  <p>{{ $unitDipinjamMaintenance }}</p>

  <a href="{{ route('barang.index') }}">Lihat data barang</a>

</body>

</html>