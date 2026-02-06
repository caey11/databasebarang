<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE barang SET
        nama='$_POST[nama]',
        jumlah='$_POST[jumlah]',
        harga='$_POST[harga]',
        tanggal='$_POST[tanggal]'
        WHERE id='$id'
    ");

    header("location:index.php");
}
?>

<!doctype html>
<html>
<head>
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Edit Data</h2>

<form method="post">
    <input type="text" name="nama" value="<?= $d['nama']; ?>" class="form-control mb-2">
    <input type="number" name="jumlah" value="<?= $d['jumlah']; ?>" class="form-control mb-2">
    <input type="number" name="harga" value="<?= $d['harga']; ?>" class="form-control mb-2">
    <input type="date" name="tanggal" value="<?= $d['tanggal']; ?>" class="form-control mb-2">
    <button name="update" class="btn btn-success">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</body>
</html>
