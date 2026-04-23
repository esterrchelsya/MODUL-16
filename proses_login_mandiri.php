<?php
session_start();
include "koneksi_mandiri.php";
$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM tb_user WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['level'] = $data['level'];
    header("Location: " . ($data['level'] == "admin" ? "admin_mandiri.php" : "user_mandiri.php"));
} else {
    echo "Login gagal! <a href='login_mandiri.php'>Kembali</a>";
}
?>