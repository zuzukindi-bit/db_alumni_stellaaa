<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "DELETE FROM Alumni WHERE Id_Alumni = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

echo "<script>alert('Data berhasil dihapus');window.location='index.php';</script>";
?>