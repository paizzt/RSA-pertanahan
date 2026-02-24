<?php
// Panggil file library phpqrcode
// Pastikan letak folder phpqrcode sejajar dengan file QrHelper.php ini
require_once __DIR__ . '/phpqrcode/qrlib.php';

class QrHelper {
    public static function generateQR($url, $id_dokumen) {
        
        // Gunakan path dinamis agar tidak error di XAMPP mana pun
        // Naik 2 folder dari 'app/Helpers' lalu masuk ke 'storage/qr_codes'
        $path_folder = __DIR__ . '/../../storage/qr_codes/';
        
        // Cek jika folder belum ada, maka buat otomatis
        if (!file_exists($path_folder)) {
            mkdir($path_folder, 0777, true);
        }
        
        $nama_file = 'qr_dokumen_' . $id_dokumen . '.png';
        $full_path = $path_folder . $nama_file;
        
        $errorCorrectionLevel = 'H'; 
        $matrixPointSize = 4; 
        
        QRcode::png($url, $full_path, $errorCorrectionLevel, $matrixPointSize, 2);
        
        // Return path untuk disimpan ke database
        return 'storage/qr_codes/' . $nama_file;
    }
}
?>