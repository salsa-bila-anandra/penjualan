<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

include 'koneksi.php';
include 'layout/header.php';
include 'layout/sidebar.php';

$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<h3>Data Barang</h3>
<hr>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Satuan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($b = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $b['kode_barang'] ?></td>
            <td><?= $b['nama_barang'] ?></td>
            <td><?= $b['kategori'] ?></td>
            <td>Rp <?= number_format($b['harga']) ?></td>
            <td><?= $b['stok'] ?></td>
            <td><?= $b['satuan'] ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php include 'layout/footer.php'; ?>
