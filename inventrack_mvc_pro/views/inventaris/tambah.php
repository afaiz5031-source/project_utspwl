<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Tambah Barang</h2>

    <form method="POST" action="../../controllers/TambahController.php" enctype="multipart/form-data">

        <label>Nama Barang</label>
        <input type="text" name="nama" class="form-control mb-2" required>

        <label>Kategori</label>
        <input type="text" name="kategori" class="form-control mb-2" required>

        <label>Stok</label>
        <input type="number" name="stok" class="form-control mb-2" required>

        <label>Harga</label>
        <input type="number" name="harga" class="form-control mb-2" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control mb-2"></textarea>

        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control mb-3">

        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="../../controllers/InventarisController.php" class="btn btn-secondary">Kembali</a>

    </form>
</div>

</body>
</html>