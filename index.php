<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>DATA ALUMNI</h2>
<a class="tombol" href="create.php">Tambah Data</a>

<!-- FORM PENCARIAN DI ATAS -->
<form method="GET" style="margin: 20px 0;">
    <input type="text" name="cari" placeholder="Cari nama / jurusan / pekerjaan..." 
        value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
    <button type="submit">Cari</button>
    <?php if (isset($_GET['cari']) && $_GET['cari'] != ''): ?>
        <a href="index.php" style="
            display:inline-block;
            margin-left:10px;
            padding:6px 12px;
            background:#007BFF;
            color:#fff;
            text-decoration:none;
            border-radius:5px;">Reset</a>
    <?php endif; ?>
</form>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Id Alumni</th>
        <th>Nama Lengkap</th>
        <th>Tahun Lulus</th>
        <th>Jurusan</th>
        <th>Pekerjaan Saat Ini</th>
        <th>Nomor Telepon</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    <?php
    // LOGIKA PENCARIAN
    if (isset($_GET['cari']) && $_GET['cari'] != '') {
        $cari = $_GET['cari'];
        $data = mysqli_query($koneksi, "SELECT * FROM alumni 
            WHERE Nama_Lengkap LIKE '%$cari%' 
            OR Jurusan LIKE '%$cari%' 
            OR Pekerjaan_Saat_Ini LIKE '%$cari%' 
            OR Tahun_Lulus LIKE '%$cari%' 
            ORDER BY Id_Alumni DESC");
    } else {
        $data = mysqli_query($koneksi, "SELECT * FROM alumni ORDER BY Id_Alumni DESC");
    }

    while ($row = mysqli_fetch_assoc($data)) {
    ?>
    <tr>
        <td><?= $row['Id_Alumni']; ?></td>
        <td><?= htmlspecialchars($row['Nama_Lengkap']); ?></td>
        <td><?= $row['Tahun_Lulus']; ?></td>
        <td><?= htmlspecialchars($row['Jurusan']); ?></td>
        <td><?= htmlspecialchars($row['Pekerjaan_Saat_Ini']); ?></td>
        <td><?= htmlspecialchars($row['Nomor_Telepon']); ?></td>
        <td><?= htmlspecialchars($row['Email']); ?></td>
        <td><?= htmlspecialchars($row['Alamat']); ?></td>
        <td>
            <a href="edit.php?id=<?= $row['Id_Alumni']; ?>" class="edit">Edit</a> |
            <a href="hapus.php?id=<?= $row['Id_Alumni']; ?>" onclick="return confirm('Hapus data ini?')" class="hapus">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>