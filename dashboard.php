<<?php
require_once 'session.php';
require_once 'config/koneksi.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

/* ==========================================
   USER LOGIN
========================================== */

$userId = $_SESSION['user_id'];

/* ==========================================
   STATISTIK DASHBOARD
========================================== */

// Total Backup
$result = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM backup_file
WHERE user_id='$userId'
");

$totalBackup = mysqli_fetch_assoc($result);


// Total Ukuran Asli
$result = mysqli_query($conn,"
SELECT SUM(ukuran_asli) AS total
FROM backup_file
WHERE user_id='$userId'
");

$totalAsli = mysqli_fetch_assoc($result);


// Total Ukuran ZIP
$result = mysqli_query($conn,"
SELECT SUM(ukuran_zip) AS total
FROM backup_file
WHERE user_id='$userId'
");

$totalZip = mysqli_fetch_assoc($result);


// Rata-rata Persentase
$result = mysqli_query($conn,"
SELECT AVG(persentase) AS total
FROM backup_file
WHERE user_id='$userId'
");

$totalPersen = mysqli_fetch_assoc($result);


// Total Ruang Dihemat
$totalHemat = ($totalAsli['total'] ?? 0) - ($totalZip['total'] ?? 0);

?>

<div class="main-content">
    <div class="page-title">

    <div class="dashboard-header">

        <h1>Dashboard</h1>

        <h3>
            Halo,
            <?= htmlspecialchars($_SESSION['nama']); ?> 👋
        </h3>

        <p>
            Selamat datang kembali di Aplikasi Backup File.
        </p>

    </div>

    <a href="upload.php" class="btn">
        + Backup File
    </a>

</div>

<div class="toolbar">

    <input
        type="text"
        id="searchInput"
        placeholder="Cari nama file..."
    >

</div>
<!-- ==========================================
     CARD DASHBOARD
========================================== -->

<div class="card-container">

    <!-- Total Backup -->
    <div class="card">

        <h3>Total Backup</h3>

        <h2>
            <?= $totalBackup['total'] ?? 0; ?>
        </h2>

        <small>Total file yang telah dibackup.</small>

    </div>

    <!-- Ukuran Asli -->
    <div class="card">

        <h3>Ukuran Asli</h3>

        <h2>
            <?= number_format(($totalAsli['total'] ?? 0) / 1024 / 1024, 2); ?>
            MB
        </h2>

        <small>Total ukuran file sebelum dikompresi.</small>

    </div>

    <!-- Ukuran ZIP -->
    <div class="card">

        <h3>Ukuran ZIP</h3>

        <h2>
            <?= number_format(($totalZip['total'] ?? 0) / 1024 / 1024, 2); ?>
            MB
        </h2>

        <small>Total ukuran file setelah backup ZIP.</small>

    </div>

    <!-- Penghematan -->
    <div class="card">

        <h3>Ruang Dihemat</h3>

        <h2>
            <?= number_format($totalHemat / 1024 / 1024, 2); ?>
            MB
        </h2>

        <small>

            <?= number_format(($totalPersen['total'] ?? 0), 2); ?> %
            rata-rata kompresi

        </small>

    </div>

</div>

<!-- TABEL DATA -->

<div class="table-card">

    <h2>Daftar Backup File</h2>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Nama File</th>
                <th>Tipe</th>
                <th>Ukuran Asli</th>
                <th>Ukuran ZIP</th>
                <th>Penghematan</th>
                <th>Tanggal</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

       <?php

        $no = 1;

        $userId = $_SESSION['user_id'];

        $query = mysqli_query($conn, "
            SELECT *
            FROM backup_file
            WHERE user_id = '$userId'
            ORDER BY id DESC
        ");

        if(mysqli_num_rows($query) > 0){

            while($row = mysqli_fetch_assoc($query)){

        ?>

            <tr>

                <td><?= $no++; ?></td>

                <td>
                    <a href="detail.php?id=<?= $row['id']; ?>" class="file-link">
                        <?= htmlspecialchars($row['nama_file']); ?>
                    </a>
                </td>

                <?php

                    $icon="📄";

                    switch($row['tipe_file']){

                        case 'jpg':

                        case 'jpeg':

                        case 'png':

                            $icon="🖼";

                            break;

                        case 'mp4':

                            $icon="🎬";

                            break;

                        case 'mp3':

                            $icon="🎵";

                            break;

                        case 'pdf':

                            $icon="📕";

                            break;

                        case 'doc':

                        case 'docx':

                            $icon="📘";

                            break;

                        case 'zip':

                            $icon="📦";

                            break;

                    }

                    ?>

                    <td>

                    <?= $icon ?>

                    <?= strtoupper($row['tipe_file']); ?>

                </td>

                <td>

                    <?php

                    $persen = $row['persentase'];

                    if($persen>=50){

                        echo "<span class='badge-green'>".number_format($persen,2)." %</span>";

                    }elseif($persen>=10){

                        echo "<span class='badge-yellow'>".number_format($persen,2)." %</span>";

                    }else{

                        echo "<span class='badge-red'>".number_format($persen,2)." %</span>";

                    }

                    ?>

                </td>

                <td><?= number_format($row['ukuran_zip']/1024/1024,2); ?> MB</td>

                <td><?= number_format($row['persentase'],2); ?> %</td>

                <td><?= $row['tanggal']; ?></td>

                <td>

                    <a href="download.php?id=<?= $row['id']; ?>" class="btn-download">
                        Download
                    </a>

                    <a href="hapus.php?id=<?= $row['id']; ?>"
                       class="btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus backup ini?');">

                        Hapus

                    </a>

                </td>

            </tr>

        <?php

            }

        }else{

        ?>

            <tr>

                <td colspan="8">

                    Belum ada data backup.

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>
</div>
</div>
<?php
require_once 'includes/footer.php';
?>