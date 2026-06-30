<?php
session_start();
require_once 'config/koneksi.php';

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit;
}

// Ambil data
$username = trim($_POST['username']);
$password = $_POST['password'];

// Cari user
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' LIMIT 1");

// Jika username ditemukan
if (mysqli_num_rows($query) == 1) {

    $user = mysqli_fetch_assoc($query);

    // Cek password
    if (password_verify($password, $user['password'])) {

        // Simpan session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];

        header("Location: dashboard.php");
        exit;

    } else {

        header("Location: login.php?error=1");
        exit;

    }

} else {

    header("Location: login.php?error=1");
    exit;

}
?>