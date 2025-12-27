<?php
include "koneksi.php";

/* SIMPAN DATA */
if (isset($_POST['simpan'])) {
    $nilai = $_POST['nilai'];
    mysqli_query($conn, "INSERT INTO mahasiswa (nilai) VALUES ('$nilai')");
    header("Location: index.php");
    exit;
}

/* BINARY SEARCH ITERATIF */
function binaryIteratif($arr, $x) {
    $low = 0;
    $high = count($arr) - 1;
    while ($low <= $high) {
        $mid = floor(($low + $high) / 2);
        if ($arr[$mid] == $x) return $mid;
        if ($arr[$mid] < $x) $low = $mid + 1;
        else $high = $mid - 1;
    }
    return -1;
}

/* BINARY SEARCH REKURSIF */
function binaryRekursif($arr, $low, $high, $x) {
    if ($low > $high) return -1;
    $mid = floor(($low + $high) / 2);
    if ($arr[$mid] == $x) return $mid;
    if ($arr[$mid] > $x)
        return binaryRekursif($arr, $low, $mid - 1, $x);
    else
        return binaryRekursif($arr, $mid + 1, $high, $x);
}

/* PROSES BANYAK n */
if (isset($_POST['cari'])) {

    // Ambil data dari database
    $q = mysqli_query($conn, "SELECT nilai FROM mahasiswa ORDER BY nilai ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) {
        $data[] = $row['nilai'];
    }

    // Ambil banyak n
    $n_values = array_filter(
        array_map('trim', explode(',', $_POST['n'])),
        'is_numeric'
    );

    $iteratifTimes = [];
    $rekursifTimes = [];

    foreach ($n_values as $n) {
        $start1 = microtime(true);
        binaryIteratif($data, $n);
        $iteratifTimes[] = microtime(true) - $start1;

        $start2 = microtime(true);
        binaryRekursif($data, 0, count($data) - 1, $n);
        $rekursifTimes[] = microtime(true) - $start2;
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Analisis</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { background:#ffe6f0; }
.card-header { background:#ff5fa2; color:white; font-weight:bold; }
.table thead { background:#ff8fc4; color:white; }
</style>
</head>

<body>

<div class="container mt-5">

<h3 class="text-center text-danger fw-bold mb-4">
Hasil Running Time Binary Search
</h3>

<!-- TABEL HASIL -->
<div class="card shadow mb-4">
<div class="card-header">Tabel Running Time</div>
<div class="card-body p-0">
<table class="table table-bordered text-center mb-0">
<thead>
<tr>
    <th>Nilai n</th>
    <th>Iteratif (detik)</th>
    <th>Rekursif (detik)</th>
</tr>
</thead>
<tbody>
<?php for($i=0; $i<count($n_values); $i++){ ?>
<tr>
    <td><?= $n_values[$i] ?></td>
    <td><?= $iteratifTimes[$i] ?></td>
    <td><?= $rekursifTimes[$i] ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

<!-- GRAFIK -->
<div class="card shadow mb-4">
<div class="card-header">Grafik Perbandingan Running Time</div>
<div class="card-body">
<canvas id="chartTime"></canvas>
</div>
</div>

<div class="text-center">
<a href="index.php" class="btn btn-danger">Kembali</a>
</div>

</div>

<script>
new Chart(document.getElementById('chartTime'), {
    type: 'line',
    data: {
        labels: <?= json_encode($n_values) ?>,
        datasets: [
            {
                label: 'Iteratif',
                data: <?= json_encode($iteratifTimes) ?>,
                borderColor: '#ff5fa2',
                backgroundColor: '#ffb3d9',
                fill: false
            },
            {
                label: 'Rekursif',
                data: <?= json_encode($rekursifTimes) ?>,
                borderColor: '#c2185b',
                backgroundColor: '#f48fb1',
                fill: false
            }
        ]
    }
});
</script>

</body>
</html>
<?php } ?>
