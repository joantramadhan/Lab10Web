<?php
include 'database.php';
$db = new Database();
// Ambil data mahasiswa
$data_mahasiswa = $db->query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Mahasiswa</h1>
    
    <a href="form_input.php" class="button">+ Tambah Data Baru</a>
    
    <table border="0" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if ($data_mahasiswa) {
                foreach ($data_mahasiswa as $row) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nim']; ?></td>
                    <td><b><?= $row['nama']; ?></b></td>
                    <td><?= $row['alamat']; ?></td>
                    <td style="text-align: center;">
                        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> 
                        &nbsp;|&nbsp; 
                        <a href="delete.php?id=<?= $row['id']; ?>" class="delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data mahasiswa.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>