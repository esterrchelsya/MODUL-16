<?php
include "cek_mandiri.php";
include "koneksi_mandiri.php";

// Hanya admin yang bisa menghapus
if ($_SESSION['level'] != 'admin') {
    die("Akses Ditolak!");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM tb_ekstra WHERE id_pendaftar=?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Data Berhasil Dihapus!'); window.location='admin_mandiri.php';</script>";
    } else {
        echo "Gagal menghapus data.";
    }
}
?>