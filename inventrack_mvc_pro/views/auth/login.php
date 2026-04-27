<?php
session_start();
include '../../config/koneksi.php';

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        if ($password == $user['password']) {
            $_SESSION['login'] = true;
            header("Location: ../../dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login InvenTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Login InvenTrack</h2>

<?php if ($error) { ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<form method="POST">
    <label>Username</label>
    <input type="text" name="username" class="form-control mb-2" required>

    <label>Password</label>
    <input type="password" name="password" class="form-control mb-3" required>

    <button name="login" class="btn btn-primary">Login</button>
</form>

</body>
</html>