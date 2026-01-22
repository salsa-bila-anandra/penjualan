<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'] ?? null;
if ($id) {
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");
}

header("Location: data_barang.php");
exit;
