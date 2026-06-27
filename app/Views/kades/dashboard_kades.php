<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Desa - Pengesahan Dokumen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }

        /* Navbar Kades */
        .navbar-custom {
            background-color: #2c3e50;
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* Styling Tabel & Card */
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .table > :not(caption) > * > * {
            padding: 1rem 0.5rem;
            vertical-align: middle;
        }

        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Styling Modal & Kertas Preview */
        .modal-xl {
            max-width: 900px;
        }
        
        .paper-preview {
            background: white;
            padding: 30px 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #000;
            border: 1px solid #ddd;
            margin: 0 auto;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Box QR Code */
        .qr-box {
            width: 100px;
            height: 100px;
            border: 2px dashed #dc3545;
            margin: 10px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            font-size: 0.7rem;
            color: #dc3545;
            background: #fff;
            overflow: hidden;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="#">
                <i class="bi bi-person-badge fs-3 me-2"></i>
                Portal Kepala Desa | Pakatto
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3 fw-medium"><i class="bi bi-shield-lock me-1"></i> B A S I R, SE</span>
                <a href="login.php" class="btn btn-sm btn-outline-light" style="border-radius: 20px;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="fw-bold text-dark">Antrean Pengesahan Dokumen</h4>
                <p class="text-muted">Daftar surat yang menunggu tanda tangan elektronik (TTE) menggunakan RSA & SHA-256.</p>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>No</th>
                                <th>Jenis Dokumen</th>
                                <th>Nama Pemohon</th>
                                <th>Tanggal Dibuat</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">1</td>
                                <td>
                                    <span class="fw-bold text-dark">Surat Keterangan Kepemilikan Tanah</span><br>
                                    <small class="text-muted">.../SKKT/DP/VII/2026</small>
                                </td>
                                <td>
                                    <i class="bi bi-person me-1"></i> Nama Pemohon<br>
                                    <small class="text-muted">Luas: 1.624 M2</small>
                                </td>
                                <td>17 Juni 2026</td>
                                <td><span class="badge-pending"><i class="bi bi-hourglass-split me-1"></i> Menunggu TTE</span></td>
                                <td class="text-center">
                                    <button class="btn btn-primary btn-sm px-3" onclick="bukaModalDokumen(1)" style="border-radius: 20px;">
                                        <i class="bi bi-search me-1"></i> Periksa & Sahkan
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDokumen" tabindex="-1" aria-labelledby="modalDokumenLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="modalDokumenLabel"><i class="bi bi-file-earmark-text text-primary me-2"></i> Preview Dokumen: Nama Pemohon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body bg-light">
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> Silakan periksa kembali data di bawah ini. Jika sudah benar, klik tombol <strong>"Sahkan Dokumen"</strong> di bagian bawah untuk men-generate Digital Signature.
                    </div>

                    <div class="paper-preview">
                        <div class="kop-surat">
                            <h4>PEMERINTAH KABUPATEN GOWA</h4>
                            <h3 style="margin:0;">KECAMATAN BONTOMARANNU</h3>
                            <h3 style="margin:0;">DESA PAKATTO</h3>
                        </div>

                        <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size: 14pt;">
                            SURAT KETERANGAN KEPEMILIKAN TANAH
                        </div>
                        <div style="text-align: center; margin-bottom: 20px;">
                            Nomor : 045/SKKT/DP/VII/2026
                        </div>

                        <p>Yang bertanda tangan di bawah ini Kepala Desa Pakatto dan Kepala Dusun Pakatto Lompo Kecamatan Bontomarannu Kabupaten Gowa, menerangkan bahwa :</p>
                        
                        <table style="width: 100%; margin-bottom: 10px; margin-left: 20px;">
                            <tr><td width="30%">Nama</td><td width="2%">:</td><td><b>[Nama Pemohon]</b></td></tr>
                            <tr><td>Tempat/Tgl Lahir</td><td>:</td><td>Makassar, 29 Desember 1974</td></tr>
                            <tr><td>Pekerjaan</td><td>:</td><td>Buruh Harian Lepas</td></tr>
                            <tr><td>Alamat</td><td>:</td><td>Jl Sermani No 3 Kel Tallo Baru...</td></tr>
                        </table>

                        <p style="text-align: justify;">
                            Benar nama tersebut memiliki, menguasai sebidang tanah Kering/Darat berdasarkan Rincik Persil Nomor <b>145 DII</b> Kohir Nomor <b>1046 CI</b> dengan luas <b>1.624</b> M2, dengan NOP 73.06.050... yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu Kabupaten Gowa.
                        </p>

                        <table style="width: 100%; margin-top: 40px; text-align: center;">
                            <tr>
                                <td width="50%"></td>
                                <td width="50%">Pakatto, 17 Juni 2026</td>
                            </tr>
                            <tr>
                                <td>
                                    Mengetahui Oleh :<br>
                                    <b>Kepala Desa Pakatto</b>
                                    
                                    <div id="qrContainer" class="qr-box text-center">
                                        <span id="qrText"><i class="bi bi-x-circle d-block fs-4 mb-1"></i>Belum Disahkan</span>
                                    </div>
                                    
                                    <u><b>B A S I R, SE</b></u>
                                </td>
                                <td>
                                    <br><b>Kepala Dusun Pakatto Lompo</b>
                                    <br><br><br><br>
                                    <u><b>(......................................)</b></u>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="modal-footer bg-white border-top">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-success px-4 fw-bold" id="btnSahkan" onclick="prosesKriptografi()">
                        <i class="bi bi-pen-fill me-2"></i> Sahkan & TTE Sekarang
                    </button>
                    <button type="button" class="btn btn-primary px-4 fw-bold d-none" id="btnCetak">
                        <i class="bi bi-printer-fill me-2"></i> Cetak / Simpan PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let modalDokumen;
        let idDokumenAktif = 0; // Menyimpan ID dokumen yang sedang dibuka
        
        document.addEventListener("DOMContentLoaded", function() {
            modalDokumen = new bootstrap.Modal(document.getElementById('modalDokumen'));
        });

        // Buka Modal & Set ID Dokumen
        function bukaModalDokumen(id) {
            idDokumenAktif = id; // Set ID dari tombol tabel
            modalDokumen.show();
        }

        // Fungsi Utama Pengesahan menggunakan AJAX (Fetch ke PHP asli)
        function prosesKriptografi() {
            if (idDokumenAktif === 0) {
                Swal.fire('Error', 'ID Dokumen tidak ditemukan.', 'error');
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Pengesahan',
                text: "Apakah Anda yakin ingin mengesahkan dokumen ini menggunakan Private Key Anda?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tandatangani (TTE)'
            }).then((result) => {
                if (result.isConfirmed) {
                    
                    Swal.fire({
                        title: 'Memproses Kriptografi...',
                        html: 'Menjalankan Algoritma Hashing (SHA-256) & RSA...',
                        allowEscapeKey: false,
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Siapkan ID Dokumen untuk dikirim ke Backend PHP
                    let formData = new FormData();
                    formData.append('id_dokumen', idDokumenAktif); 

                    // Tembak ke Backend proses_sahkan_surat.php
                    fetch('proses_sahkan_surat.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            
                            // Tampilkan QR Code Asli di Kertas Surat
                            tampilkanQR(data.qr_path);

                            Swal.fire({
                                icon: 'success',
                                title: 'Dokumen Sah!',
                                text: data.pesan,
                                confirmButtonColor: '#198754'
                            });

                            // Hilangkan tombol "Sahkan", Munculkan tombol "Cetak"
                            document.getElementById('btnSahkan').classList.add('d-none');
                            document.getElementById('btnCetak').classList.remove('d-none');
                            
                            // Arahkan tombol cetak ke halaman cetak_surat.php dengan parameter ID
                            document.getElementById('btnCetak').setAttribute('onclick', `window.location.href='cetak_surat.php?id=${idDokumenAktif}'`);

                        } else {
                            Swal.fire('Error!', data.pesan, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'Gagal memproses data di server. Cek koneksi / file PHP.', 'error');
                    });
                }
            });
        }

        // Fungsi Menampilkan Gambar QR hasil Generate Server
        function tampilkanQR(imagePath) {
            const qrContainer = document.getElementById('qrContainer');
            
            // Masukkan tag gambar (mengambil lokasi file dari DB/Server)
            qrContainer.innerHTML = `<img src="${imagePath}" alt="QR Code Signature" style="width: 100%; height: 100%; object-fit: cover;">`;
            
            // Ubah bingkai merah "Belum Disahkan" menjadi bingkai Hijau
            qrContainer.classList.remove('qr-box');
            qrContainer.classList.add('qr-box', 'signed');
            qrContainer.style.border = "2px solid #198754";
        }
    </script>
</body>
</html>