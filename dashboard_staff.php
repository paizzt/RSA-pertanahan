<?php
// Hubungkan ke database
require_once 'koneksi.php';

// 1. Ambil Statistik dari Database
// Menghitung Total Dokumen
$queryTotal = "SELECT COUNT(*) as total FROM dokumen_pertanahan";
$resultTotal = $conn->query($queryTotal);
$totalDokumen = $resultTotal ? $resultTotal->fetch_assoc()['total'] : 0;

// Menghitung Dokumen Pending (Menunggu TTE Kades)
$queryPending = "SELECT COUNT(*) as pending FROM dokumen_pertanahan WHERE status = 'pending'";
$resultPending = $conn->query($queryPending);
$totalPending = $resultPending ? $resultPending->fetch_assoc()['pending'] : 0;

// Menghitung Dokumen Selesai (Disahkan)
$querySelesai = "SELECT COUNT(*) as disahkan FROM dokumen_pertanahan WHERE status = 'disahkan'";
$resultSelesai = $conn->query($querySelesai);
$totalSelesai = $resultSelesai ? $resultSelesai->fetch_assoc()['disahkan'] : 0;

// 2. Ambil 5 Riwayat Pengajuan Terbaru
$queryRiwayat = "SELECT id_dokumen, nomor_surat, jenis_surat, nama_pemilik, luas_tanah, tanggal_surat, status 
                 FROM dokumen_pertanahan 
                 ORDER BY id_dokumen DESC LIMIT 5";
$riwayatTerbaru = $conn->query($queryRiwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Staff - Sistem Dokumen Pertanahan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }

        /* Navbar Custom Staff */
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
            border-bottom: 2px solid #ffc107; /* Garis kuning untuk menu aktif */
        }

        /* Statistik Card */
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* Tabel Data */
        .card-table {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .table > :not(caption) > * > * {
            padding: 1rem 1rem;
            vertical-align: middle;
        }
        
        /* Custom Badge Status */
        .badge-pending { background-color: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 20px; font-weight: 500; }
        .badge-success { background-color: #d1e7dd; color: #0f5132; padding: 6px 12px; border-radius: 20px; font-weight: 500; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="dashboard_staff.php">
                <i class=" "></i>
                Portal Staff
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <i class="bi bi-list text-white fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-lg-4 me-auto mb-2 mb-lg-0 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="dashboard_staff.php">
                            <i class=""></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-link-custom" href="buat_surat.php">
                            <i class=""></i> Buat Surat
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-link-custom" href="arsip.php">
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

    <div class="container mt-4 mb-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Overview Dokumen</h4>
                <p class="text-muted small mb-0">Pantau status dokumen pertanahan yang telah diajukan.</p>
            </div>
            <a href="buat_surat.php" class="btn btn-success fw-bold px-4" style="border-radius: 10px;">
                <i class="bi bi-plus-lg me-1"></i> Buat Surat Baru
            </a>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-circle bg-primary-subtle text-primary me-3">
                            <i class="bi bi-files"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total Dokumen</h6>
                            <h3 class="fw-bold mb-0"><?= $totalDokumen ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-circle bg-warning-subtle text-warning me-3">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Menunggu TTE Kades</h6>
                            <h3 class="fw-bold mb-0"><?= $totalPending ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-circle bg-success-subtle text-success me-3">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Disahkan (Selesai)</h6>
                            <h3 class="fw-bold mb-0"><?= $totalSelesai ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-table">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class=""></i>Riwayat Pengajuan Terbaru</h6>
                <a href="arsip.php" class="btn btn-sm btn-outline-success" style="border-radius: 20px;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted small">
                            <tr>
                                <th class="ps-4">No. Surat</th>
                                <th>Jenis Surat</th>
                                <th>Nama Pemohon</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($riwayatTerbaru && $riwayatTerbaru->num_rows > 0): ?>
                                <?php while($row = $riwayatTerbaru->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-dark"><?= htmlspecialchars($row['nomor_surat']) ?></td>
                                        <td>
                                            <?= htmlspecialchars(ucwords(strtolower(str_replace('SURAT KETERANGAN ', '', $row['jenis_surat'])))) ?><br>
                                            <small class="text-muted">Luas: <?= htmlspecialchars($row['luas_tanah']) ?> M2</small>
                                        </td>
                                        <td><i class="bi bi-person me-1"></i> <?= htmlspecialchars($row['nama_pemilik']) ?></td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_surat'])) ?></td>
                                        <td>
                                            <?php if($row['status'] == 'disahkan'): ?>
                                                <span class="badge-success"><i class="bi bi-check-circle me-1"></i> Disahkan</span>
                                            <?php elseif($row['status'] == 'ditolak'): ?>
                                                <span class="badge-danger" style="background-color: #dc3545; color: white; padding: 5px 10px; border-radius: 20px; font-weight: 500; font-size: 0.85rem;"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
                                            <?php else: ?>
                                                <span class="badge-pending"><i class="bi bi-hourglass-split me-1"></i> Pending TTE</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if($row['status'] == 'disahkan'): ?>
                                                <a href="cetak_surat.php?id=<?= $row['id_dokumen'] ?>" class="btn btn-outline-success btn-sm px-3" style="border-radius: 20px;">
                                                    <i class="bi bi-printer me-1"></i> Cetak
                                                </a>
                                            <?php elseif($row['status'] == 'ditolak'): ?>
                                                <button class="btn btn-outline-danger btn-sm px-3" onclick="Swal.fire('Catatan Penolakan', '<?= htmlspecialchars($row['catatan_penolakan'] ?? '', ENT_QUOTES, 'UTF-8') ?>', 'error')" style="border-radius: 20px;">
                                                    <i class="bi bi-info-circle me-1"></i> Catatan
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-outline-secondary btn-sm px-3" disabled style="border-radius: 20px;">
                                                    <i class="bi bi-printer me-1"></i> Cetak
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                        Belum ada surat yang diajukan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>