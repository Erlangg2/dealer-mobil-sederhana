<?php
include '../config/database.php';

/* =========================
   TAMBAH ITEM KE CART
========================= */
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id  = (int) $_POST['id'];
    $qty = (int) $_POST['qty'];

    if ($qty > 0) {
        $_SESSION['cart'][$id] = $qty;
    }

    header("Location: cart.php");
    exit();
}

/* =========================
   HAPUS ITEM DARI CART
========================= */
if (isset($_GET['remove'])) {
    $removeId = (int) $_GET['remove'];
    unset($_SESSION['cart'][$removeId]);

    if (empty($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }

    header("Location: cart.php");
    exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="../assets/css/user.css">
</head>

<body>
    <div class="container">

        <h2>Keranjang Belanja</h2>

        <?php if (!empty($_SESSION['cart'])): ?>

            <div class="cart-wrapper">

                <?php foreach ($_SESSION['cart'] as $id => $qty):

                    $stmt = $conn->prepare("SELECT * FROM vehicles WHERE id=?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $item = $stmt->get_result()->fetch_assoc();

                    if (!$item) continue;

                    $subtotal = $item['price'] * $qty;
                    $total += $subtotal;
                ?>

                    <div class="cart-card">

                        <!-- Gambar -->
                        <div class="cart-image">
                            <?php
                            $imagePath = "../uploads/" . $item['image'];
                            if (!empty($item['image']) && file_exists($imagePath)) {
                                echo '<img src="' . $imagePath . '" alt="' . htmlspecialchars($item['type']) . '">';
                            } else {
                                echo '<img src="../assets/images/no-image.png" alt="No Image">';
                            }
                            ?>
                        </div>

                        <!-- Info -->
                        <div class="cart-info">
                            <h3><?= htmlspecialchars($item['type']) ?></h3>
                            <p>Qty: <?= $qty ?></p>
                            <p class="price">
                                Subtotal: Rp <?= number_format($subtotal, 0, ',', '.') ?>
                            </p>
                        </div>

                        <!-- Hapus -->
                        <div class="cart-action">
                            <a href="cart.php?remove=<?= $item['id'] ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Hapus item dari keranjang?')">
                                Hapus
                            </a>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- TOTAL SECTION -->
            <div class="cart-total">
                <h3>Total Belanja</h3>
                <p>Rp <?= number_format($total, 0, ',', '.') ?></p>

                <a href="checkout.php" class="btn btn-primary btn-checkout">
                    Checkout
                </a>
            </div>

        <?php else: ?>

            <div class="empty-cart">
                <p>Keranjang belanja masih kosong.</p>
                <a href="catalog.php" class="btn btn-outline">
                    Kembali ke Katalog
                </a>
            </div>

        <?php endif; ?>

    </div>
</body>

</html>