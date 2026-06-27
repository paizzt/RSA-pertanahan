<?php
require_once 'koneksi.php';
$conn->query("ALTER TABLE dokumen_pertanahan ADD COLUMN catatan_penolakan TEXT DEFAULT NULL;");
echo $conn->error;
echo "Column added successfully";
?>
