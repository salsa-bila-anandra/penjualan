<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

// SIMPAN DATA BARANG
if (isset($_POST['simpan'])) {
    $kode   = $_POST['kode_barang'];
    $nama   = $_POST['nama_barang'];
    $kat    = $_POST['kategori'];
    $harga  = $_POST['harga'];
    $stok   = $_POST['stok'];
    $satuan = $_POST['satuan'];

    mysqli_query($conn, "INSERT INTO barang 
        (kode_barang, nama_barang, kategori, harga, stok, satuan)
        VALUES
        ('$kode','$nama','$kat','$harga','$stok','$satuan')
    ");

    header("Location: data_barang.php");
    exit;
}

// AMBIL DATA BARANG
$barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY id_barang DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Data Barang</h3>
    <p class="text-muted">Tambah, edit, atau hapus barang</p>
    <hr>

    <!-- FORM TAMBAH BARANG -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Tambah Barang</div>
        <div class="card-body">
            <form method="POST">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Kategori</label>
                        <input type="text" name="kategori" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="pcs / box">
                    </div>
                </div>
                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

    <!-- TABEL DATA BARANG -->
    <div class="card">
        <div class="card-header bg-dark text-white">Daftar Barang</div>
        <div class="card-body">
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($barang) > 0) {
                        while ($b = mysqli_fetch_assoc($barang)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $b['kode_barang']; ?></td>
                        <td><?= $b['nama_barang']; ?></td>
                        <td><?= $b['kategori']; ?></td>
                        <td>Rp <?= number_format($b['harga']); ?></td>
                        <td><?= $b['stok']; ?></td>
                        <td><?= $b['satuan']; ?></td>
                        <td>
                            <a href="edit_barang.php?id=<?= $b['id_barang']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus_barang.php?id=<?= $b['id_barang']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus barang ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } } else { ?>
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
