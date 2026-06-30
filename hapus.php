<?php

require_once 'session.php';
require_once 'config/koneksi.php';

// Cek apakah parameter id tersedia
if (!isset($_GET['id'])) {

    header("Location: dashboard.php");
    exit;

}

// Ambil ID user yang sedang login
$userId = $_SESSION['user_id'];

// Ambil ID backup
$id = (int) $_GET['id'];

// Ambil data backup milik user
$query = mysqli_query($conn, "
    SELECT *
    FROM backup_file
    WHERE id = '$id'
    AND user_id = '$userId'
");

// Jika data tidak ditemukan
if (mysqli_num_rows($query) == 0) {

    die("Data backup tidak ditemukan atau bukan milik Anda.");

}

$data = mysqli_fetch_assoc($query);

// ================================
// Hapus File Asli
// ================================

if (!empty($data['lokasi_asli']) && file_exists($data['lokasi_asli'])) {

    unlink($data['lokasi_asli']);

}

// ================================
// Hapus File ZIP
// ================================

if (!empty($data['lokasi_zip']) && file_exists($data['lokasi_zip'])) {

    unlink($data['lokasi_zip']);

}

// ================================
// Hapus Data Database
// ================================

$hapus = mysqli_query($conn, "
    DELETE FROM backup_file
    WHERE id = '$id'
    AND user_id = '$userId'
");

// ================================
// Redirect
// ================================

if ($hapus) {

    header("Location: dashboard.php?hapus=success");
    exit;

} else {

    die("Gagal menghapus data : " . mysqli_error($conn));

}

?>