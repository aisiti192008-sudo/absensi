<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include 'config.php';
$result = $koneksi->query("SELECT * FROM siswa ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Siswa | 12 RPL 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fc;
            display: flex;
        }
        .sidebar {
            height: 100vh;
            background: #ff80b5;
            color: white;
            padding-top: 30px;
            width: 250px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
        }
        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-weight: 500;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #ff5c9b;
            border-radius: 8px;
        }
        .content {
            flex-grow: 1;
            padding: 30px;
        }
        .table th {
            background-color: #ff80b5;
            color: white;
        }
        .btn-add {
            background-color: #ff80b5;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
        }
        .btn-add:hover {
            background-color: #ff5c9b;
        }
        .btn-save {
            color: #28a745;
            border: none;
            background: none;
        }
        .btn-delete {
            color: #dc3545;
            text-decoration: none;
        }
        .btn-delete:hover {
            color: #b02a37;
        }
    </style>
</head>
<body>

 
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>


    <a href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
    <a href="rekap.php"><i class="bi bi-calendar-check"></i> Rekap Absensi</a>
    <a href="kelola.php"><i class="bi bi-people"></i> Kelola Data</a>
    <a href="laporan.php" class="active"><i class="bi bi-graph-up"></i> Laporan</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>


    <!-- Konten -->
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Kelola Data Siswa Kelas 12 RPL 2</h2>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <!-- Form Tambah Siswa -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">
                <i class="fa-solid fa-plus"></i> Tambah Siswa Baru
            </div>
            <div class="card-body">
                <form method="POST" action="tambah_siswa.php" class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Siswa" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn-add w-100">
                            <i class="fa fa-plus"></i> Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Data Siswa -->
        <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold">
                <i class="fa-solid fa-users"></i> Daftar Siswa
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <form method="POST" action="edit_siswa.php">
                                        <td>
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" class="form-control" required>
                                        </td>
                                        <td>
                                            <button type="submit" class="btn-save" title="Simpan">
                                                <i class="fa fa-save"></i>
                                            </button>
                                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-delete" title="Hapus" onclick="return confirm('Yakin hapus siswa ini?')">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </form>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="2">Belum ada data siswa.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <li><a href="laporan.php">Laporan</a></li>


</body>
</html>
