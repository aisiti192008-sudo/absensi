<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include 'config.php';

// =======================================
// FIX: Format Tanggal Indonesia
// =======================================
date_default_timezone_set('Asia/Jakarta');

$bulan_indonesia = [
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

$hari = date('d');
$bulan = $bulan_indonesia[date('m')];
$tahun = date('Y');

$date = "$hari $bulan $tahun";

// Ambil siswa
$q = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Absensi | Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #fdeef7;
            font-family: "Poppins", sans-serif;
        }

        .sidebar {
            height: 100vh;
            width: 240px;
            background-color: #ff69b4;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            padding-top: 20px;
        }

        .content {
            margin-left: 260px;
            padding: 30px;
        }

        .navbar {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
        }

        .btn-pink {
            background-color: #ff4da6;
            color: white;
            border-radius: 20px;
        }

        .btn-pink:hover {
            background-color: #e83e8c;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Content -->
    <div class="content">

        <nav class="navbar navbar-expand-lg mb-4 p-3">
            <div class="container-fluid">
                <h4 class="m-0"><i class="fa fa-edit"></i> Input Absensi - <?= $date ?></h4>
            </div>
        </nav>

        <div class="card p-4">

            <!-- FORM BESAR -->
            <form action="proses_absen.php" method="POST">

                <table class="table table-bordered align-middle">
                    <thead class="text-center">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama</th>
                            <th style="width: 180px;">Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($q)):
                        ?>
                        <tr>

                            <td class="text-center"><?= $no++ ?></td>

                            <td><?= htmlspecialchars($row['nama']); ?></td>

                            <input type="hidden" name="siswa_id[]" value="<?= $row['id'] ?>">

                            <td class="text-center">
                                <select name="status[]" class="form-select" required>
                                    <option value="H">Hadir</option>
                                    <option value="S">Sakit</option>
                                    <option value="I">Izin</option>
                                    <option value="A">Alfa</option>
                                </select>
                            </td>

                            <td>
                                <input type="text" name="keterangan[]" class="form-control" placeholder="Opsional">
                            </td>

                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <!-- Simpan -->
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-pink px-4">
                        <i class="fa fa-save"></i> Simpan Semua
                    </button>
                </div>

            </form>

        </div>
    </div>

</body>
</html>
