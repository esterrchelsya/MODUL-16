<?php 
include "cek_mandiri.php"; 
if($_SESSION['level'] != 'admin') die("Akses Ditolak!");
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
    <h2>Panel Admin</h2>
    <table class="table table-bordered">
        <tr><th>Username</th><th>Nama Siswa</th><th>Ekskul</th><th>Aksi</th></tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM tb_ekstra");
        while($d = mysqli_fetch_assoc($res)) {
            echo "<tr><td>$d[username]</td><td>$d[nama]</td><td>$d[ekskul]</td>
            <td><a href='hapus_mandiri.php?id=$d[id_pendaftar]' class='btn btn-sm btn-danger'>Delete</a></td></tr>";
        }
        ?>
    </table>
</div>