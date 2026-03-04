<?php
include '../config/database.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: /dealer_mobil/index.php");
    exit();
}

$uploadDir = "../uploads/";

/* ========================
   AMBIL DATA EDIT
======================== */
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM vehicles WHERE id=?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

/* ========================
   TAMBAH DATA
======================== */
if (isset($_POST['add'])) {

    $price = str_replace('.', '', $_POST['price']);
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }

    $stmt = $conn->prepare(
        "INSERT INTO vehicles(type,color,year,stock,price,image)
         VALUES(?,?,?,?,?,?)"
    );
    $stmt->bind_param(
        "ssiids",
        $_POST['type'],
        $_POST['color'],
        $_POST['year'],
        $_POST['stock'],
        $price,
        $imageName
    );
    $stmt->execute();

    header("Location: vehicles.php");
    exit();
}

/* ========================
   UPDATE DATA
======================== */
if (isset($_POST['update'])) {

    $price = str_replace('.', '', $_POST['price']);
    $imageName = $_POST['old_image'];

    if (!empty($_FILES['image']['name'])) {
        if ($imageName && file_exists($uploadDir . $imageName)) {
            unlink($uploadDir . $imageName);
        }

        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }

    $stmt = $conn->prepare(
        "UPDATE vehicles
         SET type=?, color=?, year=?, stock=?, price=?, image=?
         WHERE id=?"
    );
    $stmt->bind_param(
        "ssiidsi",
        $_POST['type'],
        $_POST['color'],
        $_POST['year'],
        $_POST['stock'],
        $price,
        $imageName,
        $_POST['id']
    );
    $stmt->execute();

    header("Location: vehicles.php");
    exit();
}

/* ========================
   HAPUS DATA
======================== */
if (isset($_GET['delete'])) {

    $stmt = $conn->prepare("SELECT image FROM vehicles WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    $img = $stmt->get_result()->fetch_assoc();

    if ($img && $img['image'] && file_exists($uploadDir . $img['image'])) {
        unlink($uploadDir . $img['image']);
    }

    $stmt = $conn->prepare("DELETE FROM vehicles WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();

    header("Location: vehicles.php");
    exit();
}

$result = $conn->query("SELECT * FROM vehicles");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Kendaraan</title>
    <link rel="stylesheet" href="../assets/css/vehicles.css">
</head>

<body>

    <div class="container">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div>
                <h1>Manajemen Kendaraan</h1>
                <p class="subtitle">Kelola data mobil dan stok</p>
            </div>

            <a href="dashboard.php" class="btn-secondary">
                ← Kembali ke Dashboard
            </a>
        </div>

        <div class="card">
            <h3><?= $editData ? 'Edit Kendaraan' : 'Tambah Kendaraan' ?></h3>

            <form method="POST" enctype="multipart/form-data" class="vehicle-form">

                <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
                <input type="hidden" name="old_image" value="<?= $editData['image'] ?? '' ?>">

                <input type="text" name="type" placeholder="Tipe"
                    value="<?= $editData['type'] ?? '' ?>" required>

                <input type="text" name="color" placeholder="Warna"
                    value="<?= $editData['color'] ?? '' ?>" required>

                <input type="number" name="year" placeholder="Tahun"
                    value="<?= $editData['year'] ?? '' ?>" required>

                <input type="number" name="stock" placeholder="Stok"
                    value="<?= $editData['stock'] ?? '' ?>" required>

                <input type="text" name="price" placeholder="Harga"
                    value="<?= $editData['price'] ?? '' ?>" required>

                <input type="file" name="image" accept="image/*">

                <?php if ($editData && $editData['image']) { ?>
                    <img src="../uploads/<?= $editData['image'] ?>" class="preview">
                <?php } ?>

                <?php if ($editData) { ?>
                    <button type="submit" name="update" class="btn-edit">Update</button>
                    <a href="vehicles.php" class="btn-cancel">Batal</a>
                <?php } else { ?>
                    <button type="submit" name="add" class="btn-primary">Tambah</button>
                <?php } ?>
            </form>
        </div>

        <div class="card">
            <h3>Daftar Kendaraan</h3>

            <table class="vehicle-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Tipe</th>
                        <th>Warna</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <?php if ($row['image']) { ?>
                                    <img src="../uploads/<?= $row['image'] ?>" class="thumb">
                                <?php } else { ?>
                                    -
                                <?php } ?>
                            </td>
                            <td><?= $row['type'] ?></td>
                            <td><?= $row['color'] ?></td>
                            <td><?= $row['year'] ?></td>
                            <td><?= $row['stock'] ?></td>
                            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                            <td class="action-buttons">
                                <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn-delete"
                                    onclick="return confirm('Yakin hapus data?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>
</body>

</html>