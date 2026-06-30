<?php

// =====================================
// Konfigurasi Database
// =====================================

$host     = "localhost";
$username = "root";
$password = "";
$database = "backup_db";

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}

// Mengatur zona waktu
date_default_timezone_set('Asia/Jakarta');

?>