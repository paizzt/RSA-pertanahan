<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Staff - Sistem Dokumen Pertanahan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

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
        .badge-danger  { background-color: #f8d7da; color: #842029; padding: 6px 12px; border-radius: 20px; font-weight: 500; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="#">
                <i class="bi bi-shield-check fs-3 me-2"></i>
                Portal Staff | Desa Pakatto
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3 fw-medium"><i class="bi bi-person-circle me-1"></i> Admin Staff Desa</span>
                <a href="login.php" class="btn btn-sm btn-outline-light" style="border-radius: 20px;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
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
                            <h3 class="fw-bold mb-0">24</h3>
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
                            <h3 class="fw-bold mb-0">5</h3>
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
                            <h3 class="fw-bold mb-0">19</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-table">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-success"></i>Riwayat Pengajuan Terbaru</h6>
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
                            <tr>
                                <td class="ps-4 fw-medium text-dark">045/SKKT/DP/VII/2026</td>
                                <td>
                                    Kepemilikan Tanah<br>
                                    <small class="text-muted">Luas: 1.624 M2</small>
                                </td>
                                <td><i class="bi bi-person me-1"></i> Nama Pemohon</td>
                                <td>17 Juni 2026</td>
                                <td><span class="badge-success"><i class="bi bi-check-circle me-1"></i> Disahkan</span></td>
                                <td class="text-center">
                                    <a href="cetak_surat.php?id=045" class="btn btn-outline-success btn-sm px-3" style="border-radius: 20px;">
                                        <i class="bi bi-printer me-1"></i> Cetak
                                    </a>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="ps-4 fw-medium text-dark">046/SKTS/DP/VII/2026</td>
                                <td>
                                    Tidak Sengketa<br>
                                    <small class="text-muted">Luas: 500 M2</small>
                                </td>
                                <td><i class="bi bi-person me-1"></i> JALILUDDIN</td>
                                <td>18 Juni 2026</td>
                                <td><span class="badge-pending"><i class="bi bi-hourglass-split me-1"></i> Pending TTE</span></td>
                                <td class="text-center">
                                    <button class="btn btn-outline-secondary btn-sm px-3" disabled style="border-radius: 20px;">
                                        <i class="bi bi-printer me-1"></i> Cetak
                                    </button>
                                </td>
                            </tr>

                            <tr>
                                <td class="ps-4 fw-medium text-dark">044/SKKT/DP/VII/2026</td>
                                <td>
                                    Kepemilikan Tanah<br>
                                    <small class="text-muted">Luas: 3.200 M2</small>
                                </td>
                                <td><i class="bi bi-person me-1"></i> SULAIMAN</td>
                                <td>15 Juni 2026</td>
                                <td><span class="badge-success"><i class="bi bi-check-circle me-1"></i> Disahkan</span></td>
                                <td class="text-center">
                                    <a href="#" class="btn btn-outline-success btn-sm px-3" style="border-radius: 20px;">
                                        <i class="bi bi-printer me-1"></i> Cetak
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>