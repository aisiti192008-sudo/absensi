<?php
session_start();
include 'config.php';

// Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Cegah SQL Injection
$username = mysqli_real_escape_string($koneksi, $username);
$password = mysqli_real_escape_string($koneksi, $password);

// Cek di tabel admin
$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

// Jika cocok
if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    
    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = "admin";

    header("Location: dashboard.php");
    exit;
} else {
    // Kalau salah → kirim ke index.php dengan ?error=1
    header("Location: index.php?error=1");
    exit;
}
?>
