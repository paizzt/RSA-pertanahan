<?php
session_start();
require_once 'koneksi.php';

// 1. Ambil Data Dokumen On Proses (Pending atau Ditolak)
$queryOnProses = "SELECT * FROM dokumen_pertanahan WHERE status IN ('pending', 'ditolak') ORDER BY id_dokumen DESC";
$resultOnProses = $conn->query($queryOnProses);

// 2. Ambil Data Dokumen Sudah Diproses (Disahkan)
$querySelesai = "SELECT * FROM dokumen_pertanahan WHERE status = 'disahkan' ORDER BY id_dokumen DESC";
$resultSelesai = $conn->query($querySelesai);

// 3. Ambil Semua Riwayat Dokumen (Semua Arsip)
$queryArsip = "SELECT * FROM dokumen_pertanahan ORDER BY id_dokumen DESC";
$resultArsip = $conn->query($queryArsip);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Dokumen - Dashboard Staff Desa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }

        /* Navbar Custom Staff (Hijau) */
        .navbar-custom {
            background-color: #198754; 
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* Styling Menu Navigasi Selaras */
        .nav-link-custom {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            padding: 8px 15px !important;
            transition: all 0.3s ease;
        }
        .nav-link-custom:hover {
            color: white !important;
        }
        .nav-link-custom.active {
            color: white !important;
            font-weight: 700;
            border-bottom: 2px solid #ffc107; /* Garis bawah kuning penanda halaman aktif */
        }

        /* Card & Table Styling */
        .card-custom {
            border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .table > :not(caption) > * > * {
            padding: 1rem 1rem; vertical-align: middle;
        }

        /* Search Input Custom */
        .search-box {
            border-radius: 20px; padding: 10px 20px; border: 1px solid #ced4da; box-shadow: inset 0 1px 2px rgba(0,0,0,0.075);
        }
        .search-box:focus {
            border-color: #198754; box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }

        /* Nav Pills Custom */
        .nav-pills .nav-link {
            border-radius: 20px; color: #6c757d; font-weight: 500; padding: 8px 20px; margin-right: 10px; transition: all 0.3s ease;
        }
        .nav-pills .nav-link:hover { background-color: #e9ecef; }
        .nav-pills .nav-link.active {
            background-color: #198754; color: white; box-shadow: 0 4px 10px rgba(25, 135, 84, 0.3);
        }

        /* Badges */
        .badge-pending { background-color: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 20px; font-weight: 500; }
        .badge-success { background-color: #d1e7dd; color: #0f5132; padding: 6px 12px; border-radius: 20px; font-weight: 500; }
        .badge-dark { background-color: #e2e3e5; color: #41464b; padding: 6px 12px; border-radius: 20px; font-weight: 500; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="dashboard_staff.php">
                <i class=""></i>
                Portal Staff
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <i class="bi bi-list text-white fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                
                <ul class="navbar-nav ms-lg-4 me-auto mb-2 mb-lg-0 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="dashboard_staff.php">
                            <i class=""></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-link-custom" href="buat_surat.php">
                            <i class=""></i> Buat Surat
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-link-custom active" href="arsip.php">
                            <i class=""></i> Arsip Dokumen
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <span class="text-white me-3 small"><i class="bi bi-person-circle me-1"></i> Staff Desa</span>
                    <a href="login.php" class="btn btn-sm btn-light text-success fw-bold" style="border-radius: 20px;">
                        <i class=""></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row align-items-end mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <h4 class="fw-bold text-dark">Manajemen Arsip Surat</h4>
                <p class="text-muted mb-0">Lacak, cari, dan kelola seluruh riwayat dokumen pertanahan Desa Pakatto.</p>
            </div>
            
            <div class="col-md-6">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text" id="inputPencarian" class="form-control search-box ps-5" placeholder="Ketik nama pemohon, jenis, atau nomor surat..." onkeyup="cariDokumen()">
                </div>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-body p-4">
                
                <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-onproses-tab" data-bs-toggle="pill" data-bs-target="#pills-onproses" type="button" role="tab">
                            <i class=""></i> On Proses
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-selesai-tab" data-bs-toggle="pill" data-bs-target="#pills-selesai" type="button" role="tab">
                            <i class=""></i> Sudah Diproses
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-arsip-tab" data-bs-toggle="pill" data-bs-target="#pills-arsip" type="button" role="tab">
                            <i class=""></i> Semua Arsip
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    
                    <div class="tab-pane fade show active" id="pills-onproses" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-dokumen" id="tabelOnProses">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Surat</th>
                                        <th>Nama Pemohon</th>
                                        <th>Jenis Surat</th>
                                        <th>Tanggal Input</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($resultOnProses && $resultOnProses->num_rows > 0): ?>
                                        <?php while($row = $resultOnProses->fetch_assoc()): ?>
                                            <tr>
                                                <td class="fw-medium text-dark"><?= htmlspecialchars($row['nomor_surat']) ?></td>
                                                <td><b class="text-dark"><?= htmlspecialchars($row['nama_pemilik']) ?></b></td>
                                                <td><?= htmlspecialchars(ucwords(strtolower(str_replace('SURAT KETERANGAN ', '', $row['jenis_surat'])))) ?></td>
                                                <td><?= date('d M Y', strtotime($row['tanggal_surat'])) ?></td>
                                                <td>
                                                    <?php if($row['status'] == 'ditolak'): ?>
                                                        <span class="badge-danger" style="background-color: #dc3545; color: white; padding: 8px 12px; border-radius: 20px; font-weight: 500;"><i class="bi bi-x-circle"></i> Ditolak</span>
                                                    <?php else: ?>
                                                        <span class="badge-pending">Menunggu Kades</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($row['status'] == 'ditolak'): ?>
                                                        <button class="btn btn-sm btn-outline-danger" onclick="Swal.fire('Catatan Penolakan', '<?= htmlspecialchars($row['catatan_penolakan'] ?? '', ENT_QUOTES, 'UTF-8') ?>', 'error')"><i class="bi bi-info-circle"></i> Catatan</button>
                                                    <?php else: ?>
                                                        <button class="btn btn-sm btn-outline-secondary" disabled>Cetak</button>
                                                    <?php endif; ?>
                                                    <a href="hapus_surat.php?id=<?= $row['id_dokumen'] ?>" class="btn btn-sm btn-danger" onclick="konfirmasiHapus(event, this.href)"><i class="bi bi-trash"></i></a>
                                                </td>                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada dokumen On Proses.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-selesai" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-dokumen" id="tabelSelesai">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Surat</th>
                                        <th>Nama Pemohon</th>
                                        <th>Jenis Surat</th>
                                        <th>Tgl Disahkan</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($resultSelesai && $resultSelesai->num_rows > 0): ?>
                                        <?php while($row = $resultSelesai->fetch_assoc()): ?>
                                            <tr>
                                                <td class="fw-medium text-dark"><?= htmlspecialchars($row['nomor_surat']) ?></td>
                                                <td><b class="text-dark"><?= htmlspecialchars($row['nama_pemilik']) ?></b></td>
                                                <td><?= htmlspecialchars(ucwords(strtolower(str_replace('SURAT KETERANGAN ', '', $row['jenis_surat'])))) ?></td>
                                                <td><?= date('d M Y', strtotime($row['tanggal_surat'])) ?></td>
                                                <td><span class="badge-success"><i class="bi bi-qr-code"></i> TTE Valid</span></td>
                                                <td class="text-center">
                                                    <a href="cetak_surat.php?id=<?= $row['id_dokumen'] ?>" class="btn btn-sm btn-success"><i class="bi bi-printer"></i> Cetak</a>
                                                    <a href="hapus_surat.php?id=<?= $row['id_dokumen'] ?>" class="btn btn-sm btn-danger" onclick="konfirmasiHapus(event, this.href)"><i class="bi bi-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada dokumen yang disahkan.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-arsip" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-dokumen" id="tabelArsip">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Surat</th>
                                        <th>Nama Pemohon</th>
                                        <th>Jenis Surat</th>
                                        <th>Tgl Input</th>
                                        <th>Status Arsip</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($resultArsip && $resultArsip->num_rows > 0): ?>
                                        <?php while($row = $resultArsip->fetch_assoc()): ?>
                                            <tr>
                                                <td class="fw-medium text-dark"><?= htmlspecialchars($row['nomor_surat']) ?></td>
                                                <td><b class="text-dark"><?= htmlspecialchars($row['nama_pemilik']) ?></b></td>
                                                <td><?= htmlspecialchars(ucwords(strtolower(str_replace('SURAT KETERANGAN ', '', $row['jenis_surat'])))) ?></td>
                                                <td><?= date('d M Y', strtotime($row['tanggal_surat'])) ?></td>
                                                <td>
                                                    <?php if($row['status'] == 'disahkan'): ?>
                                                        <span class="badge-dark"><i class="bi bi-archive-fill"></i> Tersimpan</span>
                                                    <?php elseif($row['status'] == 'ditolak'): ?>
                                                        <span class="badge-danger" style="background-color: #dc3545; color: white; padding: 8px 12px; border-radius: 20px; font-weight: 500;"><i class="bi bi-x-circle"></i> Ditolak</span>
                                                    <?php else: ?>
                                                        <span class="badge-pending"><i class="bi bi-hourglass-split"></i> Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($row['status'] == 'disahkan'): ?>
                                                        <a href="cetak_surat.php?id=<?= $row['id_dokumen'] ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-eye"></i> Lihat</a>
                                                    <?php elseif($row['status'] == 'ditolak'): ?>
                                                        <button class="btn btn-sm btn-outline-danger" onclick="Swal.fire('Catatan Penolakan', '<?= htmlspecialchars($row['catatan_penolakan'] ?? '', ENT_QUOTES, 'UTF-8') ?>', 'error')"><i class="bi bi-info-circle"></i> Catatan</button>
                                                    <?php else: ?>
                                                        <button class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-eye-slash"></i> Belum Sah</button>
                                                    <?php endif; ?>
                                                    <a href="hapus_surat.php?id=<?= $row['id_dokumen'] ?>" class="btn btn-sm btn-danger" onclick="konfirmasiHapus(event, this.href)"><i class="bi bi-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center py-4 text-muted">Arsip kosong.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            
                            <div id="noResultMessage" class="text-center text-muted mt-4 d-none">
                                <i class="bi bi-search fs-1 mb-2 d-block"></i>
                                Dokumen tidak ditemukan.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        function cariDokumen() {
            let input = document.getElementById("inputPencarian");
            let filter = input.value.toLowerCase();
            let tables = document.getElementsByClassName("table-dokumen");
            let hasResult = false; 

            for (let i = 0; i < tables.length; i++) {
                let tr = tables[i].getElementsByTagName("tr");
                
                for (let j = 1; j < tr.length; j++) {
                    let tdArr = tr[j].getElementsByTagName("td");
                    let rowMatch = false;

                    for (let k = 0; k < tdArr.length; k++) {
                        if (tdArr[k]) {
                            let textValue = tdArr[k].textContent || tdArr[k].innerText;
                            if (textValue.toLowerCase().indexOf(filter) > -1) {
                                rowMatch = true;
                                break;
                            }
                        }
                    }
                    
                    if (rowMatch) {
                        tr[j].style.display = "";
                        hasResult = true;
                    } else {
                        tr[j].style.display = "none";
                    }
                }
            }
            let noResultMsg = document.getElementById("noResultMessage");
            if (!hasResult && filter !== "") {
                noResultMsg.classList.remove("d-none");
            } else {
                noResultMsg.classList.add("d-none");
            }
        }

        function konfirmasiHapus(event, url) {
            event.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Surat ini akan dihapus secara permanen dari arsip!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>
</body>
</html>