<!-- sidebar.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f8e9f4;
        }
        .sidebar {
            width: 230px;
            height: 100vh;
            background-color: #ff69b4;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
        }
        .sidebar h3 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin: 12px 0;
            padding: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #ff4da6;
        }
        .sidebar i {
            margin-right: 10px;
        }
        .sidebar-greeting {
            background: rgba(255, 255, 255, 0.2);
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3><i class="fa-solid fa-graduation-cap"></i> 12 RPL 2</h3>

        <div class="sidebar-greeting">
            <i class="fa-solid fa-hand-peace"></i><br>
            <span>Ayo mulai mengabsen!</span>
        </div>

        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="rekap.php"><i class="fa-solid fa-clipboard-list"></i> Rekap Absensi</a>
        <a href="admin.php"><i class="fa-solid fa-users-gear"></i> Kelola Data</a>
         <a href="laporan.php"><i class="fa-solid fa-users-gear"></i> laporan</a>
        <a href="index.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</body>
</html>
