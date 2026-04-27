<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: views/auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard InvenTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand">InvenTrack</span>
    <a href="views/auth/login.php" class="btn btn-danger">Logout</a>
  </div>
</nav>

<div class="container mt-4">

    <h3>Dashboard</h3>
    <p>Selamat datang di sistem inventaris</p>

    <!-- CARD MENU -->
    <div class="row">

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Inventaris</h5>
                    <p>Kelola data barang</p>
                    <a href="controllers/InventarisController.php" class="btn btn-primary">Masuk</a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>