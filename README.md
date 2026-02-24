#  Sistem Verifikasi Dokumen Pertanahan Berbasis Kriptografi

Sistem Informasi berbasis web untuk Pemerintah **Desa Pakatto, Kec. Bontomarannu, Kab. Gowa** yang berfungsi untuk mendigitalisasi pembuatan surat tanah (SKKT & SKTS) dan melindunginya dari pemalsuan menggunakan teknologi **Kriptografi (Enkripsi RSA & Hashing SHA-256)** yang diimplementasikan ke dalam **QR Code (Digital Signature)**.

---

##  Fitur Utama

###  1. Portal Publik (Warga / Instansi)
- **Live Camera Scanner**: Pemindai QR Code langsung menggunakan kamera HP / Laptop (tanpa perlu aplikasi tambahan).
- **Real-time Verification**: Pengecekan keaslian dokumen secara instan.
- **Deteksi Pemalsuan**: Sistem akan memblokir dan memberi peringatan jika data di database telah dimanipulasi (walaupun hanya 1 huruf/angka) atau jika QR Code dipalsukan.

###  2. Portal Staff Desa
- **Pembuatan Surat Otomatis**: Form input dinamis untuk *Surat Keterangan Kepemilikan Tanah* dan *Surat Keterangan Tidak Sengketa*.
- **Live Preview A4**: Menampilkan *preview* kertas surat secara *real-time* saat Staff mengetik data.
- **Manajemen Arsip**: Pencarian surat cerdas (*Live Search*) dan pengelompokan berdasarkan status (On Proses & Selesai).

###  3. Portal Kepala Desa
- **Antrean TTE (Tanda Tangan Elektronik)**: Menampilkan daftar dokumen yang menunggu pengesahan.
- **Sistem Kriptografi (Sahkan Surat)**: Sekali klik untuk menghasilkan *Hash SHA-256*, mengenkripsinya dengan *Private Key (RSA)*, dan memproduksi QR Code.
- **Cetak Surat Dinamis**: Mencetak surat ke dalam ukuran kertas A4 yang sudah tertanam QR Code keaslian dokumen.

---

##  Teknologi yang Digunakan

* **Backend**: PHP (Native/Procedural)
* **Database**: MySQL / MariaDB
* **Frontend**: HTML5, CSS3, Bootstrap 5 (Framework)
* **JavaScript Libraries**:
    * `html5-qrcode` (Untuk pemindai kamera web)
    * `SweetAlert2` (Untuk antarmuka *pop-up* alert yang modern)
* **Cryptography & Helpers**:
    * `OpenSSL` (Modul bawaan PHP untuk *Generate Key*, *Enkripsi*, dan *Verifikasi RSA*)
    * `phpqrcode` (Library PHP pembuat gambar QR Code)

---

##  Panduan Instalasi (Localhost / XAMPP)

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek secara lokal:

### 1. Persiapan Server
1. Pastikan Anda telah menginstal **XAMPP** dengan PHP versi 7.4 atau 8.x.
2. Pastikan ekstensi **OpenSSL** telah aktif di `php.ini` (Biasanya sudah aktif secara *default* di XAMPP).
3. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.

### 2. Konfigurasi Database
1. Buka browser dan akses `http://localhost/phpmyadmin`.
2. Buat database baru dengan nama: `db_sistem_pertanahan`.
3. Import file `db_sistem_pertanahan.sql` ke dalam database tersebut.
   *(Catatan: Pastikan kolom `private_key` dan `public_key` pada tabel `users` menggunakan tipe data **`TEXT`** agar kunci enkripsi tidak terpotong).*

### 3. Konfigurasi Folder
1. Letakkan seluruh folder proyek ini ke dalam direktori `C:\xampp\htdocs\sistem-pertanahan-desa`.
2. Buat folder untuk menampung gambar QR Code di *root directory* proyek Anda:
   - Buat folder `storage`
   - Di dalam folder `storage`, buat folder `qr_codes`
   *(Path: `storage/qr_codes/`)*

### 4. Menjalankan Aplikasi
1. Buka browser (Google Chrome direkomendasikan).
2. Akses halaman utama (Scanner Publik): `http://localhost/sistem-pertanahan-desa/`
3. Akses halaman Login Internal: `http://localhost/sistem-pertanahan-desa/login.php`

> ** PENTING UNTUK FITUR KAMERA SCANNER:**
> Kebijakan keamanan browser mengharuskan akses kamera menggunakan protokol **HTTPS** atau **localhost**. Pastikan Anda mengakses menggunakan URL `http://localhost/...` (Jangan menggunakan IP Address seperti `http://192.168.1.xxx/...` kecuali Anda sudah mengatur sertifikat SSL).

---

##  Alur Kerja Kriptografi (Cara Kerja Keamanan)

1. **Hashing (SHA-256)**: Data penting dari surat (Nomor Surat, Nama, No Persil, No Kohir, Luas Tanah) digabung dan diubah menjadi *Hash* (Sidik Jari Digital).
2. **Digital Signature (RSA)**: *Hash* tersebut kemudian dienkripsi menggunakan **Private Key** milik Kepala Desa. Hasil enkripsi inilah yang disebut *Digital Signature* (Tanda Tangan Digital).
3. **QR Code Embedding**: *Digital Signature* disematkan ke dalam sebuah URL, lalu URL tersebut diubah menjadi wujud fisik berupa QR Code.
4. **Verifikasi Publik**: Saat warga memindai QR Code, sistem mengambil *Signature* tersebut, lalu mendekripsinya menggunakan **Public Key** Kades untuk mendapatkan *Hash* asli. Jika dokumen diubah 1 karakter saja di database, *Hash* baru tidak akan cocok dengan *Hash* yang ada di dalam QR Code, dan sistem akan menolaknya (PALSU).

---

##  Akun Demo (Testing)

Gunakan akun berikut untuk mencoba fitur internal (Login di `login.php`):

| Peran (Role) | Username | Password |
| :--- | :--- | :--- |
| **Staff Desa** | `staff` | `123456` |
| **Kepala Desa** | `kades` | `123456` |

---

##  Struktur Direktori Utama

```text
sistem-pertanahan-desa/
├── assets/                 # (Jika ada) Folder untuk gambar statis seperti logo.png
├── app/
│   └── Helpers/
│       ├── CryptoHelper.php  # Otak Kriptografi (Fungsi RSA & SHA-256)
│       ├── QrHelper.php      # Fungsi pembuat gambar QR Code
│       └── phpqrcode/        # Library pihak ketiga untuk QR Code generator
├── storage/
│   └── qr_codes/           # Folder tempat gambar QR Code tersimpan otomatis
├── index.php               # Halaman Utama (Scanner Publik)
├── login.php               # Halaman Login Staff & Kades
├── dashboard_staff.php     # Dashboard Utama Staff
├── buat_surat.php          # Halaman Input Surat (Staff)
├── arsip.php               # Halaman Arsip (Staff)
├── dashboard_kades.php     # Dashboard Antrean & TTE Kades
├── manajemen_dokumen.php   # Halaman Arsip (Kades)
├── cetak_surat.php         # Layout Print Kertas A4 (Fisik)
├── api_verifikasi.php      # Endpoint penerima hasil scan & pencocokan kriptografi
├── proses_simpan_surat.php # Backend penyimpan data dari Staff
└── proses_sahkan_surat.php # Backend eksekusi algoritma Kriptografi (Kades)