<?php
include '../config/database.php';

if (!isset($_POST['email']) || !isset($_POST['password'])) {
    header("Location: /dealer_mobil/auth/login.php");
    exit();
}

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user'] = $user;

    if ($user['role'] == 'admin') {
        header("Location: /dealer_mobil/admin/dashboard.php");
        exit();
    } else {
        header("Location: /dealer_mobil/customer/dashboard.php");
        exit();
    }
} else {
    echo "Login Gagal !";
}
