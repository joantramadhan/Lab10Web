<?php
include 'database.php';
include 'form.php';

$db = new Database();
$id = $_GET['id']; // Ambil ID dari URL

// 1. Ambil Data Lama dari Database
$data = $db->get("mahasiswa", "id=" . $id);

// 2. Proses Update Data
if ($_POST) {
    $data_update = [
        'nim' => $_POST['txtnim'],
        'nama' => $_POST['txtnama'],
        'alamat' => $_POST['txtalamat']
    ];
    
    $update = $db->update("mahasiswa", $data_update, "id=" . $id);

    if ($update) {
        // Jika berhasil update, langsung balik ke index.php
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal update data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h3>Edit Data Mahasiswa</h3>
    <a href='index.php' class='button' style='background-color: #95a5a6;'>&laquo; Batal & Kembali</a>
    <br><br>

    <?php
    $form = new Form("", "Update Data");
    // Masukkan data lama ke form
    $form->addField("txtnim", "NIM", $data['nim']);
    $form->addField("txtnama", "Nama", $data['nama']);
    $form->addField("txtalamat", "Alamat", $data['alamat']);
    $form->displayForm();
    ?>

</body>
</html>