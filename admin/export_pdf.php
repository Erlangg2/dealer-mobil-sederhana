<?php
include '../config/database.php';

$where = "";
if (!empty($_GET['from']) && !empty($_GET['to'])) {
    $from = $_GET['from'] . " 00:00:00";
    $to   = $_GET['to'] . " 23:59:59";
    $where = "WHERE transaction_date BETWEEN '$from' AND '$to'";
}

$query = "SELECT * FROM transactions $where";
$result = $conn->query($query);
?>

<h2>Laporan Transaksi</h2>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Vehicle</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Tanggal</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['user_id'] ?></td>
            <td><?= $row['vehicle_id'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['total_price'] ?></td>
            <td><?= $row['transaction_date'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<script>
    window.print();
</script>