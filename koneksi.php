<?php
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$database = "db_spmbgita";

$koneksi = mysqli_connect($host, $dbUser, $dbPass,$database);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
?>