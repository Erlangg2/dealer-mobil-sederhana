<?php
include '../config/database.php';

if (!isset($_SESSION['user'])) {
    header("Location: /dealer_mobil/auth/login.php");
    exit();
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: /dealer_mobil/index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Dashboard Admin - Dealer</title>
    <link rel="stylesheet" href="../assets/css/dashboardAdmin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2 class="logo">SMDM Admin</h2>
            <nav>
                <a href="vehicles.php">Kelola Kendaraan</a>
                <a href="transactions.php">Transaksi</a>
                <a href="reports.php">Laporan</a>
                <a href="../auth/logout.php" class="logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <h1>Dashboard</h1>
                <p>Selamat Datang, <strong><?php echo $_SESSION['user']['name']; ?></strong> 👋</p>
            </header>

            <section class="cards">
                <div class="card">
                    <h3>Kelola Kendaraan</h3>
                    <p>Tambah, edit, dan kelola kendaraan.</p>
                    <a href="vehicles.php" class="btn-modern">
                        Lihat Detail
                        <span class="arrow">→</span>
                    </a>
                </div>

                <div class="card">
                    <h3>Transaksi</h3>
                    <p>Kelola data transaksi panjualan mobil.</p>
                    <a href="transactions.php" class="btn-modern">
                        Lihat Detail
                        <span class="arrow">→</span>
                    </a>
                </div>

                <div class="card">
                    <h3>Laporan</h3>
                    <p>Lihat laporan penjualan dan statistik.</p>
                    <a href="reports.php" class="btn-modern">
                        Lihat Detail
                        <span class="arrow">→</span>
                    </a>
                </div>
            </section>
        </main>

    </div>

</body>

</html>