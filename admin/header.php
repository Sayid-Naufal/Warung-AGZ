
<?php
require_once 'auth.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin AGZ</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>AGZ Admin</h2>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="kategori.php">Kategori</a>
            <a href="menu.php">Menu Makanan</a>
            <a href="pesanan.php">Pesanan</a>
            <a href="pelanggan.php">Pelanggan</a>
            <a href="laporan.php">Laporan</a>

            <a class="logout" href="logout.php">Logout</a>
        </nav>

    </aside>

    <!-- Konten utama -->
    <main class="main">

        <header class="top">

            <div>
                <h1>Warung Makan AGZ</h1>

                <p>
                    Selamat datang,
                    <?= htmlspecialchars($_SESSION['nama_admin']) ?>!
                </p>
            </div>

            <a class="btn" href="../index.php" target="_blank">
                Lihat Website
            </a>

        </header>
