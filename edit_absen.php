<?php
include 'config.php';

// Ambil ID siswa
$id = $_GET['id'] ?? 0;

// Tanggal hari ini
date_default_timezone_set('Asia/Jakarta');
$today = date('Y-m-d');

// Cek apakah ada absensi hari ini
$query = "
    SELECT a.id AS absen_id, a.tanggal, a.status, s.nama
    FROM absensi a
    JOIN siswa s ON s.id = a.siswa_id
    WHERE s.id = $id AND a.tanggal = '$today'
";
$result = $koneksi->query($query);
$data = $result->fetch_assoc();

// PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $absen_id = $_POST['absen_id'];
    $status   = $_POST['status'];

    $update = "UPDATE absensi SET status = '$status' WHERE id = '$absen_id'";
    $koneksi->query($update);

    header("Location: rekap.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Absensi Hari Ini</title>
<style>
body { font-family: 'Poppins', sans-serif; background-color: #fff0f5; }
h2 { text-align: center; color: #d63384; }
.box {
    background:white;
    width:50%;
    margin:40px auto;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    text-align:center;
}
select, button {
    padding:10px 12px;
    border-radius:6px;
    border:1px solid #ccc;
}
button {
    background:#ff66b2;
    color:white;
    border:none;
    cursor:pointer;
    font-weight:bold;
}
button:hover { background:#d63384; }
.back-btn {
    display:block;
    width:180px;
    margin:25px auto;
    padding:10px;
    background:#ff69b4;
    color:white;
    font-weight:bold;
    text-decoration:none;
    border-radius:8px;
}
.back-btn:hover { background:#d63384; }
</style>
</head>
<body>

<h2>Edit Status Absensi Hari Ini</h2>

<div class="box">

<?php if ($data) { ?>

    <h3><?= $data['nama']; ?></h3>
    <p><b>Tanggal:</b> <?= $today; ?></p>

    <form method="POST">
        <label><b>Status Sekarang:</b> <?= $data['status']; ?></label><br><br>

        <select name="status">
            <option value="H" <?= $data['status']=='H'?'selected':'' ?>>Hadir</option>
            <option value="S" <?= $data['status']=='S'?'selected':'' ?>>Sakit</option>
            <option value="I" <?= $data['status']=='I'?'selected':'' ?>>Izin</option>
            <option value="A" <?= $data['status']=='A'?'selected':'' ?>>Alfa</option>
        </select>

        <br><br>

        <input type="hidden" name="absen_id" value="<?= $data['absen_id']; ?>">
        <button type="submit">Simpan</button>
    </form>

<?php } else { ?>

    <h3>⛔ Siswa ini belum memiliki absensi hari ini.</h3>
    <p>Data tanggal kemarin tidak dapat diubah.</p>

<?php } ?>

</div>

<a href="rekap.php" class="back-btn">⬅️ Kembali</a>

</body>
</html>
