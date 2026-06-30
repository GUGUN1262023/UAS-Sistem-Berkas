<div class="sidebar">

    <!-- Profil User -->
    <div class="profile-user">

        <div class="avatar">
            <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
        </div>

        <h3><?= htmlspecialchars($_SESSION['nama']); ?></h3>

        <small>@<?= htmlspecialchars($_SESSION['username']); ?></small>

    </div>

    <!-- Logo -->
    <div class="logo">
        📦 Backup File
    </div>

    <!-- Menu -->
    <ul>

        <li>
            <a href="dashboard.php">
                🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="upload.php">
                📤 Upload File
            </a>
        </li>

        <li>
            <a href="logout.php">
                🚪 Logout
            </a>
        </li>

    </ul>

</div>