<!DOCTYPE html>
<html>
<head>
    <title>Data Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Data Inventaris</h2>

    <!-- Tombol Tambah -->
    <a href="/inventrack_mvc_pro/views/inventaris/tambah.php" class="btn btn-primary mb-3">
        + Tambah Barang
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php 
        $no = 1;
        while($d = mysqli_fetch_assoc($data)){ 
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama_barang'] ?></td>
                <td><?= $d['kategori'] ?></td>
                <td><?= $d['stok'] ?></td>
                <td>Rp <?= number_format($d['harga']) ?></td>

                <!-- GAMBAR -->
                <td>
                    <?php if(!empty($d['gambar'])) { ?>
                        <img src="/inventrack_mvc_pro/assets/images/<?= $d['gambar'] ?>" width="80">
                    <?php } else { ?>
                        <span class="text-muted">Tidak ada</span>
                    <?php } ?>
                </td>

                <!-- AKSI -->
                <td>
                    <!-- EDIT -->
                    <a href="/inventrack_mvc_pro/views/inventaris/edit.php?id=<?= $d['id'] ?>" 
                       class="btn btn-warning btn-sm">Edit</a>

                    <!-- HAPUS -->
                    <a href="/inventrack_mvc_pro/controllers/InventarisController.php?hapus=<?= $d['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin mau hapus data ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- Kembali -->
    <a href="/inventrack_mvc_pro/dashboard.php" class="btn btn-secondary">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>