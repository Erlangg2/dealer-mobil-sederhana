<?php
include '../config/database.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_transaksi.xls");

$where = "";
if (!empty($_GET['from']) && !empty($_GET['to'])) {
    $from = $_GET['from'] . " 00:00:00";
    $to   = $_GET['to'] . " 23:59:59";
    $where = "WHERE transaction_date BETWEEN '$from' AND '$to'";
}

$query = "SELECT * FROM transactions $where";
$result = $conn->query($query);

echo "ID\tUser ID\tVehicle ID\tJumlah\tTotal Harga\tTanggal\n";

while ($row = $result->fetch_assoc()) {
    echo $row['id'] . "\t" .
        $row['user_id'] . "\t" .
        $row['vehicle_id'] . "\t" .
        $row['quantity'] . "\t" .
        $row['total_price'] . "\t" .
        $row['transaction_date'] . "\n";
}
