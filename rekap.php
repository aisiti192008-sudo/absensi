<?php
// rekap.php - versi fix tanggal otomatis hari ini
include 'config.php';

// Normalisasi koneksi
if (!isset($koneksi) && isset($conn)) $koneksi = $conn;

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Ambil filter
$filter  = $_GET['filter'] ?? 'hariini';

// 🔥 FIX: Default tanggal = hari ini
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// Bulanan
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

// Rentang
$bulan_awal    = $_GET['bulan_awal']    ?? 1;
$bulan_akhir   = $_GET['bulan_akhir']   ?? 12;
$tanggal_awal  = $_GET['tanggal_awal']  ?? 1;
$tanggal_akhir = $_GET['tanggal_akhir'] ?? 31;

// Pencarian nama
$keyword = trim($_GET['keyword'] ?? "");

// =============================
// KONDISI TANGGAL
// =============================
$joinDateCondition = "1=1";

if ($filter === 'hariini') {

    // 🔥 FIX: tanggal otomatis menggunakan variabel $tanggal yang sudah diperbaiki
    $safeDate = $koneksi->real_escape_string($tanggal);
    $joinDateCondition = "DATE(a.tanggal) = '$safeDate'";

} elseif ($filter === 'bulanan') {
    $safeBulan = (int)$bulan;
    $safeTahun = (int)$tahun;

    $joinDateCondition = "MONTH(a.tanggal) = $safeBulan AND YEAR(a.tanggal) = $safeTahun";

} elseif ($filter === 'rentang') {

    $start = sprintf("%04d-%02d-%02d", $tahun, $bulan_awal, $tanggal_awal);
    $end   = sprintf("%04d-%02d-%02d", $tahun, $bulan_akhir, $tanggal_akhir);

    $startEsc = $koneksi->real_escape_string($start);
    $endEsc   = $koneksi->real_escape_string($end);

    $joinDateCondition = "DATE(a.tanggal) BETWEEN '$startEsc' AND '$endEsc'";
}

// Filter nama
$filterNamaSql = "";
if ($keyword !== "") {
    $kw = $koneksi->real_escape_string($keyword);
    $filterNamaSql = " WHERE s.nama LIKE '%$kw%'";
}

// =============================
// QUERY REKAP
// =============================
$query = "
SELECT 
    s.id, 
    s.nama,
    COALESCE(SUM(CASE WHEN a.status='H' THEN 1 ELSE 0 END), 0) AS hadir,
    COALESCE(SUM(CASE WHEN a.status='S' THEN 1 ELSE 0 END), 0) AS sakit,
    COALESCE(SUM(CASE WHEN a.status='I' THEN 1 ELSE 0 END), 0) AS izin,
    COALESCE(SUM(CASE WHEN a.status='A' THEN 1 ELSE 0 END), 0) AS alfa
FROM siswa s
LEFT JOIN absensi a
    ON a.siswa_id = s.id
    AND ($joinDateCondition)
$filterNamaSql
GROUP BY s.id, s.nama
ORDER BY s.nama ASC
";

$result = $koneksi->query($query);

// Nama bulan (ui)
function nama_bulan($n) {
    $arr = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    return $arr[$n] ?? "";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Rekap Absensi</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background:#ffe6f0; margin:0; padding:0; }
.main-content { padding:30px; margin-left:250px; }
h2 { text-align:center; color:#d63384; margin-bottom:20px; }
form { text-align:center; margin: 0 auto 20px; background:#fff0f6; padding:14px; border-radius:10px; width:75%; box-shadow:0 2px 6px rgba(0,0,0,0.06); }
table { width:90%; margin: 10px auto 40px; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.08); }
th, td { padding:10px; border:1px solid #f0a3c0; text-align:center; }
th { background:#e469a6; color:#fff; }
tr:nth-child(even) { background:#fff5f8; }
.btn { padding:8px 12px; border-radius:8px; border:1px solid #ff66b2; background:#ff66b2; color:#fff; cursor:pointer; }
.edit { background:#ff66b2; color:#fff; padding:6px 10px; border-radius:6px; border:none; cursor:pointer; text-decoration:none; }
.input-inline { padding:6px 8px; border-radius:6px; border:1px solid #ffb6d9; }
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <h2>Rekap Absensi Siswa</h2>

    <form method="GET">
        <label><input type="radio" name="filter" value="hariini" <?= $filter=='hariini'?'checked':''; ?>> Hari Ini</label>
        <label><input type="radio" name="filter" value="bulanan" <?= $filter=='bulanan'?'checked':''; ?>> Bulanan</label>
        <label><input type="radio" name="filter" value="rentang" <?= $filter=='rentang'?'checked':''; ?>> Rentang</label>
        <label><input type="radio" name="filter" value="semua" <?= $filter=='semua'?'checked':''; ?>> Semua</label>
        <br><br>

        <!-- HARI INI -->
        <?php if ($filter == 'hariini'): ?>
        <label>Pilih Tanggal:
            <input class="input-inline" type="date" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>">
        </label>

        <!-- BULANAN -->
        <?php elseif ($filter == 'bulanan'): ?>
        <label>Bulan:
            <select class="input-inline" name="bulan">
                <?php for ($i=1;$i<=12;$i++): ?>
                    <option value="<?= $i ?>" <?= $bulan==$i?'selected':''; ?>><?= nama_bulan($i) ?></option>
                <?php endfor; ?>
            </select>
        </label>
        <label>Tahun:
            <input class="input-inline" type="number" name="tahun" value="<?= $tahun ?>">
        </label>

        <!-- RENTANG -->
        <?php elseif ($filter == 'rentang'): ?>
        <label>Dari:
            <select class="input-inline" name="bulan_awal">
                <?php for ($i=1;$i<=12;$i++): ?>
                    <option value="<?= $i ?>" <?= $bulan_awal==$i?'selected':''; ?>><?= nama_bulan($i) ?></option>
                <?php endfor; ?>
            </select>
        </label>
        <label>Tgl:
            <input class="input-inline" type="number" name="tanggal_awal" value="<?= $tanggal_awal ?>">
        </label>
        <br><br>
        <label>Sampai:
            <select class="input-inline" name="bulan_akhir">
                <?php for ($i=1;$i<=12;$i++): ?>
                    <option value="<?= $i ?>" <?= $bulan_akhir==$i?'selected':''; ?>><?= nama_bulan($i) ?></option>
                <?php endfor; ?>
            </select>
        </label>
        <label>Tgl:
            <input class="input-inline" type="number" name="tanggal_akhir" value="<?= $tanggal_akhir ?>">
        </label>
        <?php endif; ?>

        <br><br>

        <!-- CARI NAMA -->
        <label>
            Cari Nama:
            <input class="input-inline" type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="ketik nama...">
        </label>

        <br><br>
        <input type="submit" class="btn" value="Tampilkan">
    </form>

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Hadir</th>
                <th>Sakit</th>
                <th>Izin</th>
                <th>Alfa</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php
        if ($result->num_rows > 0) {
            $no = 1;
            while ($r = $result->fetch_assoc()) {
                echo "
                <tr>
                    <td>$no</td>
                    <td>".htmlspecialchars($r['nama'])."</td>
                    <td>{$r['hadir']}</td>
                    <td>{$r['sakit']}</td>
                    <td>{$r['izin']}</td>
                    <td>{$r['alfa']}</td>
                    <td><a class='edit' href='edit_absen.php?id={$r['id']}'><i class='fa fa-edit'></i> Edit</a></td>
                </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='7'>Tidak ada data absensi.</td></tr>";
        }
        ?>
        </tbody>
    </table>

</div>
</body>
</html>
