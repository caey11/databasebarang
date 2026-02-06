<?php
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM barang");
?>

<!doctype html>
<html>
<head>
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Data Barang</h2>
    <a href="tambah.php" class="btn btn-primary mb-3">Tambah Data</a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['jumlah']; ?></td>
            <td><?= $d['harga']; ?></td>
            <td><?= $d['tanggal']; ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                <a href="hapus.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
