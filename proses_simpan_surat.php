<?php
// Set header agar output berupa JSON untuk dibaca oleh SweetAlert
header('Content-Type: application/json');

// Panggil file koneksi
require_once 'koneksi.php';

// Cek apakah request datang dari metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dari request POST
    // (Gunakan mysqli_real_escape_string atau Prepared Statement untuk cegah SQL Injection)
    $jenis_surat = $_POST['jenis_surat'] ?? '';
    $nomor_surat = $_POST['nomor_surat'] ?? '';
    
    $nama_pemilik = $_POST['nama'] ?? '';
    $tempat_lahir = $_POST['tempat_lahir'] ?? '';
    $tgl_lahir    = $_POST['tgl_lahir'] ?? '';
    $pekerjaan    = $_POST['pekerjaan'] ?? '';
    $alamat       = $_POST['alamat'] ?? '';
    
    $no_persil    = $_POST['persil'] ?? '';
    $no_kohir     = $_POST['kohir'] ?? '';
    $luas_tanah   = $_POST['luas'] ?? 0;
    $nop          = $_POST['nop'] ?? '';
    $nama_pembeli = $_POST['pembeli'] ?? '';
    
    $batas_utara   = $_POST['utara'] ?? '';
    $batas_timur   = $_POST['timur'] ?? '';
    $batas_selatan = $_POST['selatan'] ?? '';
    $batas_barat   = $_POST['barat'] ?? '';
    
    // Konversi tanggal surat dari string "17 Juni 2026" ke format DATE MySQL (YYYY-MM-DD)
    // Untuk contoh ini, kita simpan format string-nya dulu, idealnya diubah ke format date yang benar.
    $tanggal_surat = date('Y-m-d'); 
    
    // Simulasi ID Staff yang sedang login (Nanti diambil dari $_SESSION['id_user'])
    $dibuat_oleh = 1; 
    
    // Validasi sederhana
    if (empty($nomor_surat) || empty($nama_pemilik)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Data tidak lengkap!']);
        exit;
    }

    // Siapkan Query Insert menggunakan Prepared Statement (Lebih Aman)
    $stmt = $conn->prepare("INSERT INTO dokumen_pertanahan (
        nomor_surat, jenis_surat, nama_pemilik, tempat_lahir, tgl_lahir, pekerjaan, alamat, 
        no_persil, no_kohir, luas_tanah, nop, nama_pembeli, 
        batas_utara, batas_timur, batas_selatan, batas_barat, 
        tanggal_surat, dibuat_oleh, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");

    $stmt->bind_param("sssssssssdsssssssi", 
        $nomor_surat, $jenis_surat, $nama_pemilik, $tempat_lahir, $tgl_lahir, $pekerjaan, $alamat,
        $no_persil, $no_kohir, $luas_tanah, $nop, $nama_pembeli,
        $batas_utara, $batas_timur, $batas_selatan, $batas_barat,
        $tanggal_surat, $dibuat_oleh
    );

    // Eksekusi Query
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'pesan' => 'Dokumen berhasil disimpan ke antrean Kepala Desa.']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan data: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();

} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Akses ditolak.']);
}
?>