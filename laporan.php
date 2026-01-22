<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

include 'koneksi.php';
include 'layout/header.php';
include 'layout/sidebar.php';

// filter tanggal
$tgl_awal = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$query = "SELECT * FROM transaksi";

if ($tgl_awal && $tgl_akhir) {
    $query .= " WHERE DATE(tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$query .= " ORDER BY tanggal DESC";
$transaksi = mysqli_query($conn, $query);
?>

<h3>Laporan Penjualan</h3>
<hr>

<!-- FORM FILTER -->
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <label>Tanggal Awal</label>
        <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal; ?>">
    </div>
    <div class="col-md-4">
        <label>Tanggal Akhir</label>
        <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir; ?>">
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">Filter</button>
        <a href="laporan.php" class="btn btn-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No Nota</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Total</th>
            <th>Detail</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $grandTotal = 0;
        if (mysqli_num_rows($transaksi) > 0) {
        while ($t = mysqli_fetch_assoc($transaksi)) {
            $grandTotal += $t['total'];
        ?>
        <tr>
            <td><?= $t['id_transaksi']; ?></td>
            <td><?= date('d-m-Y H:i', strtotime($t['tanggal'])); ?></td>
            <td><?= $t['kasir']; ?></td>
            <td>Rp <?= number_format($t['total']); ?></td>
            <td>
                <button class="btn btn-sm btn-info" data-bs-toggle="collapse" data-bs-target="#detail<?= $t['id_transaksi']; ?>">
                    Lihat
                </button>
            </td>
        </tr>

        <!-- DETAIL -->
        <tr class="collapse" id="detail<?= $t['id_transaksi']; ?>">
            <td colspan="5">
                <table class="table table-sm table-bordered">
                    <thead class="table-secondary">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $detail = mysqli_query($conn,
                            "SELECT d.*, b.nama_barang 
                             FROM transaksi_detail d 
                             JOIN barang b ON d.id_barang = b.id_barang
                             WHERE d.id_transaksi = ".$t['id_transaksi']
                        );
                        while ($d = mysqli_fetch_assoc($detail)) {
                        ?>
                        <tr>
                            <td><?= $d['nama_barang']; ?></td>
                            <td>Rp <?= number_format($d['harga']); ?></td>
                            <td><?= $d['qty']; ?></td>
                            <td>Rp <?= number_format($d['subtotal']); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </td>
        </tr>

        <?php }} else { ?>
        <tr>
            <td colspan="5" class="text-center">Data tidak ditemukan</td>
        </tr>
        <?php } ?>
    </tbody>

    <tfoot>
        <tr class="table-success">
            <th colspan="3">TOTAL PENJUALAN</th>
            <th colspan="2">Rp <?= number_format($grandTotal); ?></th>
        </tr>
    </tfoot>
</table>

<?php include 'layout/footer.php'; ?>
