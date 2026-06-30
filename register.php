<?php
require_once 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Akun</title>

<link rel="stylesheet" href="assets/css/auth.css">

</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h2>Backup File App</h2>

        <p>Buat akun baru</p>

        <form action="proses_register.php" method="POST">

            <input
                type="text"
                name="nama"
                placeholder="Nama Lengkap"
                required>

            <input
                type="email"
                name="email"
                placeholder="Email"
                required>

            <input
                type="text"
                name="username"
                placeholder="Username"
                required>

            <input
                type="password"
                name="password"
                placeholder="Password"
                required>

            <input
                type="password"
                name="konfirmasi"
                placeholder="Konfirmasi Password"
                required>

            <button type="submit">

                Daftar

            </button>

        </form>

        <p>

            Sudah punya akun?

            <a href="login.php">

                Login

            </a>

        </p>

    </div>

</div>

</body>

</html>