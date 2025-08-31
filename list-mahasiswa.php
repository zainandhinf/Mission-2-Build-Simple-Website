<?php

include "koneksi-db.php";

$datas = mysqli_query($koneksi, "SELECT * FROM biodata");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/list-mahasiswa.css">
</head>

<body>
    <a href="biodata.php" class="top-link">+ Tambah Data</a>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Action</th>
        </tr>
        <?php
        while ($data = mysqli_fetch_array($datas)) {
        ?>
        <tr>
            <td><?= $data['nim'] ?></td>
            <td><?= $data['nama_lengkap'] ?></td>
            <td><?= $data['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan' ?></td>
            <td><?= $data['tanggal_lahir'] ?></td>
            <td>
                <a href="biodata-edit.php?nim=<?= $data['nim'] ?>" class="edit">Edit</a>
                <a href="biodata-hapus-db.php?nim=<?= $data['nim'] ?>" class="hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>

</html>