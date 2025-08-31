<?php

$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa");

if (!$koneksi){
    echo "Koneksi Database Gagal:" . mysqli_connect_error();
}