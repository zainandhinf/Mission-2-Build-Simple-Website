<?php

include "koneksi-db.php";

$nim = $_POST['nim'];
$nama_lengkap = $_POST['nama_lengkap'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tanggal_lahir = $_POST['tanggal_lahir'];

mysqli_query($koneksi, "UPDATE biodata SET nim = '$nim', nama_lengkap = '$nama_lengkap', jenis_kelamin = '$jenis_kelamin', tanggal_lahir = '$tanggal_lahir' WHERE nim = '$nim';");

echo "<script>alert('Data Berhasil Diubah!!');window.location.href='list-mahasiswa.php';</script>";