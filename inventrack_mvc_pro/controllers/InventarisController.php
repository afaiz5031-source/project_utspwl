<?php
include '../config/koneksi.php';

// ======================
// PROSES HAPUS DATA
// ======================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // hapus data dari database
    mysqli_query($conn, "DELETE FROM inventaris WHERE id=$id");

    // redirect kembali ke halaman list
    header("Location: InventarisController.php");
    exit;
}

// ======================
// AMBIL DATA
// ======================
$data = mysqli_query($conn, "SELECT * FROM inventaris");

// ======================
// LOAD VIEW
// ======================
include '../views/inventaris/list.php';
?>