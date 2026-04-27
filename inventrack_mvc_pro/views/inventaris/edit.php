<?php
include '../../config/koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM inventaris WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Edit Barang</h2>

<form method="POST" action="../../controllers/EditController.php" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $data['id'] ?>">

<label>Nama Barang</label>
<input type="text" name="nama" class="form-control mb-2" value="<?= $data['nama_barang'] ?>">

<label>Kategori</label>
<input type="text" name="kategori" class="form-control mb-2" value="<?= $data['kategori'] ?>">

<label>Stok</label>
<input type="number" name="stok" class="form-control mb-2" value="<?= $data['stok'] ?>">

<label>Harga</label>
<input type="number" name="harga" class="form-control mb-2" value="<?= $data['harga'] ?>">

<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control mb-2"><?= $data['deskripsi'] ?></textarea>

<label>Gambar</label>
<input type="file" name="gambar" class="form-control mb-3">

<button name="update" class="btn btn-warning">Update</button>
<a href="../../controllers/InventarisController.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>