<?php
include '../config/database.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: /dealer_mobil/auth/login.php");
    exit();
}

/* =========================
   FILTER TANGGAL (LEBIH AMAN)
========================= */
$where = "";
$params = [];
$types = "";

if (!empty($_GET['from']) && !empty($_GET['to'])) {
    $from = $_GET['from'] . " 00:00:00";
    $to   = $_GET['to'] . " 23:59:59";

    $where = "WHERE transactions.transaction_date BETWEEN ? AND ?";
    $params[] = $from;
    $params[] = $to;
    $types .= "ss";
}

/* =========================
   QUERY DATA
========================= */
$sql = "
SELECT 
    transactions.id,
    users.name AS customer_name,
    vehicles.type AS vehicle_type,
    vehicles.year AS vehicle_year,
    transactions.quantity,
    transactions.total_price,
    transactions.transaction_date
FROM transactions
JOIN users ON transactions.user_id = users.id
JOIN vehicles ON transactions.vehicle_id = vehicles.id
$where
ORDER BY transactions.transaction_date DESC
";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

/* =========================
   STATISTIK
========================= */
$statsSql = "
SELECT 
    COUNT(*) AS total_transaksi,
    COALESCE(SUM(quantity),0) AS total_unit,
    COALESCE(SUM(total_price),0) AS total_revenue
FROM transactions
$where
";

$statsStmt = $conn->prepare($statsSql);

if (!empty($params)) {
    $statsStmt->bind_param($types, ...$params);
}

$statsStmt->execute();
$stats = $statsStmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Transaksi</title>
    <link rel="stylesheet" href="../assets/css/transactionAdmin.css">
</head>

<body>

    <div class="container">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div>
                <h1>Dashboard Transaksi</h1>
                <p class="subtitle">Laporan & Monitoring Penjualan</p>
            </div>

            <a href="dashboard.php" class="btn-secondary">
                ← Kembali ke Dashboard
            </a>
        </div>

        <!-- FILTER -->
        <div class="card filter-card">
            <form method="GET" class="filter-form">
                <input type="date" name="from" value="<?= htmlspecialchars($_GET['from'] ?? '') ?>">
                <input type="date" name="to" value="<?= htmlspecialchars($_GET['to'] ?? '') ?>">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="transactions.php" class="btn-secondary">Reset</a>
                <a href="export_pdf.php?from=<?= $_GET['from'] ?? '' ?>&to=<?= $_GET['to'] ?? '' ?>" class="btn-danger">Export PDF</a>
            </form>
        </div>

        <!-- STATISTIK -->
        <div class="stats">
            <div class="stat-box">
                <h3>Total Transaksi</h3>
                <p><?= $stats['total_transaksi'] ?></p>
            </div>
            <div class="stat-box">
                <h3>Total Unit Terjual</h3>
                <p><?= $stats['total_unit'] ?></p>
            </div>
            <div class="stat-box">
                <h3>Total Revenue</h3>
                <p>Rp <?= number_format($stats['total_revenue'], 0, ',', '.') ?></p>
            </div>
        </div>

        <!-- TABEL -->
        <div class="card">
            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Mobil</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if ($result->num_rows > 0): ?>
                        <?php $no = 1;
                        while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['customer_name'] ?></td>
                                <td><?= $row['vehicle_type'] ?> (<?= $row['vehicle_year'] ?>)</td>
                                <td><?= $row['quantity'] ?></td>
                                <td class="price">
                                    Rp <?= number_format($row['total_price'], 0, ',', '.') ?>
                                </td>
                                <td><?= date('d M Y', strtotime($row['transaction_date'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty">Tidak ada data</td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>

</body>

</html>