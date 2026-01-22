<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'kasir') {
    header("Location: dashboard.php");
    exit;
}

include 'koneksi.php';

// inisialisasi keranjang
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// tambah barang
if (isset($_POST['add'])) {
    $id = $_POST['id_barang'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}

// update qty
if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
}

// checkout & simpan ke database
if (isset($_POST['checkout']) && !empty($_SESSION['cart'])) {

    $tanggal = date('Y-m-d H:i:s');
    $kasir   = $_SESSION['nama'];
    $total   = 0;

    // hitung total
    foreach ($_SESSION['cart'] as $id => $qty) {
        $q = mysqli_query($conn, "SELECT harga FROM barang WHERE id_barang=$id");
        $b = mysqli_fetch_assoc($q);
        $total += $b['harga'] * $qty;
    }

    // simpan transaksi
    mysqli_query($conn, "INSERT INTO transaksi (tanggal, total, kasir)
                         VALUES ('$tanggal', '$total', '$kasir')");
    $id_transaksi = mysqli_insert_id($conn);

    // simpan detail + kurangi stok
    foreach ($_SESSION['cart'] as $id => $qty) {
        $q = mysqli_query($conn, "SELECT harga FROM barang WHERE id_barang=$id");
        $b = mysqli_fetch_assoc($q);

        $harga    = $b['harga'];
        $subtotal = $harga * $qty;

        mysqli_query($conn, "INSERT INTO transaksi_detail
            (id_transaksi, id_barang, harga, qty, subtotal)
            VALUES ($id_transaksi, $id, $harga, $qty, $subtotal)");

        mysqli_query($conn, "UPDATE barang SET stok = stok - $qty WHERE id_barang = $id");
    }

    $_SESSION['cart'] = [];
    $success = "Transaksi berhasil disimpan. No Nota: $id_transaksi";
}

// ambil barang
$barang = mysqli_query($conn, "SELECT * FROM barang");

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<h3>Transaksi Kasir</h3>
<hr>

<?php if (isset($success)) { ?>
<div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<div class="row">
    <!-- DAFTAR BARANG -->
    <div class="col-md-6">
        <h5>Daftar Barang</h5>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                <tr>
                    <td><?= $b['nama_barang'] ?></td>
                    <td>Rp <?= number_format($b['harga']) ?></td>
                    <td><?= $b['stok'] ?></td>
                    <td>
                        <?php if ($b['stok'] > 0) { ?>
                        <form method="POST">
                            <input type="hidden" name="id_barang" value="<?= $b['id_barang'] ?>">
                            <button name="add" class="btn btn-sm btn-primary">Tambah</button>
                        </form>
                        <?php } else { ?>
                        <span class="text-danger">Habis</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- KERANJANG -->
    <div class="col-md-6">
        <h5>Keranjang</h5>
        <form method="POST">
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    if (!empty($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $id => $qty) {
                            $q = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang=$id");
                            $b = mysqli_fetch_assoc($q);
                            $subtotal = $b['harga'] * $qty;
                            $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= $b['nama_barang'] ?></td>
                        <td>Rp <?= number_format($b['harga']) ?></td>
                        <td>
                            <input type="number" name="qty[<?= $id ?>]" value="<?= $qty ?>" class="form-control" min="0">
                        </td>
                        <td>Rp <?= number_format($subtotal) ?></td>
                    </tr>
                    <?php } } else { ?>
                    <tr>
                        <td colspan="4" class="text-center">Keranjang kosong</td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total</th>
                        <th>Rp <?= number_format($total) ?></th>
                    </tr>
                </tfoot>
            </table>

            <button name="update" class="btn btn-warning">Update</button>
            <button name="checkout" class="btn btn-success"
                onclick="return confirm('Simpan transaksi?')">Checkout</button>
        </form>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
