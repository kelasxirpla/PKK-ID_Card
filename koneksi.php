<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "idcard";

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi biar kalau error ketahuan
if (!$conn) {
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}
?>