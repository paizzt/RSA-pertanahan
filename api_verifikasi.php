<?php
// Set header agar output berupa JSON
header('Content-Type: application/json; charset=utf-8');

// Panggil Koneksi Database dan Helper Kriptografi
require_once 'koneksi.php';
require_once 'app/Helpers/CryptoHelper.php';

// 1. Ambil Parameter dari URL hasil Scan QR
$id_dokumen = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$signature_dari_qr = isset($_GET['sign']) ? $_GET['sign'] : '';

if ($id_dokumen === 0 || empty($signature_dari_qr)) {
    echo json_encode(['status' => 'error', 'pesan' => 'QR Code tidak valid atau format salah.']);
    exit;
}

// Terkadang saat Base64 melewati URL, karakter '+' berubah menjadi spasi ' '. 
// Kita harus kembalikan spasinya menjadi '+' agar Base64 tidak rusak.
$signature_dari_qr = str_replace(' ', '+', $signature_dari_qr);

// 2. AMBIL DATA DOKUMEN & PUBLIC KEY KADES DARI DATABASE ASLI
// Melakukan JOIN untuk mengambil data surat sekaligus kunci publik Kepala Desa
$query = "SELECT d.*, u.public_key, u.nama_lengkap as nama_kades 
          FROM dokumen_pertanahan d 
          JOIN users u ON d.disahkan_oleh = u.id_user 
          WHERE d.id_dokumen = ?";

$stmt = $conn->prepare($query);
if (!$stmt) {
    echo json_encode(['status' => 'error', 'pesan' => 'Query Error: ' . $conn->error]);
    exit;
}

$stmt->bind_param("i", $id_dokumen);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['status' => 'error', 'pesan' => 'Dokumen tidak ditemukan di sistem kami.']);
    exit;
}

$data_db = $result->fetch_assoc();

// Cek apakah kunci publik tersedia
if (empty($data_db['public_key'])) {
    echo json_encode(['status' => 'error', 'pesan' => 'Public Key tidak ditemukan untuk verifikasi.']);
    exit;
}

// 3. REKONSTRUKSI DATA STRING
// Susunan ini HARUS SAMA PERSIS dengan saat Kades menekan "Sahkan" di proses_sahkan_surat.php
$data_string = $data_db['nomor_surat'] . "|" . $data_db['nama_pemilik'] . "|" . $data_db['no_persil'] . "|" . $data_db['no_kohir'] . "|" . $data_db['luas_tanah'];

// 4. LAKUKAN VERIFIKASI RSA & SHA-256
$is_valid = CryptoHelper::verifySignature($data_string, $signature_dari_qr, $data_db['public_key']);

// 5. KEMBALIKAN HASIL KE SCANNER (JSON)
if ($is_valid) {
    echo json_encode([
        'status' => 'success',
        'pesan' => 'Digital Signature Valid! Dokumen dinyatakan ASLI.',
        'data' => [
            'nomor_surat' => $data_db['nomor_surat'],
            'nama_pemilik' => $data_db['nama_pemilik'],
            'jenis_surat' => $data_db['jenis_surat'],
            'disahkan_oleh' => $data_db['nama_kades']
        ]
    ]);
} else {
    echo json_encode([
        'status' => 'failed',
        'pesan' => 'Dokumen tidak valid! Signature tidak cocok.'
    ]);
}

$stmt->close();
$conn->close();
?>