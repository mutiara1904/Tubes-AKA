<?php
session_start();
$iteratif = $_SESSION['iteratif'] ?? [];
$rekursif = $_SESSION['rekursif'] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
<title>Grafik Running Time</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body style="background:#ffe6f0">

<h2 style="text-align:center;color:#ff3c8c">
Grafik Perbandingan Running Time
</h2>

<canvas id="myChart" width="400" height="200"></canvas>

<script>
const ctx = document.getElementById('myChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: [...Array(<?= count($iteratif) ?>).keys()],
        datasets: [
            {
                label: 'Iteratif',
                data: <?= json_encode($iteratif) ?>,
                borderColor: '#ff5fa2',
                fill: false
            },
            {
                label: 'Rekursif',
                data: <?= json_encode($rekursif) ?>,
                borderColor: '#c2185b',
                fill: false
            }
        ]
    }
});
</script>

<center>
<a href="index.php">Kembali</a>
</center>

</body>
</html>
