<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "absensi1";

// Buat koneksi dengan nama variabel $koneksi
$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
?>
