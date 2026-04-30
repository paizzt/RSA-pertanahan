<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_dokumen = isset($_POST['id_dokumen']) ? (int)$_POST['id_dokumen'] : 0;

    if ($id_dokumen === 0) {
        echo json_encode(['status' => 'error', 'pesan' => 'ID Dokumen tidak valid.']);
        exit;
    }

    // Ubah status dokumen menjadi 'ditolak'
    $query = "UPDATE dokumen_pertanahan SET status = 'ditolak' WHERE id_dokumen = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_dokumen);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'pesan' => 'Dokumen berhasil ditolak. Staff akan melihat status ini di arsip.']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menolak dokumen: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Akses ditolak.']);
}
?>