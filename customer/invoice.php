<?php
include '../config/database.php';


$id = $_GET['id'];
$stmt = $conn->prepare("
SELECT t.*,v.type FROM transactions t
JOIN vehicles v ON t.vehicle_id=v.id
WHERE t.id=?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../assets/css/user.css">
</head>

<body>
    <div class="container">
        <div class="card">
            <h2>Invoice #<?= $data['id'] ?></h2>
            <p>Mobil: <?= $data['type'] ?></p>
            <p>Jumlah: <?= $data['quantity'] ?></p>
            <p>Total: Rp <?= number_format($data['total_price'], 0, ',', '.') ?></p>
            <p>Tanggal: <?= $data['transaction_date'] ?></p>
            <button onclick="window.print()" class="btn btn-primary">Print</button>
        </div>
    </div>
</body>

</html>