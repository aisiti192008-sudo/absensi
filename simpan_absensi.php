<?php
// ===== Bagian PHP untuk tanggal dan hari =====
$tanggal = date('Y-m-d');

$hariArray = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];

$bulanArray = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];

$hariInggris = date('l', strtotime($tanggal));
$hari = $hariArray[$hariInggris];

$tgl = date('d', strtotime($tanggal));
$bln = $bulanArray[date('m', strtotime($tanggal))];
$thn = date('Y', strtotime($tanggal));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Berhasil</title>
    <style>
        body {
            background-color: #ffe6f0;
            font-family: 'Poppins', sans-serif;
            text-align: center;
            padding-top: 100px;
            margin: 0;
        }
        .container {
            background-color: #fff0f6;
            padding: 40px;
            border-radius: 15px;
            width: 50%;
            margin: auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #222;
            font-size: 22px;
        }
        span {
            color: #d63384;
            font-weight: 600;
        }
        .button-container {
            margin-top: 25px;
        }
        .btn {
            padding: 10px 25px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            margin: 5px;
            display: inline-block;
            transition: 0.3s;
        }
        .btn.pink { background-color: #ff66b2; }
        .btn.pink:hover { background-color: #d63384; }
        .btn.green { background-color: #28a745; }
        .btn.green:hover { background-color: #218838; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Absensi Berhasil Disimpan untuk hari 
            <span><?= $hari ?></span>, 
            tanggal <span><?= $tgl ?></span> 
            bulan <span><?= $bln ?></span> 
            tahun <span><?= $thn ?></span>!
        </h2>

        <div class="button-container">
            <a href="absen.php" class="btn pink">Kembali ke Absensi</a>
            <a href="rekap.php" class="btn green">Lihat Rekap Absensi</a>
        </div>
    </div>

</body>
</html>
