<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome (ICON) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: linear-gradient(120deg, #f0f2f5, #e3e6ec);
            min-height: 100vh;
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }
        .card-dashboard {
            border: none;
            border-radius: 15px;
            color: white;
            transition: 0.3s;
        }
        .card-dashboard:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .card-dashboard i {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .bg-barang {
            background: linear-gradient(135deg, #4e73df, #224abe);
        }
        .bg-transaksi {
            background: linear-gradient(135deg, #1cc88a, #13855c);
        }
        .bg-laporan {
            background: linear-gradient(135deg, #f6c23e, #dda20a);
        }
        .bg-profile {
            background: linear-gradient(135deg, #36b9cc, #258391);
        }
        .bg-logout {
            background: linear-gradient(135deg, #e74a3b, #be2617);
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand" href="#">💰 Sistem Penjualan</a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item me-3">
                <span class="nav-link text-white">
                    <?= $_SESSION['nama']; ?> | <?= strtoupper($_SESSION['role']); ?>
                </span>
            </li>
            <li class="nav-item">
                <a href="logout.php" class="nav-link text-danger"
                   onclick="return confirm('Yakin ingin logout?')">
                   <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">
    <h3 class="mb-1">Dashboard</h3>
    <p class="text-muted">Selamat datang kembali 👋</p>
    <hr>

    <div class="row g-4">

        <!-- DATA BARANG -->
        <div class="col-md-4 col-lg-3">
            <div class="card card-dashboard bg-barang text-center p-4">
                <i class="fa fa-box"></i>
                <h5>Data Barang</h5>
                <p class="small">Lihat daftar barang</p>
                <a href="data_barang.php" class="btn btn-light btn-sm">Buka</a>
            </div>
        </div>

        <!-- TRANSAKSI (KASIR) -->
        <?php if ($_SESSION['role'] == 'kasir') { ?>
        <div class="col-md-4 col-lg-3">
            <div class="card card-dashboard bg-transaksi text-center p-4">
                <i class="fa fa-cash-register"></i>
                <h5>Transaksi</h5>
                <p class="small">Proses penjualan</p>
                <a href="transaksi.php" class="btn btn-light btn-sm">Buka</a>
            </div>
        </div>
        <?php } ?>

        <!-- LAPORAN (ADMIN) -->
        <?php if ($_SESSION['role'] == 'admin') { ?>
        <div class="col-md-4 col-lg-3">
            <div class="card card-dashboard bg-laporan text-center p-4">
                <i class="fa fa-chart-line"></i>
                <h5>Laporan</h5>
                <p class="small">Data penjualan</p>
                <a href="laporan.php" class="btn btn-dark btn-sm">Buka</a>
            </div>
        </div>
        <?php } ?>

        <!-- PROFILE -->
        <div class="col-md-4 col-lg-3">
            <div class="card card-dashboard bg-profile text-center p-4">
                <i class="fa fa-user"></i>
                <h5>Profile</h5>
                <p class="small">Akun saya</p>
                <a href="profile.php" class="btn btn-light btn-sm">Buka</a>
            </div>
        </div>

        <!-- LOGOUT -->
        <div class="col-md-4 col-lg-3">
            <div class="card card-dashboard bg-logout text-center p-4">
                <i class="fa fa-power-off"></i>
                <h5>Logout</h5>
                <p class="small">Keluar sistem</p>
                <a href="logout.php" class="btn btn-light btn-sm"
                   onclick="return confirm('Yakin ingin logout?')">
                   Keluar
                </a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
