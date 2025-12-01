<?php
include 'database.php';

// Cek apakah ada ID di URL (misal: delete.php?id=1)
if (isset($_GET['id'])) {
    $db = new Database();
    $id = $_GET['id'];
    
    // Panggil fungsi delete dari library database.php
    // Filter: "id=1"
    $db->delete("mahasiswa", "id=" . $id);
    
    // Setelah hapus, balik ke index.php
    header("Location: index.php");
}
?>