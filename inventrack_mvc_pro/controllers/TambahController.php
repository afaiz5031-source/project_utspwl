<?php
include '../models/Inventaris.php';

$model = new Inventaris();

if(isset($_POST['submit'])){
    $model->tambah($_POST);
    header("Location: InventarisController.php");
}

include '../views/inventaris/tambah.php';
?>