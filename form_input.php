<?php
include "database.php";
include "form.php";

$pesan = ""; // Variabel untuk menampung pesan alert

// Logika Simpan Data
if (isset($_POST['txtnim'])) {
    $db = new Database();
    
    $data_insert = [
        'nim' => $_POST['txtnim'],
        'nama' => $_POST['txtnama'],
        'alamat' => $_POST['txtalamat']
    ];

    $simpan = $db->insert('mahasiswa', $data_insert);

    if ($simpan) {
        $pesan = "<div class='alert alert-success'>✅ Sukses: Data berhasil disimpan!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>❌ Gagal: " . $db->conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h3>Tambah Data Mahasiswa</h3>
    
    <?= $pesan ?>

    <a href='index.php' class='button' style='background-color: #95a5a6;'>&laquo; Kembali ke Data Utama</a>
    <br><br>

    <?php
    // Form action="" artinya kirim ke halaman ini sendiri
    $form = new Form("", "Simpan Data"); 
    $form->addField("txtnim", "NIM");
    $form->addField("txtnama", "Nama");
    $form->addField("txtalamat", "Alamat");
    $form->displayForm();
    ?>

</body>
</html>