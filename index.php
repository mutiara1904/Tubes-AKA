<?php
include "koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY nilai ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>TUBES AKA – Binary Search</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #ffe6f0;
    }
    .card-header {
        background: #ff5fa2;
        color: white;
        font-weight: bold;
    }
    .btn-pink {
        background: #ff5fa2;
        color: white;
    }
    .btn-pink:hover {
        background: #ff3c8c;
        color: white;
    }
</style>
</head>

<body>

<div class="container mt-5">

<div class="text-center mb-4">
    <h2 class="fw-bold text-danger">Binary Search Nilai Mahasiswa</h2>
    <p class="text-muted">Analisis Kompleksitas Algoritma</p>
</div>

<div class="row">

<!-- INPUT NILAI -->
<div class="col-md-6 mb-4">
<div class="card shadow">
<div class="card-header">Input Nilai Mahasiswa</div>
<div class="card-body">
<form action="proses.php" method="post">
    <input type="number" name="nilai" class="form-control mb-3" placeholder="Masukkan nilai" required>
    <button type="submit" name="simpan" class="btn btn-pink w-100">
        Simpan Data
    </button>
</form>
</div>
</div>
</div>

<!-- INPUT n -->
<div class="col-md-6 mb-4">
<div class="card shadow">
<div class="card-header">Input Nilai n (Pisahkan dengan koma)</div>
<div class="card-body">
<form action="proses.php" method="post">
    <input type="text" name="n" class="form-control mb-3" placeholder="contoh: 10,20,30" required>
    <button type="submit" name="cari" class="btn btn-pink w-100">
        Proses Binary Search
    </button>
</form>
</div>
</div>
</div>

</div>

<!-- TABEL DATA -->
<div class="card shadow">
<div class="card-header">Data Nilai Mahasiswa</div>
<div class="card-body p-0">
<table class="table table-striped text-center mb-0">
<tr>
    <th>No</th>
    <th>Nilai</th>
    <th>Aksi</th>
</tr>
<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nilai'] ?></td>
    <td>
        <a href="hapus.php?id=<?= $row['id'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Hapus data?')">
            Hapus
        </a>
    </td>
</tr>
<?php } ?>
</table>
</div>
</div>

</div>

</body>
</html>
