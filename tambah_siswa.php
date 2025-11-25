<?php
// tambah_siswa.php
session_start();
include 'config.php';

// cek login (optional)
if (!isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');

    if ($nama === '') {
        $_SESSION['msg'] = "Nama tidak boleh kosong.";
        header('Location: dashboard.php');
        exit;
    }

    // prepared statement agar aman
    $stmt = $koneksi->prepare("INSERT INTO siswa (nama) VALUES (?)");
    $stmt->bind_param('s', $nama);
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Siswa berhasil ditambahkan.";
    } else {
        $_SESSION['msg'] = "Gagal menambahkan siswa: " . $koneksi->error;
    }
    $stmt->close();
}

header('Location: admin.php');
exit;
