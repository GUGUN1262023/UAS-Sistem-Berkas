<?php

require_once 'config/koneksi.php';

$nama = trim($_POST['nama']);
$email = trim($_POST['email']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$konfirmasi = $_POST['konfirmasi'];

// Password tidak sama
if($password != $konfirmasi){

    die("Konfirmasi password tidak sesuai.");

}

// Username sudah ada
$cek = mysqli_query($conn,
"SELECT id FROM users WHERE username='$username'");

if(mysqli_num_rows($cek)>0){

    die("Username sudah digunakan.");

}

// Email sudah ada
$cekEmail = mysqli_query($conn,
"SELECT id FROM users WHERE email='$email'");

if(mysqli_num_rows($cekEmail)>0){

    die("Email sudah terdaftar.");

}

// Hash Password
$passwordHash = password_hash($password,PASSWORD_DEFAULT);

// Simpan
mysqli_query($conn,
"INSERT INTO users
(
nama,
email,
username,
password
)
VALUES
(
'$nama',
'$email',
'$username',
'$passwordHash'
)");

header("Location: login.php?register=success");
exit;