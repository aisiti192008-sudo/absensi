<?php
// edit_siswa.php
session_start();
include 'config.php';

if (!isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');

    if ($id <= 0 || $nama === '') {
        $_SESSION['msg'] = "Data tidak valid.";
        header('Location: dashboard.php');
        exit;
    }

    $stmt = $koneksi->prepare("UPDATE siswa SET nama = ? WHERE id = ?");
    $stmt->bind_param('si', $nama, $id);
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Data siswa berhasil diperbarui.";
    } else {
        $_SESSION['msg'] = "Gagal update: " . $koneksi->error;
    }
    $stmt->close();
}

header('Location: admin.php');
exit;
