<?php
include '../config/database.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'customer') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$name = $_SESSION['user']['name'];

/* ======================
   DATA STATISTIK USER
====================== */

// total transaksi
$stmt1 = $conn->prepare("SELECT COUNT(*) as total FROM transactions WHERE user_id=?");
$stmt1->bind_param("i", $user_id);
$stmt1->execute();
$totalTrans = $stmt1->get_result()->fetch_assoc()['total'];

// total pengeluaran
$stmt2 = $conn->prepare("SELECT SUM(total_price) as total_spent FROM transactions WHERE user_id=?");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$totalSpent = $stmt2->get_result()->fetch_assoc()['total_spent'];
if (!$totalSpent) $totalSpent = 0;

// jumlah item di cart
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard User</title>
    <link rel="stylesheet" href="../assets/css/user.css">
</head>

<body>

    <header>
        <div class="container nav">
            <h2>Dealer Mobil</h2>
            <div>
                <a href="catalog.php" class="btn btn-outline">Katalog</a>
                <a href="cart.php" class="btn btn-outline">Cart (<?= $cartCount ?>)</a>
                <a href="history.php" class="btn btn-outline">Riwayat</a>
                <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </header>

    <div class="container" style="margin-top:40px">

        <h2 class="fade">Selamat Datang, <?= $name ?> 👋</h2>
        <p class="fade">Kelola pembelian mobil Anda dengan mudah dan cepat.</p>

        <div class="grid" style="margin-top:30px">

            <div class="card fade">
                <h3>Total Transaksi</h3>
                <p style="font-size:28px;font-weight:bold"><?= $totalTrans ?></p>
            </div>

            <div class="card fade">
                <h3>Total Pengeluaran</h3>
                <p class="price" style="font-size:22px">
                    Rp <?= number_format($totalSpent, 0, ',', '.') ?>
                </p>
            </div>

            <div class="card fade">
                <h3>Keranjang Aktif</h3>
                <p style="font-size:28px;font-weight:bold"><?= $cartCount ?></p>
            </div>

        </div>

        <div style="margin-top:40px" class="fade">
            <a href="catalog.php" class="btn btn-primary">Beli Mobil Sekarang</a>
        </div>

    </div>

    <script src="../assets/js/user.js"></script>
</body>

</html>