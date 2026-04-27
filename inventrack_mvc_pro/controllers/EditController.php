<?php
include '../config/koneksi.php';

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if($gambar != ""){
        move_uploaded_file($tmp, "../assets/images/" . $gambar);

        mysqli_query($conn, "UPDATE inventaris SET 
            nama_barang='$nama',
            kategori='$kategori',
            stok='$stok',
            harga='$harga',
            deskripsi='$deskripsi',
            gambar='$gambar'
            WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE inventaris SET 
            nama_barang='$nama',
            kategori='$kategori',
            stok='$stok',
            harga='$harga',
            deskripsi='$deskripsi'
            WHERE id=$id");
    }

    header("Location: InventarisController.php");
}
?>