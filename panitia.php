<?php
session_start();
require "../koneksi.php";

if (!isset($_SESSION['login']) || empty($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$username = mysqli_real_escape_string($koneksi, $_SESSION['username']);
$queryUser = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
$user = mysqli_fetch_assoc($queryUser);

if (!$user || strtolower($user['peran']) !== 'admin') {
    session_destroy();
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">SPMB Admin</a>
            <span class="navbar-text">Halaman Admin</span>
        </div>
    </nav>

    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="mb-3">Selamat datang, <?= htmlspecialchars($user['username']); ?>!</h2>
                <p class="text-muted">Anda login sebagai administrator sistem.</p>

                <div class="mt-4">
                    <h5>Panel Admin</h5>
                    <p>Kelola pengguna, verifikasi pendaftaran, dan pantau proses seleksi.</p>
                    <form method="POST">
                        <button type="submit" name="logout" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
