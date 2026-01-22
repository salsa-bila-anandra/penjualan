<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Profile</h3>
    <hr>

    <table class="table table-bordered">
        <tr>
            <th>Nama</th>
            <td><?= $_SESSION['nama']; ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= $_SESSION['email']; ?></td>
        </tr>
        <tr>
            <th>Role</th>
            <td><?= $_SESSION['role']; ?></td>
        </tr>
    </table>

    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</div>
</body>
</html>
