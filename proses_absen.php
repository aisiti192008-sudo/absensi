<?php
include 'config.php';

// Pastikan data diterima
if (!isset($_POST['siswa_id'])) {
    die("Tidak ada data yang dikirim!");
}

$siswa_id_list = $_POST['siswa_id'];
$status_list   = $_POST['status'];
$ket_list      = $_POST['keterangan'];
$tanggal       = date("Y-m-d");

$total = count($siswa_id_list);

for ($i = 0; $i < $total; $i++) {

    $id_siswa = $siswa_id_list[$i];   // ID ASLI dari tabel siswa
    $status   = $status_list[$i];
    $ket      = $ket_list[$i];

    mysqli_query($koneksi, "
        INSERT INTO absensi (siswa_id, tanggal, status, keterangan)
        VALUES ('$id_siswa', '$tanggal', '$status', '$ket')
    ");
}

echo "<script>alert('Absensi untuk semua siswa berhasil disimpan!'); window.location='dashboard.php';</script>";
?>
