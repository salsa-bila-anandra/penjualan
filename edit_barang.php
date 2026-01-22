<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: data_barang.php");
    exit;
}

// AMBIL DATA
$q = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'");
$data = mysqli_fetch_assoc($q);

// UPDATE DATA
if (isset($_POST['update'])) {
    $kode   = $_POST['kode_barang'];
    $nama   = $_POST['nama_barang'];
    $kat    = $_POST['kategori'];
    $harga  = $_POST['harga'];
    $stok   = $_POST['stok'];
    $satuan = $_POST['satuan'];

    mysqli_query($conn, "UPDATE barang SET 
        kode_barang='$kode',
        nama_barang='$nama',
        kategori='$kat',
        harga='$harga',
        stok='$stok',
        satuan='$satuan'
        WHERE id_barang='$id'
    ");

    header("Location: data_barang.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Edit Barang</h3>
    <hr>

    <form method="POST">
        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" value="<?= $data['kode_barang']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" value="<?= $data['kategori']; ?>" class="form-control">
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label>Harga</label>
                <input type="number" name="harga" value="<?= $data['harga']; ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Stok</label>
                <input type="number" name="stok" value="<?= $data['stok']; ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Satuan</label>
                <input type="text" name="satuan" value="<?= $data['satuan']; ?>" class="form-control">
            </div>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="data_barang.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
