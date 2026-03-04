<?php
include './config/database.php';

$query = "SELECT * FROM vehicles WHERE stock > 0 ORDER BY id DESC LIMIT 16";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Mobil - Solusi Dealer Modern</title>
    <link rel="stylesheet" href="assets/css/landingCustomer.css">
</head>

<body>

    <header>
        <div class="container nav">
            <h2>Dealer Mobil</h2>
            <div>
                <a href="LogReg.php" class="btn-primary">Sign In</a>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container hero-grid">
            <div>
                <h1>Dealer Mobil Modern & Terpercaya</h1>
                <p>Beli mobil dengan mudah, aman, dan amanah langsung dari sistem kami.</p>
                <a href="#gallery" class="btn-primary">Lihat Mobil</a>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70" alt="Hero Image">
            </div>
        </div>
    </section>

    <section id="gallery" class="gallery">
        <div class="container">
            <h2>Produk Kami</h2>
            <div class="grid">

                <?php while ($row = $result->fetch_assoc()): ?>

                    <div class="card">

                        <!-- Gambar Produk -->
                        <div class="product-image">
                            <?php
                            $imagePath = "uploads/" . $row['image'];
                            if (!empty($row['image']) && file_exists($imagePath)) {
                                echo '<img src="' . $imagePath . '" alt="' . $row['type'] . '">';
                            } else {
                                echo '<img src="assets/images/no-image.png" alt="No Image">';
                            }
                            ?>
                        </div>

                        <h3><?= $row['type'] ?></h3>
                        <p>Warna: <?= $row['color'] ?></p>
                        <p>Tahun: <?= $row['year'] ?></p>
                        <p class="price">
                            Rp <?= number_format($row['price'], 0, ',', '.') ?>
                        </p>

                        <a href="auth/login.php" class="btn-outline">
                            Beli Sekarang
                        </a>

                    </div>

                <?php endwhile; ?>

            </div>
        </div>
    </section>

    <section class="footer-top">
        <div class="container footer-grid">

            <!-- Kolom 1 -->
            <div class="footer-col">
                <h3>Hubungi Kami</h3>
                <p>
                    Jika anda memiliki pertanyaan atau membutuhkan bantuan,
                    jangan ragu untuk menghubungi tim kami.
                </p>

                <div class="footer-contact">
                    <strong>Kirim ke E-mail</strong>
                    <p>info@dealermobil.com</p>
                </div>

                <div class="footer-contact">
                    <strong>Pusat Informasi</strong>
                    <p>061567890</p>
                </div>
            </div>

            <!-- Kolom 2 -->
            <div class="footer-col">
                <h3>Gallery</h3>
                <ul>
                    <li><a href="#gallery">Produk</a></li>
                </ul>
            </div>

            <!-- Subscribe Area -->
            <div class="subscribe-area">
                <div class="container subscribe-box">
                    <input type="email" placeholder="Masukkan E-mail anda untuk mendapatkan informasi terbaru">
                    <button>Berlangganan</button>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>© <?= date('Y') ?> DealerMobil-RismaAnita. All Rights Reserved</p>
    </footer>

</body>

</html>