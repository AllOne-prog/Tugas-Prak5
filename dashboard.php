<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h2>Dashboard</h2>
        <p style="float:right; margin-top:-30px;">Hi, <?= $_SESSION['username']; ?></p>
    </header>

    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <a href="dashboard.php">Dashboard</a>
            <a href="tabel-makanan.php">Makanan Khas</a>
            <a href="logout.php">Keluar</a>
        </aside>

        <!-- Main content -->
        <main class="content">
            <h3>Anda telah berhasil login</h3>
        </main>
    </div>

    <footer>
        <hr>
        <p>© 2025 Jusmaa</p>
    </footer>

</body>
</html>
