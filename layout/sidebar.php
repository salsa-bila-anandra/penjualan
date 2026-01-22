<?php
// sidebar.php
?>
<div class="d-flex">
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="text-center">KASIR APP</h4>
        <p class="text-center small">
            <?= $_SESSION['nama']; ?><br>
            <span class="badge bg-secondary"><?= $_SESSION['role']; ?></span>
        </p>
        <hr>

        <ul class="nav flex-column gap-1">

            <!-- MENU UMUM -->
            <li>
                <a href="dashboard.php" class="nav-link text-white">Dashboard</a>
            </li>

            <!-- MENU ADMIN -->
            <?php if ($_SESSION['role'] == 'admin') { ?>
                <li>
                    <a href="listproducts.php" class="nav-link text-white">Data Barang</a>
                </li>
                <li>
                    <a href="laporan.php" class="nav-link text-white">Laporan</a>
                </li>
            <?php } ?>

            <!-- MENU KASIR -->
            <?php if ($_SESSION['role'] == 'kasir') { ?>
                <li>
                    <a href="transaksi.php" class="nav-link text-white">Transaksi</a>
                </li>
            <?php } ?>

            <!-- MENU UMUM -->
            <li>
                <a href="profile.php" class="nav-link text-white">Profile</a>
            </li>

            <li>
                <a href="logout.php" class="nav-link text-danger">Logout</a>
            </li>

        </ul>
    </div>

    <div class="container-fluid p-4">
