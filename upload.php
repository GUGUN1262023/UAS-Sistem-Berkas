<?php
require_once 'session.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="main-content">

    <!-- ==========================================
         HEADER HALAMAN
    ========================================== -->

    <div class="page-title">

        <div class="upload-title">

            <h1>Backup File</h1>

            <p>
                Upload file yang ingin dibackup kemudian sistem akan
                membuat salinan dalam format ZIP secara otomatis.
            </p>

        </div>

        <a href="dashboard.php" class="btn">
            ← Dashboard
        </a>

    </div>

    <!-- ==========================================
         FORM UPLOAD
    ========================================== -->

    <div class="upload-container">

        <div class="form-card">

            <form action="proses_upload.php"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="form-group">

                    <label>Pilih File</label>

                    <input
                        type="file"
                        name="file"
                        required
                    >

                </div>

                <div class="button-group">

                    <button
                        type="submit"
                        class="btn">

                        📦 Backup Sekarang

                    </button>

                    <a
                        href="dashboard.php"
                        class="btn-batal">

                        Batal

                    </a>

                </div>

            </form>

        </div>

        <!-- ==========================================
             INFORMASI
        ========================================== -->

        <div class="info-box">

            <h4>📌 Informasi Backup</h4>

            <p>

                Setelah file dipilih, sistem akan melakukan proses berikut:

            </p>

            <ul>

                <li>✔ Mengupload file ke folder <b>uploads</b>.</li>

                <li>✔ Membuat file cadangan dalam format <b>ZIP</b>.</li>

                <li>✔ Menyimpan file ZIP ke folder <b>backup</b>.</li>

                <li>✔ Menghitung ukuran file sebelum dan sesudah kompresi.</li>

                <li>✔ Menyimpan seluruh informasi backup ke database.</li>

            </ul>

        </div>

    </div>

</div>

<?php
require_once 'includes/footer.php';
?>