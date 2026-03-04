<?php
include '../config/database.php';

$user_id = $_SESSION['user']['id'];

/* =========================
   HAPUS RIWAYAT
========================= */
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM transactions WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    $stmt->execute();

    header("Location: history.php");
    exit();
}

/* =========================
   AMBIL DATA TRANSAKSI
========================= */
$stmt = $conn->prepare("
    SELECT t.*, v.type, v.image 
    FROM transactions t
    JOIN vehicles v ON t.vehicle_id = v.id
    WHERE t.user_id = ?
    ORDER BY t.transaction_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="../assets/css/UserHistory.css">
</head>

<body>
    <div class="container">
        <h2>Riwayat Transaksi</h2>

        <?php if ($result->num_rows > 0): ?>
            <div class="history-wrapper">

                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="history-card">

                        <!-- IMAGE -->
                        <div class="history-image">
                            <?php
                            $imagePath = "../uploads/" . $row['image'];
                            if (!empty($row['image']) && file_exists($imagePath)) {
                                echo '<img src="' . $imagePath . '" alt="' . htmlspecialchars($row['type']) . '">';
                            } else {
                                echo '<img src="../assets/images/no-image.png" alt="No Image">';
                            }
                            ?>
                        </div>

                        <!-- INFO -->
                        <div class="history-info">
                            <h3><?= htmlspecialchars($row['type']) ?></h3>
                            <p>Jumlah: <?= $row['quantity'] ?></p>
                            <p class="price">
                                Total: Rp <?= number_format($row['total_price'], 0, ',', '.') ?>
                            </p>
                            <p class="date">
                                <?= date('d M Y H:i', strtotime($row['transaction_date'])) ?>
                            </p>
                        </div>

                        <!-- ACTION -->
                        <div class="history-action">
                            <a href="invoice.php?id=<?= $row['id'] ?>" class="btn btn-outline">
                                Invoice
                            </a>

                            <a href="history.php?delete=<?= $row['id'] ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Hapus riwayat transaksi ini?')">
                                Hapus
                            </a>
                        </div>

                    </div>
                <?php endwhile; ?>

            </div>
        <?php else: ?>
            <div class="empty-history">
                <p>Belum ada transaksi.</p>
                <a href="catalog.php" class="btn btn-primary">
                    Mulai Belanja
                </a>
            </div>
        <?php endif; ?>

    </div>
</body>

</html>