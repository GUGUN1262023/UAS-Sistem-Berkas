<?php

require_once 'session.php';
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
        die("Silakan pilih file yang akan diupload.");
    }

    // ID User Login
    $userId = $_SESSION['user_id'];

    // Folder
    $folderUpload = "uploads/";
    $folderBackup = "backup/";

    // Data File
    $namaAsli   = $_FILES['file']['name'];
    $tmpFile    = $_FILES['file']['tmp_name'];
    $ukuranAsli = $_FILES['file']['size'];

    // Ekstensi
    $tipeFile = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

    // Nama baru agar tidak bentrok
    $namaBaru = date("YmdHis") . "_" . preg_replace('/[^A-Za-z0-9_\.-]/', '_', $namaAsli);

    // Lokasi file asli
    $lokasiAsli = $folderUpload . $namaBaru;

    // Upload file
    if (!move_uploaded_file($tmpFile, $lokasiAsli)) {
        die("Upload file gagal.");
    }

    // ===============================
    // Membuat ZIP
    // ===============================

    $namaZip   = pathinfo($namaBaru, PATHINFO_FILENAME) . ".zip";
    $lokasiZip = $folderBackup . $namaZip;

    $zip = new ZipArchive();

    if ($zip->open($lokasiZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
        die("Gagal membuat file ZIP.");
    }

    $zip->addFile($lokasiAsli, $namaBaru);

    $zip->close();

    // ===============================
    // Hitung ukuran ZIP
    // ===============================

    $ukuranZip = filesize($lokasiZip);

    // ===============================
    // Hitung Persentase
    // ===============================

    if ($ukuranAsli > 0) {

        $persentase = (($ukuranAsli - $ukuranZip) / $ukuranAsli) * 100;

        if ($persentase < 0) {
            $persentase = 0;
        }

    } else {

        $persentase = 0;

    }

    // ===============================
    // Simpan Database
    // ===============================

    $query = mysqli_query($conn,"
        INSERT INTO backup_file
        (
            user_id,
            nama_file,
            tipe_file,
            ukuran_asli,
            ukuran_zip,
            persentase,
            lokasi_asli,
            lokasi_zip
        )
        VALUES
        (
            '$userId',
            '$namaBaru',
            '$tipeFile',
            '$ukuranAsli',
            '$ukuranZip',
            '$persentase',
            '$lokasiAsli',
            '$lokasiZip'
        )
    ");

    if($query){

        header("Location: dashboard.php?success=1");
        exit;

    }else{

        die("MySQL Error : ".mysqli_error($conn));

    }

}
?>