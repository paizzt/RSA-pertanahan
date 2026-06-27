<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Hapus dari database
    $query = "DELETE FROM dokumen_pertanahan WHERE id_dokumen = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: arsip.php?msg=deleted");
    } else {
        header("Location: arsip.php?msg=error");
    }
} else {
    header("Location: arsip.php");
}
?>
