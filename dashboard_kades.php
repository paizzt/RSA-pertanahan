<?php
session_start();
require_once 'koneksi.php';

// Ambil semua dokumen yang statusnya 'pending' (menunggu TTE Kades)
$queryPending = "SELECT * FROM dokumen_pertanahan WHERE status = 'pending' ORDER BY id_dokumen DESC";
$resultPending = $conn->query($queryPending);
?>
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
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        
        .navbar-custom { background-color: #2c3e50; color: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav-link-custom { color: rgba(255, 255, 255, 0.7) !important; font-weight: 500; padding: 8px 15px !important; transition: all 0.3s ease; }
        .nav-link-custom:hover { color: white !important; }
        .nav-link-custom.active { color: white !important; font-weight: 700; border-bottom: 2px solid #198754; }

        .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .table > :not(caption) > * > * { padding: 1rem 0.5rem; vertical-align: middle; }
        .badge-pending { background-color: #fff3cd; color: #856404; padding: 8px 12px; border-radius: 20px; font-weight: 500; }

        .modal-xl { max-width: 900px; }
        .paper-preview {
            background: white; padding: 30px 40px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.5; color: #000;
            border: 1px solid #ddd; margin: 0 auto;
        }
        
        .qr-box {
            width: 100px; height: 100px; border: 2px dashed #dc3545; margin: 10px auto;
            display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: #dc3545; background: #fff; overflow: hidden;
        }
        .qr-box.signed { border: 2px solid #198754; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="dashboard_kades.php">
                <i class=""></i> Portal Kepala Desa
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <i class="bi bi-list text-white fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-lg-4 me-auto mb-2 mb-lg-0 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="dashboard_kades.php"><i class=""></i> Dashboard Antrean</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-link-custom" href="manajemen_dokumen.php"><i class=""></i> Arsip Dokumen</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <span class="text-white me-3 fw-medium"><i class="bi bi-person-circle me-1"></i> B A S I R, SE</span>
                    <a href="login.php" class="btn btn-sm btn-outline-light" style="border-radius: 20px;"><i class=""></i> Logout</a>
                </div>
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

        <div class="card card-custom mb-5">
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
                            <?php if ($resultPending && $resultPending->num_rows > 0): ?>
                                <?php $no = 1; while($row = $resultPending->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-bold"><?= $no++ ?></td>
                                        <td>
                                            <span class="fw-bold text-dark"><?= htmlspecialchars(strtoupper($row['jenis_surat'])) ?></span><br>
                                            <small class="text-muted"><?= htmlspecialchars($row['nomor_surat']) ?></small>
                                        </td>
                                        <td>
                                            <i class="bi bi-person me-1"></i> <?= htmlspecialchars($row['nama_pemilik']) ?><br>
                                            <small class="text-muted">Luas: <?= htmlspecialchars($row['luas_tanah']) ?> M2</small>
                                        </td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_surat'])) ?></td>
                                        <td><span class="badge-pending"><i class=""></i> Menunggu TTE</span></td>
                                        <td class="text-center">
                                            <button class="btn btn-primary btn-sm px-3" 
                                                    onclick='bukaModalDokumen(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)' 
                                                    style="border-radius: 20px;">
                                                <i class=""></i> Sahkan
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-check2-circle fs-1 d-block mb-2 text-success"></i>
                                        Tidak ada antrean dokumen. Semua sudah disahkan!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDokumen" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-text text-primary me-2"></i> Preview Dokumen: <span id="modalTitleNama"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body bg-light">
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> Silakan periksa kembali data di bawah ini. Jika sudah benar, klik tombol <strong>"TTE Sekarang"</strong>. Jika ada kesalahan, klik <strong>"Tolak Surat"</strong>.
                    </div>

                    <div class="paper-preview" style="width: 210mm; max-width: 100%; box-sizing: border-box;">
                        <div class="kop-surat" style="text-align: center; border-bottom: 3px solid #000; padding-bottom: 5px; margin-bottom: 10px;">
                            <img src="assets/img/logo.png" alt="Logo Gowa" style="width: 65px; height: auto; margin-bottom: 3px;">
                            <h4 style="margin:0; font-weight:bold; font-size:13pt; line-height: 1.1;">PEMERINTAH KABUPATEN GOWA</h4>
                            <h3 style="margin:0; font-weight:bold; font-size:14pt; line-height: 1.1;">KECAMATAN BONTOMARANNU</h3>
                            <h3 style="margin:0; font-weight:bold; font-size:14pt; line-height: 1.1;">DESA PAKATTO</h3>
                        </div>

                        <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size: 13pt; margin-bottom: 0;" id="modalJenisSurat">
                            SURAT KETERANGAN
                        </div>
                        <div style="text-align: center; margin-bottom: 10px; font-size: 11pt;" id="modalNomorSurat">
                            Nomor : -
                        </div>

                        <!-- Template SKKT -->
                        <div id="template_skkt">
                            <p style="margin: 5px 0;">Yang bertanda tangan di bawah ini Kepala Desa Pakatto dan Kepala Dusun Pakatto Lompo Kecamatan Bontomarannu Kabupaten Gowa, menerangkan bahwa :</p>
                            
                            <table style="width: 100%; margin-bottom: 5px; border-collapse: collapse;">
                                <tr><td width="25%" style="padding: 1px 0;">Nama</td><td width="3%" style="padding: 1px 0;">:</td><td style="padding: 1px 0;"><b id="modalNama">-</b></td></tr>
                                <tr><td style="padding: 1px 0;">Tempat/Tgl Lahir</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalTglLahir">-</td></tr>
                                <tr><td style="padding: 1px 0;">Pekerjaan</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalPekerjaan">-</td></tr>
                                <tr><td style="vertical-align: top; padding: 1px 0;">Alamat</td><td style="vertical-align: top; padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalAlamat">-</td></tr>
                            </table>

                            <p style="text-align: justify; margin: 5px 0;">
                                Benar nama tersebut memiliki, menguasai sebidang tanah Kering/Darat berdasarkan Rincik Persil Nomor <b id="modalPersil">-</b> Kohir Nomor <b id="modalKohir">-</b> dengan luas <b id="modalLuas">-</b> M2, dengan NOP <span id="modalNop">-</span> yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu Kabupaten Gowa.
                            </p>
                            
                            <p style="text-align: justify; margin: 5px 0;">
                                Dan dijual kepada Saudara/i <b id="modalPembeli">-</b> dengan luas <span id="modalLuas2">-</span> M2. Adapun batas-batas tanah tersebut sebagai berikut :
                            </p>
                            
                            <table style="width: 90%; margin-left: 20px; margin-bottom: 5px; border-collapse: collapse;">
                                <tr><td width="25%" style="padding: 1px 0;">Sebelah Utara</td><td width="3%" style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalUtara">-</td></tr>
                                <tr><td style="padding: 1px 0;">Sebelah Timur</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalTimur">-</td></tr>
                                <tr><td style="padding: 1px 0;">Sebelah Selatan</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalSelatan">-</td></tr>
                                <tr><td style="padding: 1px 0;">Sebelah Barat</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalBarat">-</td></tr>
                            </table>

                            <p style="text-align: justify; margin: 5px 0;">
                                Demikian Surat Keterangan Kepemilikan Tanah ini dibuat untuk dipergunakan sebagaimana mestinya dan apabila Surat Keterangan Kepemilikan ini tidak benar, maka kami siap di tuntut sesuai hukum yang berlaku.
                            </p>
                        </div>

                        <!-- Template SKTS -->
                        <div id="template_skts" style="display: none;">
                            <p style="margin: 5px 0;">Yang bertanda tangan di bawah ini :</p>
                            
                            <table style="width: 100%; margin-bottom: 5px; border-collapse: collapse;">
                                <tr><td width="25%" style="padding: 1px 0;">Nama</td><td width="3%" style="padding: 1px 0;">:</td><td style="padding: 1px 0;"><b id="modalNama2">-</b></td></tr>
                                <tr><td style="padding: 1px 0;">Tempat/Tgl Lahir</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalTglLahir2">-</td></tr>
                                <tr><td style="padding: 1px 0;">Pekerjaan</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalPekerjaan2">-</td></tr>
                                <tr><td style="vertical-align: top; padding: 1px 0;">Alamat</td><td style="vertical-align: top; padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalAlamat2">-</td></tr>
                            </table>

                            <p style="text-align: justify; margin: 5px 0;">
                                Dengan ini kami menyatakan dengan sebenarnya bahwa kami betul memiliki sebidang Tanah yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu kabupaten Gowa. Dengan Persil Nomor <b id="modalPersil2">-</b> DI Kohir Nomor <b id="modalKohir2">-</b> CI dengan luas <b id="modalLuas3">-</b> M² tercatat atas nama : <b id="modalPembeli2">-</b>, dengan SPPT PBB Nomor : <span id="modalNop2">-</span> Yang diperoleh secara hibah langsung dengan luas <span id="modalLuas4">-</span> M² dengan Batas-Batas sebagai Berikut:
                            </p>

                            <table style="width: 90%; margin-left: 20px; margin-bottom: 5px; border-collapse: collapse;">
                                <tr><td width="25%" style="padding: 1px 0;">Sebelah Utara</td><td width="3%" style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalUtara2">-</td></tr>
                                <tr><td style="padding: 1px 0;">Sebelah Timur</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalTimur2">-</td></tr>
                                <tr><td style="padding: 1px 0;">Sebelah Selatan</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalSelatan2">-</td></tr>
                                <tr><td style="padding: 1px 0;">Sebelah Barat</td><td style="padding: 1px 0;">:</td><td style="padding: 1px 0;" id="modalBarat2">-</td></tr>
                            </table>

                            <p style="text-align: justify; margin-bottom: 5px; margin-top: 5px;">
                                Surat-Surat Bukti foto copy terlampir, Bahwa pada saat di buat surat pernyataan ini tanah tersebut
                            </p>
                            <ol style="margin-top: 0; margin-bottom: 5px; padding-left: 20px; text-align: justify;">
                                <li>Tidak sengketa baik haknya maupun batas-Batasnya</li>
                                <li>Tidak pernah dijual belikan kepada siapapun</li>
                                <li>Tidak menjadi jaminan di Bank Pemerintah maupun swasta</li>
                                <li>Tidak pernah dikuasai kepada orang lain, dengan hak apapun jua</li>
                                <li>Belum pernah dibuatkan/dikeluarkan sertifikat.</li>
                            </ol>

                            <p style="text-align: justify; margin: 5px 0;">
                                Demikian surat pernyataan ini kami buat dengan sebenarnya dan apabila di kemudian hari surat pernyataan ini tidak benar, Maka kami tidak melibatkan pihak lain. Bersedia dituntut berdasarkan hukum yang berlaku.
                            </p>
                        </div>

                        <table style="width: 100%; margin-top: 20px; text-align: center;">
                            <tr>
                                <td width="50%"></td>
                                <td width="50%">Pakatto, <span id="modalTanggalSurat">-</span></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    Mengetahui Oleh :<br>
                                    <b>Kepala Desa Pakatto</b>
                                    
                                    <div id="qrContainer" class="qr-box text-center">
                                        <span id="qrText"><i class="bi bi-x-circle d-block fs-4 mb-1"></i>Belum Disahkan</span>
                                    </div>
                                    
                                    <u><b>B A S I R, SE</b></u>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="modal-footer bg-white border-top">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-danger px-4 fw-bold" onclick="bukaModalTolak()">Tolak Surat</button>
                    <button type="button" class="btn btn-success px-4 fw-bold" id="btnSahkan" onclick="prosesKriptografi()">
                        <i class=""></i> TTE Sekarang
                    </button>
                    <button type="button" class="btn btn-primary px-4 fw-bold d-none" id="btnCetak">
                        <i class="bi bi-printer-fill me-2"></i> Cetak / Simpan PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tolak Surat -->
    <div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="proses_tolak_surat.php" method="POST">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Tolak Surat</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_dokumen" id="idDokumenTolak">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea name="catatan_penolakan" class="form-control" rows="4" required placeholder="Tuliskan alasan mengapa surat ini ditolak (misal: Salah ketik luas, dsb) agar staff dapat memperbaikinya..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger fw-bold"><i class="bi bi-x-circle me-1"></i> Konfirmasi Tolak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let modalDokumen;
        let idDokumenAktif = 0; 
        
        document.addEventListener("DOMContentLoaded", function() {
            modalDokumen = new bootstrap.Modal(document.getElementById('modalDokumen'));
        });

        function bukaModalDokumen(data) {
            idDokumenAktif = data.id_dokumen; 
            document.getElementById('idDokumenTolak').value = idDokumenAktif;
            
            document.getElementById('modalTitleNama').innerText = data.nama_pemilik;
            
            // Format ulang tanggal lahir (YYYY-MM-DD ke DD-MM-YYYY)
            let dateLahirArr = data.tgl_lahir.split('-');
            let formatTglLahir = dateLahirArr[2] + '-' + dateLahirArr[1] + '-' + dateLahirArr[0];
            let fullTglLahir = data.tempat_lahir + ", " + formatTglLahir;
            
            if (data.jenis_surat.includes("TIDAK SENGKETA") || data.jenis_surat === "SKTS") {
                document.getElementById('template_skkt').style.display = 'none';
                document.getElementById('template_skts').style.display = 'block';
                document.getElementById('modalJenisSurat').innerText = "SURAT KETERANGAN TIDAK SENGKETA";
                document.getElementById('modalNomorSurat').innerText = "Nomor : " + data.nomor_surat + "/SKTS/DP/VII/2026";
                
                document.getElementById('modalNama2').innerText = data.nama_pemilik;
                document.getElementById('modalTglLahir2').innerText = fullTglLahir;
                document.getElementById('modalPekerjaan2').innerText = data.pekerjaan;
                document.getElementById('modalAlamat2').innerText = data.alamat;
                document.getElementById('modalPersil2').innerText = data.no_persil;
                document.getElementById('modalKohir2').innerText = data.no_kohir;
                document.getElementById('modalLuas3').innerText = data.luas_tanah;
                document.getElementById('modalLuas4').innerText = data.luas_tanah;
                document.getElementById('modalNop2').innerText = data.nop;
                document.getElementById('modalPembeli2').innerText = data.nama_pembeli;
                document.getElementById('modalUtara2').innerText = data.batas_utara;
                document.getElementById('modalTimur2').innerText = data.batas_timur;
                document.getElementById('modalSelatan2').innerText = data.batas_selatan;
                document.getElementById('modalBarat2').innerText = data.batas_barat;
            } else {
                document.getElementById('template_skkt').style.display = 'block';
                document.getElementById('template_skts').style.display = 'none';
                document.getElementById('modalJenisSurat').innerText = "SURAT KETERANGAN KEPEMILIKAN TANAH";
                document.getElementById('modalNomorSurat').innerText = "Nomor : " + data.nomor_surat + "/SKKT/DP/VII/2026";
                
                document.getElementById('modalNama').innerText = data.nama_pemilik;
                document.getElementById('modalTglLahir').innerText = fullTglLahir;
                document.getElementById('modalPekerjaan').innerText = data.pekerjaan;
                document.getElementById('modalAlamat').innerText = data.alamat;
                document.getElementById('modalPersil').innerText = data.no_persil;
                document.getElementById('modalKohir').innerText = data.no_kohir;
                document.getElementById('modalLuas').innerText = data.luas_tanah;
                document.getElementById('modalLuas2').innerText = data.luas_tanah;
                document.getElementById('modalNop').innerText = data.nop;
                document.getElementById('modalPembeli').innerText = data.nama_pembeli;
                document.getElementById('modalUtara').innerText = data.batas_utara;
                document.getElementById('modalTimur').innerText = data.batas_timur;
                document.getElementById('modalSelatan').innerText = data.batas_selatan;
                document.getElementById('modalBarat').innerText = data.batas_barat;
            }
            
            // Format ulang tanggal surat 
            let dateSuratArr = data.tanggal_surat.split('-');
            let formatTglSurat = dateSuratArr[2] + '-' + dateSuratArr[1] + '-' + dateSuratArr[0];
            document.getElementById('modalTanggalSurat').innerText = formatTglSurat;

            document.getElementById('btnSahkan').classList.remove('d-none');
            document.getElementById('btnCetak').classList.add('d-none');
            
            const qrContainer = document.getElementById('qrContainer');
            qrContainer.innerHTML = '<span id="qrText"><i class="bi bi-x-circle d-block fs-4 mb-1"></i>Belum Disahkan</span>';
            qrContainer.classList.remove('signed');
            qrContainer.classList.add('qr-box');
            qrContainer.style.border = "2px dashed #dc3545";

            modalDokumen.show();
        }

        function bukaModalTolak() {
            modalDokumen.hide();
            let modalTolak = new bootstrap.Modal(document.getElementById('modalTolak'));
            modalTolak.show();
        }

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
                        didOpen: () => { Swal.showLoading(); }
                    });

                    let formData = new FormData();
                    formData.append('id_dokumen', idDokumenAktif); 

                    fetch('proses_sahkan_surat.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            tampilkanQR(data.qr_path);

                            Swal.fire({
                                icon: 'success',
                                title: 'Dokumen Sah!',
                                text: data.pesan,
                                confirmButtonColor: '#198754'
                            }).then(() => {
                                window.location.reload(); 
                            });

                            document.getElementById('btnSahkan').classList.add('d-none');
                            document.getElementById('btnCetak').classList.remove('d-none');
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

        function tampilkanQR(imagePath) {
            const qrContainer = document.getElementById('qrContainer');
            qrContainer.innerHTML = `<img src="${imagePath}" alt="QR Code Signature" style="width: 100%; height: 100%; object-fit: cover;">`;
            qrContainer.classList.remove('qr-box');
            qrContainer.classList.add('qr-box', 'signed');
            qrContainer.style.border = "2px solid #198754";
        }

        // Cek Parameter URL untuk notifikasi sukses/gagal tolak
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.get('msg') === 'ditolak') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Dokumen berhasil ditolak. Staff akan melihat catatan Anda.',
                confirmButtonColor: '#198754'
            }).then(() => {
                window.history.replaceState(null, null, window.location.pathname);
            });
        } else if(urlParams.get('msg') === 'error') {
            Swal.fire('Error!', 'Gagal memproses penolakan dokumen. Pastikan ID dan Catatan valid.', 'error').then(() => {
                window.history.replaceState(null, null, window.location.pathname);
            });
        }
    </script>
</body>
</html>