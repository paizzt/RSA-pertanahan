<?php
// Tarik data statistik dari database untuk ditampilkan di halaman depan
require_once 'koneksi.php';

$querySelesai = "SELECT COUNT(*) as total_sah FROM dokumen_pertanahan WHERE status = 'disahkan'";
$resultSelesai = $conn->query($querySelesai);
$totalSah = $resultSelesai ? $resultSelesai->fetch_assoc()['total_sah'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Verifikasi Dokumen Pertanahan - Desa Pakatto</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar { box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 700; color: #198754 !important; }
        .hero-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #ffffff 0%, #e8f5e9 100%);
            border-bottom: 1px solid #e0e0e0;
        }
        .hero-title { font-weight: 700; line-height: 1.3; color: #2c3e50; }
        .hero-subtitle { font-weight: 300; color: #6c757d; margin-bottom: 30px; }
        #reader {
            width: 100%; border-radius: 15px; overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1); border: 2px dashed #198754; background-color: #ffffff;
        }
        #reader__scan_region { background: white; }
        #reader__dashboard_section_csr span, #reader__dashboard_section_csr button { margin: 5px; }
        .feature-card {
            border: none; border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .icon-box {
            width: 60px; height: 60px; background-color: #e8f5e9; color: #198754;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 28px; margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/img/logo.png" alt="Logo Desa" style="width: 45px; height: auto;" class="me-2">
                <div>
                    <div class="fs-5" style="line-height: 1.2;">E-Dokumen</div>
                    <div class="fs-6 text-muted fw-normal" style="font-size: 0.8rem !important;">Desa Pakatto</div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Sistem</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="login.php" class="btn btn-outline-success px-4" style="border-radius: 50px;">
                            <i class=""></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge bg-success-subtle text-success mb-3 px-3 py-2 rounded-pill fw-medium">
                        Pemerintah Kabupaten Gowa
                    </span>
                    <h1 class="hero-title mb-4">Verifikasi Keaslian Dokumen Pertanahan Secara Real-Time</h1>
                    
                    <div class="alert alert-success d-inline-block py-2 px-3 mb-3" style="border-radius: 10px;">
                        <i class=""></i> <b><?= $totalSah ?></b> Dokumen Resmi Telah Diterbitkan & Disahkan
                    </div>

                    <p class="hero-subtitle fs-5">
                        Lindungi aset Anda. Cek keaslian Surat Keterangan Kepemilikan Tanah dan Surat Keterangan Tidak Sengketa yang diterbitkan oleh Pemerintah Desa Pakatto dengan memindai QR Code.
                    </p>
                    <div class="d-flex gap-3">
                        <button onclick="scrollToScanner()" class="btn btn-success btn-lg px-4" style="border-radius: 50px;">
                            <i class=""></i> Scan Sekarang
                        </button>
                        <button onclick="showInfo()" class="btn btn-light btn-lg px-4" style="border-radius: 50px; border: 1px solid #ccc;">
                            <i class=""></i> Cara Kerja
                        </button>
                    </div>
                </div>

                <div class="col-lg-5 offset-lg-1" id="scanArea">
                    <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                        <div class="card-body p-4 text-center">
                            <h5 class="fw-bold mb-3"><i class="bi bi-camera-video text-success me-2"></i> Kamera Scanner</h5>
                            <p class="text-muted small mb-4">Arahkan kamera ke QR Code yang terdapat pada dokumen fisik Anda.</p>
                            
                            <div id="reader"></div>
                            
                            <div class="d-flex gap-2 mt-3">
                                <button onclick="gantiKamera()" class="btn btn-outline-success w-50" style="border-radius: 50px;">
                                    <i class="bi bi-arrow-repeat"></i> Putar Kamera
                                </button>
                                
                                <button onclick="document.getElementById('file-input').click()" class="btn btn-outline-secondary w-50" style="border-radius: 50px;">
                                    <i class="bi bi-image"></i> Pilih Galeri
                                </button>
                                <input type="file" id="file-input" accept="image/*" style="display: none;" onchange="scanGaleri(event)">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Mengapa Sistem Ini Aman?</h2>
                <p class="text-muted">Didukung oleh teknologi kriptografi tingkat tinggi untuk mencegah pemalsuan.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="d-flex justify-content-center"><div class="icon-box"><i class="bi bi-hash"></i></div></div>
                        <h5 class="fw-bold">SHA-256 Hashing</h5>
                        <p class="text-muted small">Setiap data dokumen dienkripsi menjadi sidik jari digital unik. Perubahan sekecil apapun pada dokumen fisik akan mengubah hash dan dokumen dinyatakan tidak valid.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="d-flex justify-content-center"><div class="icon-box"><i class="bi bi-key"></i></div></div>
                        <h5 class="fw-bold">RSA Digital Signature</h5>
                        <p class="text-muted small">Dokumen ditandatangani secara elektronik menggunakan Private Key milik Kepala Desa, memastikan dokumen hanya sah jika diterbitkan oleh pihak berwenang.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="d-flex justify-content-center"><div class="icon-box"><i class="bi bi-lightning-charge"></i></div></div>
                        <h5 class="fw-bold">Cepat & Tanpa Login</h5>
                        <p class="text-muted small">Masyarakat umum dapat langsung mengecek keaslian surat hanya dalam hitungan detik melalui kamera HP tanpa perlu mendaftar akun.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0 small">&copy; 2026 Pemerintah Desa Pakatto, Kec. Bontomarannu, Kab. Gowa.<br>Sistem Informasi Verifikasi Dokumen Pertanahan Berbasis RSA & SHA-256.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        function scrollToScanner() {
            document.getElementById('scanArea').scrollIntoView({ behavior: 'smooth' });
        }

        function showInfo() {
            Swal.fire({
                title: 'Cara Verifikasi Dokumen',
                html: `<div class="text-start fs-6"><ol><li class="mb-2">Siapkan dokumen fisik yang memiliki QR Code.</li><li class="mb-2">Arahkan kamera HP Anda ke area QR Code pada web ini.</li><li class="mb-2">Sistem akan memproses Digital Signature (RSA).</li><li>Hasil keaslian dokumen akan muncul di layar Anda.</li></ol></div>`,
                icon: 'info', confirmButtonColor: '#198754', confirmButtonText: 'Mengerti'
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            let html5QrCode;
            let pakaiKameraDepan = false; // Default: kamera belakang (environment)

            // FUNGSI MULAI KAMERA
            function mulaiKamera() {
                const modeKamera = pakaiKameraDepan ? "user" : "environment";
                html5QrCode = new Html5Qrcode("reader");

                html5QrCode.start(
                    { facingMode: modeKamera },
                    {
                        fps: 10,
                        qrbox: { width: 250, height: 250 }
                    },
                    onScanSuccess,
                    onScanFailure
                ).catch((err) => {
                    console.error("Gagal akses kamera:", err);
                    document.getElementById('reader').innerHTML = `
                        <div class="alert alert-danger m-3 text-start small">
                            <i class="bi bi-exclamation-triangle-fill"></i> 
                            Kamera gagal dimuat! Pastikan browser mendapat izin kamera dan Anda menggunakan jaringan aman (HTTPS/localhost).
                        </div>`;
                });
            }

            // FUNGSI SAAT QR BERHASIL TERBACA (DARI KAMERA ATAU GALERI)
            function onScanSuccess(decodedText) {
                // 1. Hentikan kamera (jika sedang menyala)
                if (html5QrCode && html5QrCode.getState() !== 1) { 
                    html5QrCode.stop().then(() => html5QrCode.clear()).catch(e => console.log(e));
                }
                
                // 2. Munculkan loading pop-up
                Swal.fire({
                    title: 'Memverifikasi Kriptografi...',
                    html: 'Mengecek Digital Signature (RSA) & SHA-256...',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                // 3. Request ke backend menggunakan Fetch API
                fetch(decodedText)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                title: 'Dokumen Terverifikasi Asli!',
                                html: `
                                    <div class="text-start mt-3">
                                        <table class="table table-sm table-borderless">
                                            <tr><td width="40%" class="text-muted">Nomor Surat</td><td>: ${data.data.nomor_surat}</td></tr>
                                            <tr><td class="text-muted">Nama Pemilik</td><td class="fw-bold text-dark">: ${data.data.nama_pemilik}</td></tr>
                                            <tr><td class="text-muted">Jenis Surat</td><td>: ${data.data.jenis_surat || 'Surat Keterangan Tanah'}</td></tr>
                                            <tr><td class="text-muted">Disahkan Oleh</td><td>: ${data.data.disahkan_oleh}</td></tr>
                                        </table>
                                    </div>
                                    <div class="alert alert-success mt-2 mb-0 py-2" role="alert">
                                        <i class="bi bi-shield-check me-2"></i> Digital Signature Valid (RSA)
                                    </div>
                                `,
                                icon: 'success',
                                confirmButtonColor: '#198754',
                                confirmButtonText: 'Tutup & Scan Lagi'
                            }).then(() => window.location.reload());
                        } else {
                            Swal.fire({
                                title: 'Dokumen Tidak Valid!',
                                text: data.pesan,
                                icon: 'error',
                                confirmButtonColor: '#dc3545',
                                confirmButtonText: 'Tutup & Scan Lagi'
                            }).then(() => window.location.reload());
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        Swal.fire({
                            title: 'Terjadi Kesalahan Server!',
                            text: 'Gagal menghubungi server verifikasi. Format QR tidak valid atau server sedang down.',
                            icon: 'warning',
                            confirmButtonColor: '#6c757d',
                            confirmButtonText: 'Tutup & Coba Lagi'
                        }).then(() => window.location.reload());
                    });
            }

            function onScanFailure(error) {
                // Biarkan kosong, akan diabaikan jika QR belum pas di layar
            }

            // Eksekusi: hidupkan kamera saat web pertama kali dibuka
            mulaiKamera();

            // ==========================================
            // TOMBOL PUTAR KAMERA
            // ==========================================
            // ==========================================
            // TOMBOL PILIH DARI GALERI
            // ==========================================
            window.scanGaleri = function(event) {
                if (event.target.files.length === 0) return;
                
                const file = event.target.files[0];
                
                Swal.fire({
                    title: 'Memindai Gambar...',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                // Buat fungsi khusus untuk memindai file
                const eksekusiScanFile = () => {
                    html5QrCode.scanFile(file, true)
                        .then(decodedText => {
                            Swal.close();
                            onScanSuccess(decodedText); // Jika terbaca, jalankan fungsi sukses
                        })
                        .catch(err => {
                            // Jika gambar buram atau bukan QR Code
                            Swal.fire({
                                title: 'QR Code Tidak Terdeteksi!',
                                text: 'Pastikan gambar yang dipilih memiliki bentuk QR Code yang tajam dan jelas.',
                                icon: 'warning',
                                confirmButtonColor: '#6c757d'
                            }).then(() => {
                                mulaiKamera(); // Nyalakan kamera lagi jika gagal scan galeri
                            });
                            event.target.value = ''; // Reset inputan file
                        });
                };

                // CEK: Jika kamera sedang menyala (state 2 = scanning), matikan dulu!
                if (html5QrCode && html5QrCode.getState() === 2) {
                    html5QrCode.stop().then(() => {
                        html5QrCode.clear();
                        eksekusiScanFile(); // Jalankan scan file setelah kamera mati
                    }).catch(err => {
                        console.error("Gagal mematikan kamera:", err);
                        eksekusiScanFile(); // Paksa jalan jika stop gagal
                    });
                } else {
                    eksekusiScanFile();
                }
            };
        });
    </script>
</body>
</html>