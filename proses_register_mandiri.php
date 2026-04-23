<?php
include "koneksi_mandiri.php";
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO tb_user (username, password, level) VALUES (?, ?, 'user')");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    echo "<script>alert('Berhasil Daftar!'); window.location='login_mandiri.php';</script>";
}
?>