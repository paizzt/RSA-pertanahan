<?php
// cetak_surat.php
require_once 'koneksi.php';

// Ambil ID dokumen dari URL
$id_dokumen = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_dokumen === 0) {
    die("ID Dokumen tidak valid.");
}

// Ambil data dokumen dan nama Kepala Desa dari database
$query = "SELECT d.*, u.nama_lengkap AS nama_kades 
          FROM dokumen_pertanahan d 
          LEFT JOIN users u ON d.disahkan_oleh = u.id_user 
          WHERE d.id_dokumen = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_dokumen);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Dokumen tidak ditemukan di database.");
}

$data = $result->fetch_assoc();

if ($data['status'] !== 'disahkan') {
    die("Dokumen ini belum disahkan oleh Kepala Desa. QR Code TTE belum tersedia.");
}

$tanggal_surat = date('d F Y', strtotime($data['tanggal_surat']));
$tanggal_surat = str_replace(
    ['January','February','March','April','May','June','July','August','September','October','November','December'],
    ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
    $tanggal_surat
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Dokumen - <?= htmlspecialchars($data['nomor_surat']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt; /* Reduced font size from 12pt */
            line-height: 1.3; /* Reduced line-height */
            background-color: #525659;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        p, ol { margin: 5px 0; }
        .kertas-a4 {
            background-color: #fff;
            width: 210mm;
            min-height: 297mm;
            padding: 15mm 20mm; /* Reduced padding from 20mm 25mm */
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            margin-bottom: 20px;
            box-sizing: border-box;
            position: relative;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 5px; /* Reduced from 10px */
            margin-bottom: 10px; /* Reduced from 20px */
        }
        .kop-surat img {
            width: 65px; /* Reduced from 70px */
            height: auto;
            margin-bottom: 3px;
        }
        .kop-surat h4 { margin: 0; font-weight: bold; font-size: 13pt; line-height: 1.1;}
        .kop-surat h3 { margin: 0; font-weight: bold; font-size: 14pt; line-height: 1.1;}
        .judul-surat { text-align: center; font-weight: bold; text-decoration: underline; font-size: 13pt; margin-bottom: 0; }
        .nomor-surat { text-align: center; margin-bottom: 10px; font-size: 11pt; }
        .tabel-data { width: 100%; margin-bottom: 5px; border-collapse: collapse; }
        .tabel-data td { vertical-align: top; padding: 1px 0; }
        
        .area-ttd { width: 100%; margin-top: 20px; text-align: center; } /* Reduced margin-top from 50px */
        .area-ttd td { vertical-align: top; }
        .qr-box { margin: 5px auto; width: 80px; height: 80px; } /* Reduced from 90px */
        
        .action-buttons { margin-bottom: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; font-family: Arial; font-size: 14px; font-weight: bold; cursor: pointer; border: none; border-radius: 5px; color: white; display: flex; align-items: center; gap: 8px; }
        .btn-print { background-color: #0d6efd; }
        .btn-back { background-color: #6c757d; }
        
        @media print {
            @page { size: A4 portrait; margin: 0; }
            body { background-color: #fff; margin: 0; padding: 0; }
            .kertas-a4 { margin: 0; box-shadow: none; padding: 15mm 20mm; min-height: 297mm; height: 297mm; overflow: hidden; box-sizing: border-box; } /* Enforce strict height limit for print */
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="action-buttons no-print">
        <button class="btn btn-back" onclick="window.history.back()">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
        <button class="btn btn-print" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>

    <div class="kertas-a4">
        
        <div class="kop-surat">
            <img src="assets/img/logo.png" alt="Logo Gowa">
            <h4>PEMERINTAH KABUPATEN GOWA</h4>
            <h3>KECAMATAN BONTOMARANNU</h3>
            <h3>DESA PAKATTO</h3>
        </div>

        <div class="judul-surat"><?= htmlspecialchars(strtoupper($data['jenis_surat'])) ?></div>
        <div class="nomor-surat">Nomor : <?= htmlspecialchars($data['nomor_surat']) ?></div>

        <?php if (strpos(strtoupper($data['jenis_surat']), 'TIDAK SENGKETA') !== false): ?>
            
            <p>Yang bertanda tangan di bawah ini :</p>
            
            <table class="tabel-data" style="margin-bottom: 10px;">
                <tr><td width="25%">Nama</td><td width="3%">:</td><td><b><?= htmlspecialchars($data['nama_pemilik']) ?></b></td></tr>
                <tr><td>Tempat/Tgl Lahir</td><td>:</td><td><?= htmlspecialchars($data['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($data['tgl_lahir'])) ?></td></tr>
                <tr><td>Pekerjaan</td><td>:</td><td><?= htmlspecialchars($data['pekerjaan']) ?></td></tr>
                <tr><td>Alamat</td><td>:</td><td><?= htmlspecialchars($data['alamat']) ?></td></tr>
            </table>

            <p style="text-align: justify;">
                Dengan ini kami menyatakan dengan sebenarnya bahwa kami betul memiliki sebidang Tanah yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu kabupaten Gowa. Dengan Persil Nomor <b><?= htmlspecialchars($data['no_persil']) ?></b> DI Kohir Nomor <b><?= htmlspecialchars($data['no_kohir']) ?></b> CI dengan luas <b><?= htmlspecialchars($data['luas_tanah']) ?></b> M² tercatat atas nama : <b><?= htmlspecialchars($data['nama_pembeli']) ?></b>, dengan SPPT PBB Nomor : <?= htmlspecialchars($data['nop']) ?> Yang diperoleh secara hibah langsung dengan luas <?= htmlspecialchars($data['luas_tanah']) ?> M² dengan Batas-Batas sebagai Berikut:
            </p>

            <table class="tabel-data" style="margin-left: 20px; width: 90%;">
                <tr><td width="25%">Sebelah Utara</td><td width="3%">:</td><td><?= htmlspecialchars($data['batas_utara']) ?></td></tr>
                <tr><td>Sebelah Timur</td><td>:</td><td><?= htmlspecialchars($data['batas_timur']) ?></td></tr>
                <tr><td>Sebelah Selatan</td><td>:</td><td><?= htmlspecialchars($data['batas_selatan']) ?></td></tr>
                <tr><td>Sebelah Barat</td><td>:</td><td><?= htmlspecialchars($data['batas_barat']) ?></td></tr>
            </table>

            <p style="text-align: justify; margin-bottom: 5px;">
                Surat-Surat Bukti foto copy terlampir, Bahwa pada saat di buat surat pernyataan ini tanah tersebut
            </p>
            <ol style="margin-top: 0; margin-bottom: 10px; padding-left: 20px; text-align: justify;">
                <li>Tidak sengketa baik haknya maupun batas-Batasnya</li>
                <li>Tidak pernah dijual belikan kepada siapapun</li>
                <li>Tidak menjadi jaminan di Bank Pemerintah maupun swasta</li>
                <li>Tidak pernah dikuasai kepada orang lain, dengan hak apapun jua</li>
                <li>Belum pernah dibuatkan/dikeluarkan sertifikat.</li>
            </ol>

            <p style="text-align: justify;">
                Demikian surat pernyataan ini kami buat dengan sebenarnya dan apabila di kemudian hari surat pernyataan ini tidak benar, Maka kami tidak melibatkan pihak lain. Bersedia dituntut berdasarkan hukum yang berlaku.
            </p>

        <?php else: ?>

            <p>Yang bertanda tangan di bawah ini Kepala Desa Pakatto dan Kepala Dusun Pakatto Lompo Kecamatan Bontomarannu Kabupaten Gowa, menerangkan bahwa :</p>
            
            <table class="tabel-data" style="margin-bottom: 10px;">
                <tr><td width="25%">Nama</td><td width="3%">:</td><td><b><?= htmlspecialchars($data['nama_pemilik']) ?></b></td></tr>
                <tr><td>Tempat/Tgl Lahir</td><td>:</td><td><?= htmlspecialchars($data['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($data['tgl_lahir'])) ?></td></tr>
                <tr><td>Pekerjaan</td><td>:</td><td><?= htmlspecialchars($data['pekerjaan']) ?></td></tr>
                <tr><td>Alamat</td><td>:</td><td><?= htmlspecialchars($data['alamat']) ?></td></tr>
            </table>

            <p style="text-align: justify;">
                Benar nama tersebut memiliki, menguasai sebidang tanah Kering/Darat berdasarkan Rincik Persil Nomor <b><?= htmlspecialchars($data['no_persil']) ?></b> DI Kohir Nomor <b><?= htmlspecialchars($data['no_kohir']) ?></b> CI dengan luas <b><?= htmlspecialchars($data['luas_tanah']) ?></b> M² tercatat atas nama : <b><?= htmlspecialchars($data['nama_pembeli']) ?></b>, dengan SPPT PBB Nomor : <?= htmlspecialchars($data['nop']) ?> Yang diperoleh secara hibah langsung dengan luas <?= htmlspecialchars($data['luas_tanah']) ?> M² yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu Kabupaten Gowa., Adapun batas-batas tanah tersebut sebagai berikut :
            </p>

            <table class="tabel-data" style="margin-left: 20px; width: 90%;">
                <tr><td width="25%">Sebelah Utara</td><td width="3%">:</td><td><?= htmlspecialchars($data['batas_utara']) ?></td></tr>
                <tr><td>Sebelah Timur</td><td>:</td><td><?= htmlspecialchars($data['batas_timur']) ?></td></tr>
                <tr><td>Sebelah Selatan</td><td>:</td><td><?= htmlspecialchars($data['batas_selatan']) ?></td></tr>
                <tr><td>Sebelah Barat</td><td>:</td><td><?= htmlspecialchars($data['batas_barat']) ?></td></tr>
            </table>

            <p style="text-align: justify;">
                Demikian Surat Keterangan Kepemilikan Tanah ini dibuat untuk dipergunakan sebagaimana mestinya dan apabila Surat Keterangan Kepemilikan ini tidak benar, maka kami siap di tuntut sesuai hukum yang berlaku.
            </p>

        <?php endif; ?>

        <table class="area-ttd">
            <tr>
                <td width="50%"></td>
                <td width="50%">Pakatto, <?= $tanggal_surat ?></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    Mengetahui Oleh :<br>
                    <b>Kepala Desa Pakatto</b>
                    
                    <div class="qr-box">
                        <img src="<?= htmlspecialchars($data['qr_code_path']) ?>" alt="QR Code TTE" style="width: 100%; height: 100%;">
                    </div>
                    
                    <u><b><?= htmlspecialchars($data['nama_kades']) ?></b></u>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>