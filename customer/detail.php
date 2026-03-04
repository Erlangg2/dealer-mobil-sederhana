<?php
include '../config/database.php';

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: catalog.php");
    exit();
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: catalog.php");
    exit();
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Mobil</title>
    <link rel="stylesheet" href="../assets/css/UserDetail.css">
</head>

<body>
    <div class="detail-wrapper">

        <!-- KOLOM KIRI (GAMBAR) -->
        <div class="detail-image-box">
            <?php
            $imagePath = "../uploads/" . $data['image'];

            if (!empty($data['image']) && file_exists($imagePath)) {
                echo '<img src="' . $imagePath . '" alt="' . htmlspecialchars($data['type']) . '">';
            } else {
                echo '<img src="../assets/images/no-image.png" alt="No Image">';
            }
            ?>
        </div>

        <!-- KOLOM KANAN (DETAIL) -->
        <div class="detail-content">

            <h2 class="detail-title">
                <?= htmlspecialchars($data['type']) ?>
            </h2>

            <div class="detail-meta">
                <span><strong>Warna:</strong> <?= htmlspecialchars($data['color']) ?></span>
                <span><strong>Tahun:</strong> <?= htmlspecialchars($data['year']) ?></span>
                <span class="stock">
                    <strong>Stok:</strong> <?= htmlspecialchars($data['stock']) ?>
                </span>
            </div>

            <p class="detail-price">
                Rp <?= number_format($data['price'], 0, ',', '.') ?>
            </p>

            <form method="POST" action="cart.php" class="cart-form">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <div class="qty-group">
                    <label>Jumlah</label>
                    <input
                        type="number"
                        name="qty"
                        min="1"
                        max="<?= $data['stock'] ?>"
                        value="1"
                        required>
                </div>

                <button class="btn btn-primary btn-cart">
                    Tambah ke Cart
                </button>
            </form>

        </div>

    </div>
</body>

</html>