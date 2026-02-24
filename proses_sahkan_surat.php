<?php
// Pastikan tidak ada spasi atau enter sebelum tag php ini!

// Set header agar output dibaca sebagai JSON oleh Javascript
header('Content-Type: application/json; charset=utf-8');

// Panggil file koneksi dan Helper (Pastikan file ini benar-benar ada di folder yang sesuai!)
require_once 'koneksi.php';
require_once 'app/Helpers/CryptoHelper.php';
require_once 'app/Helpers/QrHelper.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Tangkap ID Dokumen dari request AJAX
    $id_dokumen = isset($_POST['id_dokumen']) ? (int)$_POST['id_dokumen'] : 0;
    
    // Simulasi ID Kades yang sedang login (id_user = 2 untuk 'kades' sesuai database kita)
    $id_kades = 2; 

    if ($id_dokumen === 0) {
        echo json_encode(['status' => 'error', 'pesan' => 'ID Dokumen tidak valid atau kosong.']);
        exit;
    }

    // 1. AMBIL DATA DOKUMEN DARI DATABASE
    $query = "SELECT nomor_surat, nama_pemilik, no_persil, no_kohir, luas_tanah FROM dokumen_pertanahan WHERE id_dokumen = ?";
    $stmt = $conn->prepare($query);
    if(!$stmt) {
        echo json_encode(['status' => 'error', 'pesan' => 'Query Error: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param("i", $id_dokumen);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'pesan' => 'Dokumen tidak ditemukan di database.']);
        exit;
    }
    $dokumen = $result->fetch_assoc();

    // 2. AMBIL PRIVATE KEY KEPALA DESA DARI DATABASE
    $queryKey = "SELECT private_key FROM users WHERE id_user = ?";
    $stmtKey = $conn->prepare($queryKey);
    $stmtKey->bind_param("i", $id_kades);
    $stmtKey->execute();
    $resKey = $stmtKey->get_result();
    
    if($resKey->num_rows === 0) {
        echo json_encode(['status' => 'error', 'pesan' => 'Akun Kepala Desa tidak ditemukan.']);
        exit;
    }
    
    $userKades = $resKey->fetch_assoc();
    $private_key = $userKades['private_key'];

    // JIKA KADES BELUM PUNYA PRIVATE KEY, GENERATE OTOMATIS (KHUSUS TESTING LOCALHOST)
    if (empty($private_key)) {
        $keys = CryptoHelper::generateRSAKeys();
        if(!$keys) {
            echo json_encode(['status' => 'error', 'pesan' => 'Gagal generate Kunci RSA. Pastikan OpenSSL aktif di server XAMPP.']);
            exit;
        }
        $private_key = $keys['private_key'];
        $public_key = $keys['public_key'];
        
        $updateKey = $conn->prepare("UPDATE users SET private_key = ?, public_key = ? WHERE id_user = ?");
        $updateKey->bind_param("ssi", $private_key, $public_key, $id_kades);
        $updateKey->execute();
        $updateKey->close();
    }

    // 3. GABUNGKAN DATA UNTUK DI-HASH (Harus persis sama dengan api_verifikasi.php nanti)
    $data_string = $dokumen['nomor_surat'] . "|" . $dokumen['nama_pemilik'] . "|" . $dokumen['no_persil'] . "|" . $dokumen['no_kohir'] . "|" . $dokumen['luas_tanah'];

    // 4. LAKUKAN HASHING SHA-256
    $hash_dokumen = CryptoHelper::hashDokumen($data_string);

    // 5. BUAT DIGITAL SIGNATURE (RSA)
    $digital_signature = CryptoHelper::createSignature($data_string, $private_key);

    if (!$digital_signature) {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal membuat Digital Signature. Pastikan OpenSSL aktif di PHP.']);
        exit;
    }

    // 6. GENERATE GAMBAR QR CODE
    // Sesuaikan localhost ini dengan nama folder project Anda
    $domain_url = "http://localhost/istem-pertanahan-desa/";
    $url_verifikasi = $domain_url . "api_verifikasi.php?id=" . $id_dokumen . "&sign=" . urlencode($digital_signature);
    
    // Fungsi generateQR akan membuat file PNG dan me-return path-nya
    $qr_code_path = QrHelper::generateQR($url_verifikasi, $id_dokumen);

    if(!$qr_code_path) {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal membuat gambar QR Code. Cek folder storage/qr_codes.']);
        exit;
    }

    // 7. UPDATE DATABASE (SIMPAN STATUS DISAHKAN)
    $updateQuery = "UPDATE dokumen_pertanahan SET 
                    status = 'disahkan', 
                    disahkan_oleh = ?, 
                    hash_dokumen = ?, 
                    digital_signature = ?, 
                    qr_code_path = ? 
                    WHERE id_dokumen = ?";
                    
    $stmtUpdate = $conn->prepare($updateQuery);
    $stmtUpdate->bind_param("isssi", $id_kades, $hash_dokumen, $digital_signature, $qr_code_path, $id_dokumen);
    
    if ($stmtUpdate->execute()) {
        echo json_encode([
            'status' => 'success', 
            'pesan' => 'Dokumen berhasil disahkan dengan Digital Signature (RSA) dan SHA-256.',
            'qr_path' => $qr_code_path
        ]);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan status pengesahan ke database.']);
    }

    // Tutup koneksi
    $stmt->close();
    $stmtKey->close();
    $stmtUpdate->close();
    $conn->close();

} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Akses ditolak. Endpoint hanya menerima request POST.']);
}
?>