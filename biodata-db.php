<?php

include "koneksi-db.php";

$nim = $_POST['nim'];
$nama_lengkap = $_POST['nama_lengkap'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tanggal_lahir = $_POST['tanggal_lahir'];

mysqli_query($koneksi, "INSERT INTO biodata VALUES ('$nim', '$nama_lengkap', '$jenis_kelamin', '$tanggal_lahir')");

echo "<script>alert('Data Berhasil Ditambahkan!!');window.location.href='biodata.php';</script>";