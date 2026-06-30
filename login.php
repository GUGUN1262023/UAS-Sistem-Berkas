<?php
session_start();

// Jika sudah login langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Backup File App</title>

    <link rel="stylesheet" href="assets/css/auth.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h2>Backup File App</h2>

        <p>Silakan Login</p>

        <?php
        if(isset($_GET['register'])){
            echo "<div class='success'>Pendaftaran berhasil. Silakan login.</div>";
        }

        if(isset($_GET['error'])){
            echo "<div class='error'>Username atau Password salah.</div>";
        }
        ?>

        <form action="proses_login.php" method="POST">

            <input
                type="text"
                name="username"
                placeholder="Username"
                required>

            <input
                type="password"
                name="password"
                placeholder="Password"
                required>

            <button type="submit">

                Login

            </button>

        </form>

        <p>

            Belum punya akun?

            <a href="register.php">

                Daftar

            </a>

        </p>

    </div>

</div>

</body>
</html>