<?php

require_once 'session.php';
require_once 'config/koneksi.php';

// Cek apakah ada parameter id
if (!isset($_GET['id'])) {

    header("Location: dashboard.php");
    exit;

}

// Ambil ID user yang sedang login
$userId = $_SESSION['user_id'];

// Ambil ID backup
$id = (int) $_GET['id'];

// Ambil data backup milik user yang login
$query = mysqli_query($conn, "
    SELECT *
    FROM backup_file
    WHERE id = '$id'
    AND user_id = '$userId'
");

// Cek apakah data ditemukan
if (mysqli_num_rows($query) == 0) {

    die("Data backup tidak ditemukan atau bukan milik Anda.");

}

$data = mysqli_fetch_assoc($query);

// Lokasi file ZIP
$file = $data['lokasi_zip'];

// Cek apakah file benar-benar ada
if (!file_exists($file)) {

    die("File ZIP tidak ditemukan.");

}

// Download file
header('Content-Description: File Transfer');
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($file));
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Expires: 0');

readfile($file);
exit;

?>