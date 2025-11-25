<?php
include 'config.php';

// FIX DEFAULT TANGGAL
date_default_timezone_set('Asia/Jakarta');
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$filter = $_GET['filter'] ?? 'harian';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Absensi | 12 RPL 2</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #fde4ec;
      font-family: "Poppins", sans-serif;
      display: flex;
    }

    .sidebar {
      width: 250px;
      background-color: #ff66a3;
      color: white;
      height: 100vh;
      position: fixed;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 20px;
    }

    .content {
      margin-left: 260px;
      padding: 40px;
      width: 100%;
    }

    .card {
      background-color: white;
      border: none;
      border-radius: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 25px;
    }

    h3 {
      color: #d81b60;
      font-weight: bold;
      text-align: center;
    }

    th {
      background-color: #f8bbd0;
    }

    .btn-pink {
      background-color: #ec407a;
      color: white;
      border: none;
    }

    .btn-pink:hover {
      background-color: #d81b60;
    }

    @media print {
      .sidebar, .filter, .btn-print {
        display: none;
      }
      body {
        background: white;
      }
      .content {
        margin: 0;
      }
    }
  </style>
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="card">
      <h3>📊 Laporan Absensi Siswa</h3>

      <div class="filter text-center mb-4 mt-3">
        <form method="GET">

          <label class="me-2 fw-semibold">Tampilkan:</label>

          <!-- FILTER FIXED -->
          <select name="filter" class="form-select d-inline-block w-auto">
            <option value="harian"   <?= $filter=='harian'?'selected':'' ?>>Harian</option>
            <option value="mingguan" <?= $filter=='mingguan'?'selected':'' ?>>Mingguan</option>
            <option value="bulanan"  <?= $filter=='bulanan'?'selected':'' ?>>Bulanan</option>
            <option value="tahunan"  <?= $filter=='tahunan'?'selected':'' ?>>Tahunan</option>
          </select>

          <!-- TANGGAL FIXED -->
          <input type="date" name="tanggal" class="form-control d-inline-block w-auto" value="<?= $tanggal ?>">

          <button type="submit" class="btn btn-pink">Tampilkan</button>

        </form>
      </div>

      <?php
      // FILTER QUERY
      if ($filter == 'harian') {
          $query = "SELECT absensi.*, siswa.nama FROM absensi 
                    JOIN siswa ON absensi.siswa_id = siswa.id 
                    WHERE DATE(absensi.tanggal) = '$tanggal'";
          $judul = "Laporan Harian - " . date('d M Y', strtotime($tanggal));

      } elseif ($filter == 'mingguan') {
          $query = "SELECT absensi.*, siswa.nama FROM absensi 
                    JOIN siswa ON absensi.siswa_id = siswa.id 
                    WHERE YEARWEEK(absensi.tanggal, 1) = YEARWEEK('$tanggal', 1)";
          $judul = "Laporan Mingguan (" . date('d M Y', strtotime($tanggal)) . ")";

      } elseif ($filter == 'bulanan') {
          $query = "SELECT absensi.*, siswa.nama FROM absensi 
                    JOIN siswa ON absensi.siswa_id = siswa.id 
                    WHERE MONTH(absensi.tanggal) = MONTH('$tanggal')
                    AND YEAR(absensi.tanggal) = YEAR('$tanggal')";
          $judul = "Laporan Bulanan - " . date('F Y', strtotime($tanggal));

      } else {
          $query = "SELECT absensi.*, siswa.nama FROM absensi 
                    JOIN siswa ON absensi.siswa_id = siswa.id 
                    WHERE YEAR(absensi.tanggal) = YEAR('$tanggal')";
          $judul = "Laporan Tahunan - " . date('Y', strtotime($tanggal));
      }

      $result = mysqli_query($koneksi, $query);

      echo "<h5 class='text-center mb-3'>$judul</h5>";

      if (mysqli_num_rows($result) > 0) {
          echo "<table class='table table-bordered table-striped text-center'>
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama Siswa</th>
                      <th>Tanggal</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>";

          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$no}</td>
                      <td>{$row['nama']}</td>
                      <td>{$row['tanggal']}</td>
                      <td>{$row['status']}</td>
                    </tr>";
              $no++;
          }

          echo "</tbody></table>";

          echo "<div class='text-center mt-4 btn-print'>
                  <button onclick='window.print()' class='btn btn-pink'>🖨️ Cetak ke PDF</button>
                </div>";

      } else {
          echo "<p class='text-center'>Tidak ada data absensi untuk periode ini.</p>";
      }
      ?>

    </div>
  </div>

</body>
</html>
