<?php
include '../config/koneksi.php';

class Inventaris {
    public function getAll(){
        global $conn;
        return mysqli_query($conn,"SELECT * FROM inventaris");
    }

    public function tambah($data){
        global $conn;
        $nama=$data['nama'];
        $kategori=$data['kategori'];
        $stok=$data['stok'];
        $harga=$data['harga'];
        $deskripsi=$data['deskripsi'];

        mysqli_query($conn,"INSERT INTO inventaris 
        (nama_barang,kategori,stok,harga,deskripsi)
        VALUES('$nama','$kategori','$stok','$harga','$deskripsi')");
    }

    public function hapus($id){
        global $conn;
        mysqli_query($conn,"DELETE FROM inventaris WHERE id=$id");
    }
}
?>