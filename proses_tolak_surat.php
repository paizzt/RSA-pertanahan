<?php
require_once 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_dokumen = isset($_POST['id_dokumen']) ? (int)$_POST['id_dokumen'] : 0;

    $catatan = isset($_POST['catatan_penolakan']) ? trim($_POST['catatan_penolakan']) : '';

    if ($id_dokumen === 0 || empty($catatan)) {
        header("Location: dashboard_kades.php?msg=error");
        exit;
    }

    // Ubah status dokumen menjadi 'ditolak' dan simpan catatan
    $query = "UPDATE dokumen_pertanahan SET status = 'ditolak', catatan_penolakan = ? WHERE id_dokumen = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $catatan, $id_dokumen);

    if ($stmt->execute()) {
        header("Location: dashboard_kades.php?msg=ditolak");
    } else {
        header("Location: dashboard_kades.php?msg=error");
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Akses ditolak.']);
}
?>