<?php
include "cek_mandiri.php";
include "koneksi_mandiri.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Pendaftaran</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="text-primary text-center">Form Pendaftaran</h2>
        <form action="" method="POST">
            <input type="hidden" name="username" value="<?php echo $_SESSION['username']; ?>">
            
            <div class="mb-2">NIS: <input type="text" name="nis" class="form-control" required></div>
            <div class="mb-2">Nama: <input type="text" name="nama" class="form-control" required></div>
            <div class="mb-2">Kelas: 
                <select name="kelas" class="form-select">
                    <option value="X">X</option><option value="XI">XI</option><option value="XII">XII</option>
                </select>
            </div>
            <div class="mb-2">Ekskul (Tahan Ctrl untuk pilih banyak): 
                <select name="ekskul[]" class="form-select" multiple>
                    <option value="Pramuka">Pramuka</option>
                    <option value="Basket">Basket</option>
                    <option value="Robotic">Robotic</option>
                </select>
            </div>
            <button type="submit" name="kirim" class="btn btn-success">Kirim Data</button>
            <a href="user_mandiri.php" class="btn btn-secondary">Batal</a>
        </form>

        <?php
        if (isset($_POST['kirim'])) {
            $username = $_POST['username'];
            $nis = $_POST['nis'];
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $ekskul = implode(", ", $_POST['ekskul']);

            $query = "INSERT INTO tb_ekstra (username, nis, nama, kelas, ekskul) VALUES ('$username', '$nis', '$nama', '$kelas', '$ekskul')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Data Berhasil Disimpan!'); window.location='user_mandiri.php';</script>";
            } else {
                echo "Gagal: " . mysqli_error($conn);
            }
        }
        ?>
    </div>
</div>
</body>
</html>