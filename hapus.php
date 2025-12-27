<?php
include "koneksi.php";
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM nilai_mahasiswa WHERE id='$id'");
header("Location: index.php");
?>
