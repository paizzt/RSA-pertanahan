<?php

class CryptoHelper {

    /**
     * 1. GENERATE KUNCI RSA (PUBLIC & PRIVATE KEY)
     */
    public static function generateRSAKeys() {
        $config = array(
            "digest_alg" => "sha256",
            "private_key_bits" => 2048, 
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
        );
        
        // Buat Kunci Baru
        $res = openssl_pkey_new($config);
        
        // FIX KHUSUS XAMPP WINDOWS: 
        // Jika pembuatan kunci gagal (karena path openssl.cnf tidak ketemu), 
        // kita paksa arahkan ke folder bawaan XAMPP.
        if (!$res) {
            $config['config'] = 'C:/xampp/php/extras/ssl/openssl.cnf';
            $res = openssl_pkey_new($config);
        }

        // Jika MASIH gagal (contoh: di hosting Linux yang bermasalah), return false
        if (!$res) {
            return false; 
        }
        
        // Ekstrak Private Key (Sertakan $config agar tidak error di XAMPP)
        openssl_pkey_export($res, $privateKey, null, $config);
        
        // Ekstrak Public Key
        $publicKeyDetails = openssl_pkey_get_details($res);
        $publicKey = $publicKeyDetails["key"];
        
        return [
            'private_key' => $privateKey, 
            'public_key' => $publicKey
        ];
    }

    /**
     * 2. HASILKAN HASH DOKUMEN (SHA-256)
     */
    public static function hashDokumen($data_string) {
        return hash('sha256', $data_string);
    }

    /**
     * 3. BUAT DIGITAL SIGNATURE (ENKRIPSI RSA + SHA256)
     */
    public static function createSignature($data_string, $private_key) {
        $signature = '';
        
        // Cegah error jika private key kosong
        if (empty($private_key)) {
            return false;
        }

        // Proses Enkripsi
        $success = openssl_sign($data_string, $signature, $private_key, OPENSSL_ALGO_SHA256);
        
        if ($success) {
            return base64_encode($signature); 
        } else {
            return false;
        }
    }

    /**
     * 4. VERIFIKASI KEASLIAN (SCAN QR CODE)
     */
    public static function verifySignature($data_string, $signature_base64, $public_key) {
        $signature = base64_decode($signature_base64);
        
        // Pengecekan apakah Public Key dari database formatnya utuh dan valid
        $key = openssl_pkey_get_public($public_key);
        if (!$key) {
            // Jika kunci terpotong / rusak, langsung return false (Palsu) tanpa memunculkan Error PHP
            return false; 
        }

        // Cek keaslian
        $result = openssl_verify($data_string, $signature, $key, OPENSSL_ALGO_SHA256);
        
        return $result === 1;
    }
}
?>