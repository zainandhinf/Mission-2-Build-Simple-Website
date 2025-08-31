<?php

include "koneksi-db.php";

$nim = $_GET['nim'];

mysqli_query($koneksi, "DELETE FROM biodata WHERE nim = '$nim';");

echo "<script>alert('Data Berhasil Dihapus!!');window.location.href='list-mahasiswa.php';</script>";