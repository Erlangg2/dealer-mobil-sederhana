<?php
include '../config/database.php';

// Proteksi halaman
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'customer') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil data mobil yang tersedia
$result = $conn->query("SELECT * FROM vehicles WHERE stock > 0 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Katalog Mobil</title>
    <link rel="stylesheet" href="../assets/css/UserKatalog.css">
</head>

<body>
    <div class="container">
        <h2>Katalog Mobil</h2>

        <div class="grid">
            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="card fade">

                    <!-- Gambar Produk -->
                    <div class="product-image">
                        <?php
                        $imagePath = "../uploads/" . $row['image'];

                        if (!empty($row['image']) && file_exists($imagePath)) {
                            echo '<img src="' . $imagePath . '" alt="' . $row['type'] . '">';
                        } else {
                            echo '<img src="../assets/images/no-image.png" alt="No Image">';
                        }
                        ?>
                    </div>

                    <h3><?= htmlspecialchars($row['type']) ?></h3>
                    <p>
                        <?= htmlspecialchars($row['color']) ?> |
                        <?= htmlspecialchars($row['year']) ?>
                    </p>

                    <p class="price">
                        Rp <?= number_format($row['price'], 0, ',', '.') ?>
                    </p>

                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-outline">
                        Detail
                    </a>

                </div>

            <?php endwhile; ?>
        </div>
    </div>

    <script src="../assets/js/user.js"></script>
</body>

</html>