<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_dokumen = isset($_POST['id_dokumen']) ? (int)$_POST['id_dokumen'] : 0;

    if ($id_dokumen === 0) {
        echo json_encode(['status' => 'error', 'pesan' => 'ID Dokumen tidak valid.']);
        exit;
    }

    // Ambil data untuk mengecek apakah ada file QR Code fisik yang perlu dihapus juga
    $cekQuery = "SELECT qr_code_path FROM dokumen_pertanahan WHERE id_dokumen = ?";
    $stmtCek = $conn->prepare($cekQuery);
    $stmtCek->bind_param("i", $id_dokumen);
    $stmtCek->execute();
    $result = $stmtCek->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if (!empty($row['qr_code_path']) && file_exists($row['qr_code_path'])) {
            unlink($row['qr_code_path']); // Hapus gambar QR dari folder storage
        }
    }
    $stmtCek->close();

    // Eksekusi Hapus dari Database
    $query = "DELETE FROM dokumen_pertanahan WHERE id_dokumen = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_dokumen);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'pesan' => 'Dokumen berhasil dihapus permanen.']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menghapus dokumen: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Akses ditolak.']);
}
?>