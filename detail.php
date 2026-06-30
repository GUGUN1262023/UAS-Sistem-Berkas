<?php

require_once 'session.php';
require_once 'config/koneksi.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Cek apakah parameter id ada
if (!isset($_GET['id'])) {

    header("Location: dashboard.php");
    exit;

}

// Ambil ID user yang sedang login
$userId = $_SESSION['user_id'];

// Ambil ID backup
$id = (int) $_GET['id'];

// Ambil data backup milik user yang sedang login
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

// Hitung ruang yang dihemat
$hemat = $data['ukuran_asli'] - $data['ukuran_zip'];

?>
<div class="main-content">

    <!-- Header -->
    <div class="page-title">

        <div>

            <h1>📄 Detail Backup</h1>

            <p>Informasi lengkap file hasil backup dan kompresi.</p>

        </div>

        <a href="dashboard.php" class="btn">
            ← Dashboard
        </a>

    </div>

    <!-- Wrapper -->
    <div class="detail-wrapper">

        <!-- Preview -->
        <div class="preview-card">

            <h3>Preview File</h3>

            <br>

            <?php if (in_array($data['tipe_file'], ['jpg','jpeg','png','gif','webp'])) : ?>

                <img src="<?= htmlspecialchars($data['lokasi_asli']); ?>" alt="Preview File">

            <?php elseif ($data['tipe_file'] == "pdf") : ?>

                <div class="preview-icon">📕</div>
                <p>Dokumen PDF</p>

            <?php elseif (in_array($data['tipe_file'], ['doc','docx'])) : ?>

                <div class="preview-icon">📘</div>
                <p>Microsoft Word</p>

            <?php elseif (in_array($data['tipe_file'], ['xls','xlsx'])) : ?>

                <div class="preview-icon">📗</div>
                <p>Microsoft Excel</p>

            <?php elseif ($data['tipe_file'] == "mp4") : ?>

                <div class="preview-icon">🎬</div>
                <p>Video</p>

            <?php elseif ($data['tipe_file'] == "mp3") : ?>

                <div class="preview-icon">🎵</div>
                <p>Audio</p>

            <?php else : ?>

                <div class="preview-icon">📄</div>
                <p>Tidak ada preview.</p>

            <?php endif; ?>

        </div>

        <!-- Informasi -->
        <div class="info-card">

            <h2><?= htmlspecialchars($data['nama_file']); ?></h2>

            <br>

            <div class="info-item">
                <span class="info-title">Jenis File</span>
                <span class="info-value"><?= strtoupper($data['tipe_file']); ?></span>
            </div>

            <div class="info-item">
                <span class="info-title">Ukuran Asli</span>
                <span class="info-value"><?= number_format($data['ukuran_asli']/1024/1024,2); ?> MB</span>
            </div>

            <div class="info-item">
                <span class="info-title">Ukuran ZIP</span>
                <span class="info-value"><?= number_format($data['ukuran_zip']/1024/1024,2); ?> MB</span>
            </div>

            <div class="info-item">
                <span class="info-title">Ruang Dihemat</span>
                <span class="info-value"><?= number_format($hemat/1024/1024,2); ?> MB</span>
            </div>

            <div class="info-item">
                <span class="info-title">Persentase Kompresi</span>
                <span class="info-value"><?= number_format($data['persentase'],2); ?> %</span>
            </div>

            <?php

            $status = "Sudah Terkompresi";
            $class = "status-red";

            if($data['persentase'] >= 50){

                $status = "Sangat Efektif";
                $class = "status-green";

            }elseif($data['persentase'] >= 20){

                $status = "Cukup Efektif";
                $class = "status-yellow";

            }

            ?>

            <div class="info-item">
                <span class="info-title">Status Kompresi</span>
                <span class="status <?= $class; ?>">
                    <?= $status; ?>
                </span>
            </div>

            <div class="info-item">
                <span class="info-title">Lokasi File Asli</span>
                <span class="info-value"><?= htmlspecialchars($data['lokasi_asli']); ?></span>
            </div>

            <div class="info-item">
                <span class="info-title">Lokasi File ZIP</span>
                <span class="info-value"><?= htmlspecialchars($data['lokasi_zip']); ?></span>
            </div>

            <div class="info-item">
                <span class="info-title">Tanggal Backup</span>
                <span class="info-value">
                    <?= date('d F Y H:i', strtotime($data['tanggal'])); ?>
                </span>
            </div>

            <div class="action">

                <a href="download.php?id=<?= $data['id']; ?>" class="btn-download">
                    ⬇ Download ZIP
                </a>

                <a href="hapus.php?id=<?= $data['id']; ?>"
                   class="btn-hapus"
                   onclick="return confirm('Yakin ingin menghapus backup ini?')">
                    🗑 Hapus
                </a>

                <a href="dashboard.php" class="btn">
                    ← Dashboard
                </a>

            </div>

        </div>

    </div>

</div>
<?php
require_once 'includes/footer.php';
?>