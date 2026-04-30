<?php
session_start();
require_once 'koneksi.php';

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
        .paper-preview { background: white; padding: 30px 40px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.5; color: #000; border: 1px solid #ddd; margin: 0 auto; }
        
        .qr-box { width: 100px; height: 100px; border: 2px dashed #dc3545; margin: 10px auto; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: #dc3545; background: #fff; overflow: hidden; }
        .qr-box.signed { border: 2px solid #198754; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="dashboard_kades.php">
                <img src="assets/img/logo.png" alt="Logo Desa" style="width: 35px; height: auto;" class="me-2">
                Portal Kepala Desa
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"><i class="bi bi-list text-white fs-2"></i></button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-lg-4 me-auto mb-2 mb-lg-0 mt-3 mt-lg-0">
                    <li class="nav-item"><a class="nav-link nav-link-custom active" href="dashboard_kades.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard Antrean</a></li>
                    <li class="nav-item ms-lg-2"><a class="nav-link nav-link-custom" href="manajemen_dokumen.php"><i class="bi bi-folder2-open me-1"></i> Arsip Dokumen</a></li>
                </ul>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <span class="text-white me-3 fw-medium"><i class="bi bi-person-circle me-1"></i> B A S I R, SE</span>
                    <a href="login.php" class="btn btn-sm btn-outline-light" style="border-radius: 20px;"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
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
                                        <td><span class="badge-pending"><i class="bi bi-hourglass-split me-1"></i> Menunggu TTE</span></td>
                                        <td class="text-center">
                                            <button class="btn btn-primary btn-sm px-3" 
                                                    onclick='bukaModalDokumen(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)' 
                                                    style="border-radius: 20px;">
                                                <i class="bi bi-search me-1"></i> Periksa Dokumen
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

    <!-- Modal Preview Dokumen Dinamis -->
    <div class="modal fade" id="modalDokumen" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-text text-primary me-2"></i> Preview Dokumen: <span id="modalTitleNama"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body bg-light">
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> Silakan periksa kembali data di bawah ini. Jika sudah benar klik <strong>"Sahkan"</strong>, jika data salah klik <strong>"Tolak (Surat Salah)"</strong>.
                    </div>

                    <!-- Kertas Surat -->
                    <div class="paper-preview">
                        <div style="display: flex; align-items: center; justify-content: center; padding-bottom: 10px; border-bottom: 3px solid #000; margin-bottom: 20px;">
                            <div style="width: 15%; text-align: center;">
                                <img src="assets/img/logo.png" alt="Logo Gowa" style="width: 70px; height: auto;">
                            </div>
                            <div style="width: 70%; text-align: center;">
                                <h4 style="margin:0; font-weight: bold;">PEMERINTAH KABUPATEN GOWA</h4>
                                <h3 style="margin:0; font-weight: bold;">KECAMATAN BONTOMARANNU</h3>
                                <h3 style="margin:0; font-weight: bold;">DESA PAKATTO</h3>
                            </div>
                            <div style="width: 15%;"></div> <!-- Penyeimbang -->
                        </div>

                        <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size: 14pt;" id="modalJenisSurat">SURAT KETERANGAN</div>
                        <div style="text-align: center; margin-bottom: 20px;" id="modalNomorSurat">Nomor : -</div>

                        <p>Yang bertanda tangan di bawah ini Kepala Desa Pakatto Kecamatan Bontomarannu Kabupaten Gowa, menerangkan bahwa :</p>
                        
                        <table style="width: 100%; margin-bottom: 10px; margin-left: 20px;">
                            <tr><td width="30%">Nama</td><td width="2%">:</td><td><b id="modalNama">-</b></td></tr>
                            <tr><td>Tempat/Tgl Lahir</td><td>:</td><td id="modalTglLahir">-</td></tr>
                            <tr><td>Pekerjaan</td><td>:</td><td id="modalPekerjaan">-</td></tr>
                            <tr><td style="vertical-align: top;">Alamat</td><td style="vertical-align: top;">:</td><td id="modalAlamat">-</td></tr>
                        </table>

                        <p style="text-align: justify;">
                            Benar nama tersebut memiliki, menguasai sebidang tanah Kering/Darat berdasarkan Rincik Persil Nomor <b id="modalPersil">-</b> Kohir Nomor <b id="modalKohir">-</b> dengan luas <b id="modalLuas">-</b> M2, dengan NOP <span id="modalNop">-</span> yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu Kabupaten Gowa.
                        </p>
                        
                        <p style="text-align: justify;">
                            Dan dijual kepada Saudara/i <b id="modalPembeli">-</b> dengan luas <span id="modalLuas2">-</span> M2. Adapun batas-batas tanah tersebut sebagai berikut :
                        </p>
                        <table style="width: 100%; margin-left: 20px; margin-bottom: 10px;">
                            <tr><td width="30%">Sebelah Utara</td><td width="2%">:</td><td id="modalUtara">-</td></tr>
                            <tr><td>Sebelah Timur</td><td>:</td><td id="modalTimur">-</td></tr>
                            <tr><td>Sebelah Selatan</td><td>:</td><td id="modalSelatan">-</td></tr>
                            <tr><td>Sebelah Barat</td><td>:</td><td id="modalBarat">-</td></tr>
                        </table>

                        <table style="width: 100%; margin-top: 40px; text-align: center;">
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
                
                <div class="modal-footer bg-white border-top justify-content-between">
                    <div>
                        <!-- Tombol Tolak Baru -->
                        <button type="button" class="btn btn-danger px-4 fw-bold" id="btnTolak" onclick="tolakDokumen()">
                            <i class="bi bi-x-circle me-1"></i> Tolak (Surat Salah)
                        </button>
                    </div>
                    <div>
                        <button type="button" class="btn btn-secondary px-4 me-2" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-success px-4 fw-bold" id="btnSahkan" onclick="prosesKriptografi()">
                            <i class="bi bi-pen-fill me-1"></i> Sahkan & TTE Sekarang
                        </button>
                        <button type="button" class="btn btn-primary px-4 fw-bold d-none" id="btnCetak">
                            <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen
                        </button>
                    </div>
                </div>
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
            
            document.getElementById('modalTitleNama').innerText = data.nama_pemilik;
            document.getElementById('modalJenisSurat').innerText = data.jenis_surat;
            document.getElementById('modalNomorSurat').innerText = "Nomor : " + data.nomor_surat;
            document.getElementById('modalNama').innerText = data.nama_pemilik;
            
            let dateLahirArr = data.tgl_lahir.split('-');
            document.getElementById('modalTglLahir').innerText = data.tempat_lahir + ", " + dateLahirArr[2] + '-' + dateLahirArr[1] + '-' + dateLahirArr[0];
            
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
            
            let dateSuratArr = data.tanggal_surat.split('-');
            document.getElementById('modalTanggalSurat').innerText = dateSuratArr[2] + '-' + dateSuratArr[1] + '-' + dateSuratArr[0];

            // Reset visibilitas tombol
            document.getElementById('btnSahkan').classList.remove('d-none');
            document.getElementById('btnTolak').classList.remove('d-none');
            document.getElementById('btnCetak').classList.add('d-none');
            
            const qrContainer = document.getElementById('qrContainer');
            qrContainer.innerHTML = '<span id="qrText"><i class="bi bi-x-circle d-block fs-4 mb-1"></i>Belum Disahkan</span>';
            qrContainer.className = 'qr-box';
            qrContainer.style.border = "2px dashed #dc3545";

            modalDokumen.show();
        }

        function tolakDokumen() {
            Swal.fire({
                title: 'Tolak Dokumen?',
                text: "Dokumen akan dikembalikan ke Staff Desa karena terdapat kesalahan data.",
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak Surat!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Memproses...', allowEscapeKey: false, didOpen: () => { Swal.showLoading(); } });
                    
                    let formData = new FormData();
                    formData.append('id_dokumen', idDokumenAktif); 

                    fetch('proses_tolak_surat.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire('Ditolak!', data.pesan, 'success').then(() => { window.location.reload(); });
                        } else {
                            Swal.fire('Error!', data.pesan, 'error');
                        }
                    })
                    .catch(error => { Swal.fire('Error!', 'Gagal menghubungi server.', 'error'); });
                }
            });
        }

        function prosesKriptografi() {
            Swal.fire({
                title: 'Konfirmasi Pengesahan',
                text: "Yakin ingin mengesahkan menggunakan Private Key Anda?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, TTE Sekarang'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Kriptografi Berjalan...', html: 'Hashing SHA-256 & Enkripsi RSA', allowEscapeKey: false, didOpen: () => { Swal.showLoading(); } });

                    let formData = new FormData();
                    formData.append('id_dokumen', idDokumenAktif); 

                    fetch('proses_sahkan_surat.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const qrContainer = document.getElementById('qrContainer');
                            qrContainer.innerHTML = `<img src="${data.qr_path}" style="width:100%;height:100%;object-fit:cover;">`;
                            qrContainer.className = 'qr-box signed';
                            qrContainer.style.border = "2px solid #198754";

                            Swal.fire('Dokumen Sah!', data.pesan, 'success');
                            
                            document.getElementById('btnSahkan').classList.add('d-none');
                            document.getElementById('btnTolak').classList.add('d-none');
                            document.getElementById('btnCetak').classList.remove('d-none');
                            document.getElementById('btnCetak').setAttribute('onclick', `window.location.href='cetak_surat.php?id=${idDokumenAktif}'`);
                        } else {
                            Swal.fire('Error!', data.pesan, 'error');
                        }
                    }).catch(error => { Swal.fire('Error!', 'Gagal memproses ke server.', 'error'); });
                }
            });
        }
    </script>
</body>
</html>