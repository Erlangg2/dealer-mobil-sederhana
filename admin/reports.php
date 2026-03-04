<?php
include '../config/database.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: /dealer_mobil/index.php");
    exit();
}

/* =========================
   FILTER TANGGAL (AMAN)
========================= */
$start = $_GET['start'] ?? '';
$end   = $_GET['end'] ?? '';

$where = "";
$params = [];
$types = "";

if (!empty($start) && !empty($end)) {
    $where = "WHERE DATE(t.transaction_date) BETWEEN ? AND ?";
    $params[] = $start;
    $params[] = $end;
    $types .= "ss";
}

/* =========================
   QUERY DATA
========================= */
$sql = "
SELECT 
    t.id,
    u.name AS customer_name,
    v.type AS vehicle_type,
    v.color,
    v.year,
    t.quantity,
    t.total_price,
    t.transaction_date
FROM transactions t
JOIN users u ON t.user_id = u.id
JOIN vehicles v ON t.vehicle_id = v.id
$where
ORDER BY t.transaction_date DESC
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
$statSql = "
SELECT 
    COUNT(*) as total_transaksi,
    COALESCE(SUM(quantity),0) as total_unit,
    COALESCE(SUM(total_price),0) as total_revenue
FROM transactions t
$where
";

$statStmt = $conn->prepare($statSql);

if (!empty($params)) {
    $statStmt->bind_param($types, ...$params);
}

$statStmt->execute();
$stat = $statStmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <link rel="stylesheet" href="../assets/css/reports.css">
</head>

<body>
    <div class="container">

        <div class="page-header">
            <div>
                <h1>Laporan Transaksi</h1>
                <p class="subtitle">Monitoring & Analisis Penjualan</p>
            </div>
            <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
        </div>

        <!-- Statistik -->
        <div class="stats">
            <div class="stat-card">
                <h3>Total Transaksi</h3>
                <p><?= $stat['total_transaksi'] ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Unit Terjual</h3>
                <p><?= $stat['total_unit'] ?></p>
            </div>
            <div class="stat-card revenue">
                <h3>Total Revenue</h3>
                <p>Rp <?= number_format($stat['total_revenue'], 0, ',', '.') ?></p>
            </div>
        </div>

        <!-- FILTER -->
        <div class="card filter-card">
            <form method="GET" id="filterForm">
                <input type="date" name="start" value="<?= htmlspecialchars($start) ?>">
                <span>s/d</span>
                <input type="date" name="end" value="<?= htmlspecialchars($end) ?>">

                <button type="submit" class="btn-primary">Filter</button>
                <button type="button" onclick="resetFilter()" class="btn-secondary">Reset</button>
            </form>

            <div class="export-buttons">
                <button onclick="window.print()" class="btn-danger">Export PDF</button>
            </div>
        </div>

        <!-- TABEL -->
        <div class="card">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Mobil</th>
                        <th>Warna</th>
                        <th>Tahun</th>
                        <th>Jumlah</th>
                        <th>Total</th>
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
                                <td><?= $row['vehicle_type'] ?></td>
                                <td><?= $row['color'] ?></td>
                                <td><?= $row['year'] ?></td>
                                <td><?= $row['quantity'] ?></td>
                                <td>Rp <?= number_format($row['total_price'], 0, ',', '.') ?></td>
                                <td><?= date('d M Y', strtotime($row['transaction_date'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty">Belum ada transaksi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <script>
        function resetFilter() {
            // kosongkan input
            document.querySelector("input[name='start']").value = "";
            document.querySelector("input[name='end']").value = "";

            // reload tanpa parameter
            window.location.href = "report.php";
        }
    </script>

</body>

</html>