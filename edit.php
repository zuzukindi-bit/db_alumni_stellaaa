<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM alumni WHERE Id_Alumni = ?");
mysqli_stmt_bind_param($stmt, "i", $id); 
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $tahun = $_POST['Tahun_Lulus'];
    if ($tahun < 1980 || $tahun > date("Y")) {
        echo "<script>alert('Tahun lulus tidak valid');window.location='edit.php?id=$id';</script>";
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE alumni SET Nama_Lengkap=?, Tahun_Lulus=?, Jurusan=?, Pekerjaan_Saat_Ini=?, Nomor_Telepon=?, Email=?, Alamat=? WHERE Id_Alumni=?");
    mysqli_stmt_bind_param(
        $stmt,
        "sisssssi",
        $_POST['Nama_Lengkap'],
        $_POST['Tahun_Lulus'],
        $_POST['Jurusan'],
        $_POST['Pekerjaan_Saat_Ini'],
        $_POST['Nomor_Telepon'],
        $_POST['Email'],
        $_POST['Alamat'],
        $_POST['Id_Alumni']
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>EDIT DATA ALUMNI</h2>

<form method="POST">
    <input type="hidden" name="Id_Alumni" value="<?= $row['Id_Alumni']; ?>">

    <label>Nama Lengkap</label>
    <input type="text" name="Nama_Lengkap" value="<?= htmlspecialchars($row['Nama_Lengkap']); ?>" required><br><br>

    <label>Tahun Lulus</label>
    <input type="number" name="Tahun_Lulus" value="<?= $row['Tahun_Lulus']; ?>" min="1980" max="<?= date("Y"); ?>" required><br><br>

    <label>Jurusan</label>
    <input type="text" name="Jurusan" value="<?= htmlspecialchars($row['Jurusan']); ?>" required><br><br>

    <label>Pekerjaan Saat Ini</label>
    <input type="text" name="Pekerjaan_Saat_Ini" value="<?= htmlspecialchars($row['Pekerjaan_Saat_Ini']); ?>" required><br><br>

    <label>Nomor Telepon</label>
    <input type="text" name="Nomor_Telepon" value="<?= htmlspecialchars($row['Nomor_Telepon']); ?>" required><br><br>

    <label>Email</label>
    <input type="email" name="Email" value="<?= htmlspecialchars($row['Email']); ?>" required><br><br>

    <label>Alamat</label>
    <textarea name="Alamat" required><?= htmlspecialchars($row['Alamat']); ?></textarea><br><br>

    <button type="submit" name="update">Update</button>
    <a href="index.php" class="tombol">Kembali</a>
</form>
</body>
</html>