<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO alumni (nama_lengkap, tahun_lulus, jurusan, pekerjaan_saat_ini, nomor_telepon, email, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param(
        $stmt,
        "sisssss",
        $_POST['nama_lengkap'],
        $_POST['tahun_lulus'],
        $_POST['jurusan'],
        $_POST['pekerjaan_saat_ini'],
        $_POST['nomor_telepon'],
        $_POST['email'],
        $_POST['alamat']
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil ditambahkan');window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>TAMBAH DATA ALUMNI</h2>

<form action="" method="POST">
    <label>Nama Lengkap</label>
    <input type="text" name="nama_lengkap" required><br><br>

    <label>Tahun Lulus</label>
    <input type="number" name="tahun_lulus" required><br><br>

    <label>Jurusan</label>
    <select name="jurusan" required>
        <option value="">-- Pilih Jurusan --</option>
        <option value="RPL">RPL</option>
        <option value="TKJ">TKJ</option>
        <option value="TJAT">TJAT</option>
        <option value="ANIMASI">ANIMASI</option>
    </select><br><br>

    <label>Pekerjaan Saat Ini</label>
    <input type="text" name="pekerjaan_saat_ini" required><br><br>

    <label>Nomor Telepon</label>
    <input type="text" name="nomor_telepon" required><br><br>

    <label>Email</label>
    <input type="email" name="email" required><br><br>

    <label>Alamat</label>
    <textarea name="alamat" required></textarea><br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="index.php" class="tombol">Kembali</a>
</form>
</body>
</html>