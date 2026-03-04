<?php
include '../config/database.php';
session_start();

$user_id = $_SESSION['user']['id'];

foreach ($_SESSION['cart'] as $id => $qty) {
    $stmt = $conn->prepare("SELECT price,stock FROM vehicles WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    $total = $data['price'] * $qty;

    $insert = $conn->prepare("INSERT INTO transactions(user_id,vehicle_id,quantity,total_price) VALUES(?,?,?,?)");
    $insert->bind_param("iiid", $user_id, $id, $qty, $total);
    $insert->execute();

    $newStock = $data['stock'] - $qty;
    $update = $conn->prepare("UPDATE vehicles SET stock=? WHERE id=?");
    $update->bind_param("ii", $newStock, $id);
    $update->execute();
}

unset($_SESSION['cart']);
header("Location: history.php");
