<?php

include "koneksi-db.php";

$nim = $_GET['nim'];
$query = mysqli_query($koneksi, "SELECT * FROM biodata WHERE nim='$nim'");

$data = mysqli_fetch_assoc($query);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Biodata</title>
    <link rel="stylesheet" href="assets/biodata.css">
</head>

<body>
    <h1>Input Edit Biodata</h1>
    <form method="POSt" action="biodata-edit-db.php">
        <div>
            <label for="nim">NIM</label>
            <input type="text" name="nim" value="<?= $data['nim'] ?>" required>
        </div>
        <div>
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required>
        </div>
        <div>
            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select name="jenis_kelamin">
                <option value="L" <?= ($data['jenis_kelamin'] == 'L') ? 'selected' : '' ?>>Laki-Laki</option>
                <option value="P" <?= ($data['jenis_kelamin'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <div>
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>" required>
        </div>
        <button type="submit">Edit</button>
    </form>
    <a href="list-mahasiswa.php" class="link">Liat Data Mahasiswa</a>
</body>

</html>